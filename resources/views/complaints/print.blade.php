<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Rekap Pengaduan Fasilitas</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            background: #f1f5f9;
            color: #1e293b;
            padding: 24px;
        }

        .no-print-toolbar {
            max-width: 1000px;
            margin: 0 auto 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #ffffff;
            padding: 12px 18px;
            border-radius: 8px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }

        .print-canvas {
            max-width: 1000px;
            margin: 0 auto;
            background: #ffffff;
            padding: 36px 40px;
            border-radius: 8px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #0f172a;
            padding-bottom: 12px;
            margin-bottom: 20px;
        }

        .header h2 {
            font-size: 18px;
            font-weight: 700;
            color: #0f172a;
            letter-spacing: 0.5px;
        }

        .header h3 {
            font-size: 15px;
            color: #334155;
            margin-top: 2px;
        }

        .header p {
            font-size: 12px;
            color: #64748b;
            margin-top: 4px;
        }

        .meta-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 8px;
            margin-bottom: 18px;
            font-size: 13px;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 24px;
        }

        .table th {
            background-color: #1e40af;
            color: #ffffff;
            font-weight: 600;
            font-size: 12px;
            padding: 8px 10px;
            text-align: left;
            border: 1px solid #1e3a8a;
        }

        .table td {
            padding: 8px 10px;
            font-size: 12px;
            border: 1px solid #cbd5e1;
            vertical-align: top;
        }

        .table tr:nth-child(even) {
            background-color: #f8fafc;
        }

        .badge {
            display: inline-block;
            padding: 2px 7px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: 600;
            text-transform: capitalize;
        }

        .badge-menunggu { background-color: #fef3c7; color: #92400e; }
        .badge-diproses { background-color: #dbeafe; color: #1e40af; }
        .badge-selesai  { background-color: #dcfce7; color: #166534; }
        .badge-ditolak  { background-color: #fee2e2; color: #991b1b; }

        .signatures {
            display: flex;
            justify-content: space-between;
            margin-top: 36px;
            page-break-inside: avoid;
        }

        .signature-box {
            text-align: center;
            width: 250px;
            font-size: 13px;
        }

        .signature-space {
            height: 70px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 14px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            border: 1px solid transparent;
        }

        .btn-primary { background: #2563eb; color: #ffffff; }
        .btn-secondary { background: #ffffff; color: #334155; border-color: #cbd5e1; }

        @media print {
            body {
                background: #ffffff;
                padding: 0;
            }

            .no-print-toolbar {
                display: none !important;
            }

            .print-canvas {
                box-shadow: none;
                padding: 0;
                max-width: 100%;
            }
        }
    </style>
</head>
<body>

<div class="no-print-toolbar">
    <div>
        <a href="{{ route('complaints.index') }}" class="btn btn-secondary">&larr; Kembali ke Daftar</a>
    </div>
    <div style="display: flex; gap: 8px;">
        <a href="{{ route('complaints.export.pdf', request()->all()) }}" class="btn btn-secondary">Download PDF</a>
        <a href="{{ route('complaints.export.excel', request()->all()) }}" class="btn btn-secondary">Download Excel (.xlsx)</a>
        <button onclick="window.print()" class="btn btn-primary">🖨️ Cetak Dokumen</button>
    </div>
</div>

<div class="print-canvas">
    <div class="header">
        <h2>Pemerintah Daerah / Dinas Pendidikan</h2>
        <h3>SISTEM INFORMASI PENGADUAN FASILITAS SEKOLAH</h3>
        <p>Laporan Rekapitulasi & Monitoring Penanganan Sarana dan Prasarana</p>
    </div>

    <div class="meta-grid">
        <div><strong>Dicetak Oleh:</strong> {{ auth()->user()->name }} ({{ ucfirst(auth()->user()->role) }})</div>
        <div><strong>Filter Status:</strong> {{ ucfirst($filters['status']) }}</div>
        <div><strong>Tanggal Unduh:</strong> {{ now()->translatedFormat('d F Y, H:i') }} WIB</div>
        <div><strong>Total Laporan:</strong> {{ $complaints->count() }} Data</div>
    </div>

    <table class="table">
        <thead>
            <tr>
                <th style="width: 4%; text-align: center;">No</th>
                <th style="width: 12%;">Tanggal</th>
                <th style="width: 14%;">Pelapor</th>
                <th style="width: 20%;">Judul & Fasilitas</th>
                <th style="width: 14%;">Lokasi</th>
                <th style="width: 14%;">Petugas</th>
                <th style="width: 10%; text-align: center;">Status</th>
                <th style="width: 12%;">Tanggapan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($complaints as $index => $item)
                <tr>
                    <td style="text-align: center;">{{ $index + 1 }}</td>
                    <td>{{ $item->created_at->format('d/m/Y H:i') }}</td>
                    <td><strong>{{ $item->user->name }}</strong></td>
                    <td>
                        <strong>{{ $item->title }}</strong>
                        <div style="color: #64748b; font-size: 11px;">{{ $item->facility }}</div>
                    </td>
                    <td>{{ $item->location }}</td>
                    <td>
                        @if($item->assignedUser)
                            {{ $item->assignedUser->name }} ({{ ucfirst($item->assignedUser->role) }})
                        @else
                            <span style="color: #94a3b8;">{{ ucfirst($item->recipient_role) }}</span>
                        @endif
                    </td>
                    <td style="text-align: center;">
                        <span class="badge badge-{{ $item->status }}">{{ ucfirst($item->status) }}</span>
                    </td>
                    <td>{{ $item->response ?: '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" style="text-align: center; padding: 20px; color: #64748b;">
                        Tidak ada data pengaduan yang sesuai filter.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="signatures">
        <div class="signature-box">
            <div>Mengetahui,</div>
            <div style="font-weight: bold;">Kepala Sekolah</div>
            <div class="signature-space"></div>
            <div style="font-weight: bold; text-decoration: underline;">_________________________</div>
            <div style="font-size: 11px; color: #64748b;">NIP. ........................................</div>
        </div>
        <div class="signature-box">
            <div>{{ now()->translatedFormat('d F Y') }}</div>
            <div style="font-weight: bold;">Penanggung Jawab Sarpras</div>
            <div class="signature-space"></div>
            <div style="font-weight: bold; text-decoration: underline;">_________________________</div>
            <div style="font-size: 11px; color: #64748b;">NIP. ........................................</div>
        </div>
    </div>
</div>

</body>
</html>
