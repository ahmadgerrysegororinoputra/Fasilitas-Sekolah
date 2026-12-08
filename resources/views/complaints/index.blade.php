@extends('layouts.app')

@section('title', 'Daftar Pengaduan')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 20px; flex-wrap: wrap; gap: 12px;">
    <div>
        <h1 style="font-size: 22px; font-weight: 700; color: #0f172a; margin-bottom: 4px;">Daftar Pengaduan Fasilitas</h1>
        <p style="font-size: 14px; color: #64748b; margin: 0;">Total {{ $complaints->total() }} laporan tercatat di dalam sistem.</p>
    </div>

    <div style="display: flex; gap: 8px; flex-wrap: wrap;">
        @if(auth()->user()->role === 'siswa')
            <a href="{{ route('complaints.create') }}" class="btn btn-primary">
                + Buat Pengaduan
            </a>
        @endif

        {{-- Export Buttons --}}
        <a href="{{ route('complaints.export.pdf', request()->all()) }}" class="btn btn-secondary" title="Unduh rekapitulasi format PDF">
            📄 Unduh PDF
        </a>
        <a href="{{ route('complaints.export.excel', request()->all()) }}" class="btn btn-secondary" title="Unduh rekapitulasi format Excel (.xlsx)">
            📊 Unduh Excel
        </a>
        <a href="{{ route('complaints.export.print', request()->all()) }}" target="_blank" class="btn btn-secondary" title="Pratinjau dan cetak laporan">
            🖨️ Cetak
        </a>
    </div>
</div>

{{-- Filter & Search Form --}}
<div class="card" style="padding: 14px 16px; margin-bottom: 16px;">
    <form method="GET" action="{{ route('complaints.index') }}" style="display: flex; gap: 10px; flex-wrap: wrap; align-items: center;">
        <div style="flex: 1; min-width: 220px;">
            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Cari judul, fasilitas, lokasi, pelapor..."
                class="form-control"
                style="width: 100%; padding: 7px 12px; font-size: 13px; border: 1px solid #cbd5e1; border-radius: 6px;"
            >
        </div>

        <div style="min-width: 160px;">
            <select
                name="status"
                class="form-control"
                style="width: 100%; padding: 7px 12px; font-size: 13px; border: 1px solid #cbd5e1; border-radius: 6px;"
            >
                <option value="">Semua Status</option>
                <option value="menunggu" {{ request('status') === 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                <option value="diproses" {{ request('status') === 'diproses' ? 'selected' : '' }}>Diproses</option>
                <option value="selesai" {{ request('status') === 'selesai' ? 'selected' : '' }}>Selesai</option>
                <option value="ditolak" {{ request('status') === 'ditolak' ? 'selected' : '' }}>Ditolak</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary btn-sm" style="padding: 7px 14px;">
            Cari & Filter
        </button>

        @if(request()->hasAny(['search', 'status', 'start_date', 'end_date']))
            <a href="{{ route('complaints.index') }}" class="btn btn-secondary btn-sm" style="padding: 7px 14px;">
                Reset
            </a>
        @endif
    </form>
</div>

<div class="card" style="padding: 0; overflow: hidden;">
    @if($complaints->count())
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Judul</th>
                        <th>Fasilitas</th>
                        <th>Lokasi</th>
                        <th>Tujuan / Petugas</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th style="text-align: right;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($complaints as $complaint)
                        <tr>
                            <td>
                                <a href="{{ route('complaints.show', $complaint) }}" style="color: #0f172a; text-decoration: none; font-weight: 600;">
                                    {{ $complaint->title }}
                                </a>
                            </td>
                            <td>{{ $complaint->facility }}</td>
                            <td>{{ $complaint->location }}</td>
                            <td>
                                @if($complaint->assignedUser)
                                    <div>{{ $complaint->assignedUser->name }}</div>
                                    <small style="color: #64748b;">{{ ucfirst($complaint->assignedUser->role) }}</small>
                                @else
                                    <span style="color: #94a3b8;">{{ ucfirst($complaint->recipient_role) }} (Belum ditentukan)</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge badge-{{ $complaint->status }}">
                                    {{ ucfirst($complaint->status) }}
                                </span>
                            </td>
                            <td style="font-size: 13px; color: #64748b;">
                                {{ $complaint->created_at->format('d/m/Y') }}
                            </td>
                            <td style="text-align: right;">
                                <a href="{{ route('complaints.show', $complaint) }}" class="btn btn-secondary btn-sm">Detail</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if($complaints->hasPages())
            <div style="padding: 14px 16px; border-top: 1px solid #f1f5f9;">
                {{ $complaints->links() }}
            </div>
        @endif
    @else
        <div style="text-align: center; padding: 40px 16px; color: #64748b;">
            <p style="margin-bottom: 12px;">Tidak ada data pengaduan yang ditemukan.</p>
            @if(request()->hasAny(['search', 'status']))
                <a href="{{ route('complaints.index') }}" class="btn btn-secondary btn-sm">Reset Filter</a>
            @elseif(auth()->user()->role === 'siswa')
                <a href="{{ route('complaints.create') }}" class="btn btn-primary btn-sm">+ Buat Pengaduan</a>
            @endif
        </div>
    @endif
</div>
@endsection
