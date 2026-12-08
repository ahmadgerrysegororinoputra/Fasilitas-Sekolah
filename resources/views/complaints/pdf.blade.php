<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Rekapitulasi Pengaduan Fasilitas</title>
    <style>
        @page {
            margin: 20mm 15mm 20mm 15mm;
        }

        body {
            font-family: DejaVu Sans, Helvetica, Arial, sans-serif;
            font-size: 11px;
            color: #1e293b;
            line-height: 1.4;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #0f172a;
            padding-bottom: 10px;
            margin-bottom: 14px;
        }

        .header h2 {
            margin: 0;
            font-size: 16px;
            text-transform: uppercase;
            color: #0f172a;
            letter-spacing: 0.5px;
        }

        .header h3 {
            margin: 2px 0;
            font-size: 13px;
            font-weight: 600;
            color: #334155;
        }

        .header p {
            margin: 2px 0 0;
            font-size: 10px;
            color: #64748b;
        }

        .meta-info {
            margin-bottom: 14px;
            font-size: 10.5px;
            width: 100%;
        }

        .meta-info table {
            width: 100%;
            border-collapse: collapse;
        }

        .meta-info td {
            padding: 2px 0;
            vertical-align: top;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        .data-table th {
            background-color: #1e40af;
            color: #ffffff;
            font-weight: bold;
            font-size: 10.5px;
            text-align: left;
            padding: 7px 6px;
            border: 1px solid #1e3a8a;
        }

        .data-table td {
            padding: 6px;
            border: 1px solid #cbd5e1;
            font-size: 10px;
            vertical-align: top;
        }

        .data-table tr:nth-child(even) {
            background-color: #f8fafc;
        }

        .badge {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 9.5px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .badge-menunggu { background-color: #fef3c7; color: #92400e; }
        .badge-diproses { background-color: #dbeafe; color: #1e40af; }
        .badge-selesai  { background-color: #dcfce7; color: #166534; }
        .badge-ditolak  { background-color: #fee2e2; color: #991b1b; }

        .signature-table {
            width: 100%;
            margin-top: 25px;
            border-collapse: collapse;
            page-break-inside: avoid;
        }

        .signature-table td {
            width: 50%;
            text-align: center;
            vertical-align: top;
            font-size: 11px;
        }

        .signature-space {
            height: 60px;
        }
    </style>
</head>
<body>

<div class="header">
    <h2>Pemerintah Daerah / Dinas Pendidikan</h2>
    <h3>SISTEM INFORMASI PENGADUAN FASILITAS SEKOLAH</h3>
    <p>Laporan Rekapitulasi & Monitoring Penanganan Sarana dan Prasarana</p>
</div>

<div class="meta-info">
    <table>
        <tr>
            <td style="width: 15%; font-weight: bold;">Dicetak Oleh</td>
            <td style="width: 35%;">: {{ auth()->user()->name }} ({{ ucfirst(auth()->user()->role) }})</td>
            <td style="width: 15%; font-weight: bold;">Filter Status</td>
            <td style="width: 35%;">: {{ ucfirst($filters['status']) }}</td>
        </tr>
        <tr>
            <td style="font-weight: bold;">Tanggal Unduh</td>
            <td>: {{ now()->translatedFormat('d F Y, H:i') }} WIB</td>
            <td style="font-weight: bold;">Total Laporan</td>
            <td>: {{ $complaints->count() }} Data</td>
        </tr>
    </table>
</div>

<table class="data-table">
    <thead>
        <tr>
            <th style="width: 4%; text-align: center;">No</th>
            <th style="width: 11%;">Tanggal</th>
            <th style="width: 13%;">Pelapor</th>
            <th style="width: 18%;">Judul & Fasilitas</th>
            <th style="width: 14%;">Lokasi</th>
            <th style="width: 14%;">Petugas</th>
            <th style="width: 11%; text-align: center;">Status</th>
            <th style="width: 15%;">Tanggapan</th>
        </tr>
    </thead>
    <tbody>
        @forelse($complaints as $index => $item)
            <tr>
                <td style="text-align: center;">{{ $index + 1 }}</td>
                <td>{{ $item->created_at->format('d/m/Y H:i') }}</td>
                <td>
                    <strong>{{ $item->user->name }}</strong>
                </td>
                <td>
                    <strong>{{ $item->title }}</strong>
                    <div style="color: #64748b; font-size: 9.5px;">{{ $item->facility }}</div>
                </td>
                <td>{{ $item->location }}</td>
                <td>
                    @if($item->assignedUser)
                        {{ $item->assignedUser->name }} ({{ ucfirst($item->assignedUser->role) }})
                    @else
                        <span style="color: #94a3b8;">{{ ucfirst($item->recipient_role) }} (Belum ditentukan)</span>
                    @endif
                </td>
                <td style="text-align: center;">
                    <span class="badge badge-{{ $item->status }}">
                        {{ $item->status }}
                    </span>
                </td>
                <td>
                    {{ $item->response ?: '-' }}
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="8" style="text-align: center; padding: 15px; color: #64748b;">
                    Tidak ada data pengaduan yang sesuai kriteria filter.
                </td>
            </tr>
        @endforelse
    </tbody>
</table>

<table class="signature-table">
    <tr>
        <td>
            <div>Mengetahui,</div>
            <div style="font-weight: bold;">Kepala Sekolah</div>
            <div class="signature-space"></div>
            <div style="font-weight: bold; text-decoration: underline;">_________________________</div>
            <div style="font-size: 10px; color: #64748b;">NIP. ........................................</div>
        </td>
        <td>
            <div>{{ now()->translatedFormat('d F Y') }}</div>
            <div style="font-weight: bold;">Penanggung Jawab Sarpras</div>
            <div class="signature-space"></div>
            <div style="font-weight: bold; text-decoration: underline;">_________________________</div>
            <div style="font-size: 10px; color: #64748b;">NIP. ........................................</div>
        </td>
    </tr>
</table>

</body>
</html>
