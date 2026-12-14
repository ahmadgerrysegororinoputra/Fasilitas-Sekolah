<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ComplaintExportController extends Controller
{
    private function getFilteredComplaints(Request $request): Collection
    {
        $query = Complaint::with(['user', 'assignedUser'])
            ->visibleTo(Auth::user());

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $like = '%' . $request->search . '%';
            $query->where(function ($q) use ($like) {
                $q->where('title', 'like', $like)
                    ->orWhere('facility', 'like', $like)
                    ->orWhere('location', 'like', $like)
                    ->orWhereHas('user', fn ($uq) => $uq->where('name', 'like', $like));
            });
        }

        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        return $query
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get();
    }

    public function pdf(Request $request)
    {
        $complaints = $this->getFilteredComplaints($request);
        $filters = [
            'status' => $request->status ?? 'Semua',
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'search' => $request->search,
        ];

        $pdf = Pdf::loadView('complaints.pdf', compact('complaints', 'filters'))
            ->setPaper('a4', 'landscape');

        $fileName = 'rekap-pengaduan-' . now()->format('Ymd-His') . '.pdf';

        return $pdf->download($fileName);
    }

    public function printView(Request $request)
    {
        $complaints = $this->getFilteredComplaints($request);
        $filters = [
            'status' => $request->status ?? 'Semua',
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'search' => $request->search,
        ];

        return view('complaints.print', compact('complaints', 'filters'));
    }

    public function excel(Request $request): StreamedResponse
    {
        $complaints = $this->getFilteredComplaints($request);

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Rekap Pengaduan');

        // Title row
        $sheet->setCellValue('A1', 'REKAPITULASI PENGADUAN FASILITAS SEKOLAH');
        $sheet->mergeCells('A1:J1');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // Subtitle row
        $printedAt = 'Tanggal Unduh: ' . now()->translatedFormat('d F Y, H:i') . ' WIB | Oleh: ' . Auth::user()->name . ' (' . ucfirst(Auth::user()->role) . ')';
        $sheet->setCellValue('A2', $printedAt);
        $sheet->mergeCells('A2:J2');
        $sheet->getStyle('A2')->getFont()->setItalic(true)->setSize(10);
        $sheet->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // Headers
        $headers = [
            'A4' => 'No',
            'B4' => 'Tanggal',
            'C4' => 'Pelapor',
            'D4' => 'Judul Pengaduan',
            'E4' => 'Fasilitas',
            'F4' => 'Lokasi / Ruangan',
            'G4' => 'Tujuan',
            'H4' => 'Petugas Penanganan',
            'I4' => 'Status',
            'J4' => 'Tanggapan Petugas',
        ];

        foreach ($headers as $cell => $text) {
            $sheet->setCellValue($cell, $text);
        }

        $headerStyle = [
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
                'size' => 11,
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '1E40AF'], // Tailwind blue-800
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => '000000'],
                ],
            ],
        ];

        $sheet->getStyle('A4:J4')->applyFromArray($headerStyle);
        $sheet->getRowDimension(4)->setRowHeight(26);

        // Fill data
        $row = 5;
        foreach ($complaints as $index => $item) {
            $petugas = $item->assignedUser ? $item->assignedUser->name . ' (' . ucfirst($item->assignedUser->role) . ')' : '-';

            $sheet->setCellValue('A' . $row, $index + 1);
            $sheet->setCellValue('B' . $row, $item->created_at->format('d/m/Y H:i'));
            $sheet->setCellValue('C' . $row, $item->user->name);
            $sheet->setCellValue('D' . $row, $item->title);
            $sheet->setCellValue('E' . $row, $item->facility);
            $sheet->setCellValue('F' . $row, $item->location);
            $sheet->setCellValue('G' . $row, ucfirst($item->recipient_role));
            $sheet->setCellValue('H' . $row, $petugas);
            $sheet->setCellValue('I' . $row, strtoupper($item->status));
            $sheet->setCellValue('J' . $row, $item->response ?? '-');

            // Alignments
            $sheet->getStyle('A' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('B' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('G' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('I' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

            // Zebra background
            if ($row % 2 === 0) {
                $sheet->getStyle('A' . $row . ':J' . $row)->getFill()
                    ->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()->setRGB('F8FAFC');
            }

            $row++;
        }

        $lastRow = max(5, $row - 1);

        // Borders for content
        $sheet->getStyle('A5:J' . $lastRow)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);

        // Auto-size columns
        foreach (range('A', 'J') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $fileName = 'rekap-pengaduan-' . now()->format('Ymd-His') . '.xlsx';

        return response()->streamDownload(function () use ($spreadsheet) {
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
        }, $fileName, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Cache-Control' => 'max-age=0',
        ]);
    }
}
