<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminUserController extends Controller
{
    public const ALLOWED_ROLES = ['siswa', 'guru', 'teknisi', 'admin'];

    private function buildFilteredUsersQuery(Request $request): array
    {
        $search = trim((string) $request->query('q', ''));
        $roleFilter = trim((string) $request->query('role', ''));

        $query = User::query()->orderByDesc('id');

        if ($search !== '') {
            $query->where(function (Builder $q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if (in_array($roleFilter, self::ALLOWED_ROLES, true)) {
            $query->where('role', $roleFilter);
        }

        return [$query, $search, $roleFilter];
    }

    /**
     * Tampilkan daftar pengguna untuk dikelola oleh admin.
     */
    public function index(Request $request)
    {
        [$query, $search, $roleFilter] = $this->buildFilteredUsersQuery($request);

        $users = $query->get();
        $roles = self::ALLOWED_ROLES;

        return view('admin.users.index', compact('users', 'roles', 'search', 'roleFilter'));
    }

    /**
     * Ekspor daftar pengguna ke format Excel (.xlsx).
     */
    public function exportExcel(Request $request): StreamedResponse
    {
        [$query] = $this->buildFilteredUsersQuery($request);
        $users = $query->get();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Daftar Pengguna');

        $sheet->setCellValue('A1', 'DAFTAR PENGGUNA SISTEM PENGADUAN FASILITAS SEKOLAH');
        $sheet->mergeCells('A1:E1');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $printedAt = 'Tanggal Unduh: ' . now()->translatedFormat('d F Y, H:i') . ' WIB | Oleh: ' . Auth::user()->name . ' (' . ucfirst(Auth::user()->role) . ')';
        $sheet->setCellValue('A2', $printedAt);
        $sheet->mergeCells('A2:E2');
        $sheet->getStyle('A2')->getFont()->setItalic(true)->setSize(10);
        $sheet->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $headers = [
            'A4' => 'No',
            'B4' => 'Nama Lengkap',
            'C4' => 'Email',
            'D4' => 'Role',
            'E4' => 'Tanggal Terdaftar',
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
                'startColor' => ['rgb' => 'C2593F'],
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

        $sheet->getStyle('A4:E4')->applyFromArray($headerStyle);
        $sheet->getRowDimension(4)->setRowHeight(26);

        $row = 5;
        foreach ($users as $index => $user) {
            $sheet->setCellValue('A' . $row, $index + 1);
            $sheet->setCellValue('B' . $row, $user->name);
            $sheet->setCellValue('C' . $row, $user->email);
            $sheet->setCellValue('D' . $row, strtoupper($user->role));
            $sheet->setCellValue('E' . $row, $user->created_at ? $user->created_at->format('d/m/Y H:i') : '-');

            $sheet->getStyle('A' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('D' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('E' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

            if ($row % 2 === 0) {
                $sheet->getStyle('A' . $row . ':E' . $row)->getFill()
                    ->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()->setRGB('FAF4EC');
            }

            $row++;
        }

        $lastRow = max(5, $row - 1);
        $sheet->getStyle('A5:E' . $lastRow)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);

        foreach (range('A', 'E') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $fileName = 'daftar-pengguna-' . now()->format('Ymd-His') . '.xlsx';

        return response()->streamDownload(function () use ($spreadsheet) {
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
        }, $fileName, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Cache-Control' => 'max-age=0',
        ]);
    }

    /**
     * Tambah akun baru langsung oleh admin (termasuk guru/teknisi/admin).
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6'],
            'role' => ['required', Rule::in(self::ALLOWED_ROLES)],
        ]);

        User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => $data['role'],
        ]);

        return redirect()
            ->route('admin.users.index')
            ->with('success', "Akun {$data['name']} ({$data['role']}) berhasil ditambahkan.");
    }

    /**
     * Ubah role pengguna yang sudah terdaftar (misal dari siswa ke guru/teknisi).
     */
    public function updateRole(Request $request, User $user)
    {
        $data = $request->validate([
            'role' => ['required', Rule::in(self::ALLOWED_ROLES)],
        ]);

        if ($user->id === $request->user()->id && $data['role'] !== 'admin') {
            return redirect()
                ->route('admin.users.index')
                ->with('error', 'Anda tidak dapat menurunkan role akun admin Anda sendiri.');
        }

        $user->update(['role' => $data['role']]);

        return redirect()
            ->route('admin.users.index')
            ->with('success', "Role {$user->name} berhasil diubah menjadi {$data['role']}.");
    }
}
