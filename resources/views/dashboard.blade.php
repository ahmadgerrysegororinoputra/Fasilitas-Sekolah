@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 12px;">
    <div>
        <h1 style="font-size: 22px; font-weight: 700; color: #2D1E17; margin-bottom: 4px;">Dashboard</h1>
        <p style="font-size: 14px; color: #8A6F5E; margin: 0;">
            Selamat datang, <strong>{{ auth()->user()->name }}</strong> (Role: <span style="text-transform: capitalize;">{{ auth()->user()->role }}</span>)
        </p>
    </div>

    @if(auth()->user()->role === 'siswa')
        <a href="{{ route('complaints.create') }}" class="btn btn-primary">
            + Buat Pengaduan
        </a>
    @endif
</div>

@php
    $notice = auth()->user()->getNotificationNotice();
@endphp
@if($notice)
    <div style="background-color: #F6E3DC; border: 1px solid #E5B8AA; border-left: 4px solid #C2593F; border-radius: 6px; padding: 12px 16px; margin-bottom: 20px; display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap;">
        <div style="display: flex; align-items: center; gap: 10px;">
            <span style="font-size: 18px; line-height: 1;">🔔</span>
            <span style="font-size: 14px; color: #8C3723; font-weight: 500;">{{ $notice }}</span>
        </div>
        <a href="{{ route('complaints.index') }}" class="btn btn-secondary btn-sm" style="background: #FFFBF5; border-color: #E5B8AA; color: #A6442C;">
            Lihat Daftar &rarr;
        </a>
    </div>
@endif

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 24px;">
    <div class="card" style="margin-bottom: 0;">
        <div style="font-size: 13px; color: #8A6F5E; margin-bottom: 4px;">Total Pengaduan</div>
        <div style="font-size: 26px; font-weight: 700; color: #2D1E17;">{{ $complaints->count() }}</div>
    </div>

    <div class="card" style="margin-bottom: 0;">
        <div style="font-size: 13px; color: #92400e; margin-bottom: 4px;">Menunggu</div>
        <div style="font-size: 26px; font-weight: 700; color: #b45309;">{{ $complaints->where('status', 'menunggu')->count() }}</div>
    </div>

    <div class="card" style="margin-bottom: 0;">
        <div style="font-size: 13px; color: #1e40af; margin-bottom: 4px;">Diproses</div>
        <div style="font-size: 26px; font-weight: 700; color: #1d4ed8;">{{ $complaints->where('status', 'diproses')->count() }}</div>
    </div>

    <div class="card" style="margin-bottom: 0;">
        <div style="font-size: 13px; color: #166534; margin-bottom: 4px;">Selesai</div>
        <div style="font-size: 26px; font-weight: 700; color: #15803d;">{{ $complaints->where('status', 'selesai')->count() }}</div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h2 class="card-title" style="font-size: 16px;">Pengaduan Terkini</h2>
        <a href="{{ route('complaints.index') }}" class="btn btn-secondary btn-sm">Lihat Semua &rarr;</a>
    </div>

    @if($complaints->count())
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Judul</th>
                        <th>Fasilitas</th>
                        <th>Lokasi</th>
                        <th>Petugas</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th style="text-align: right;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($complaints->take(10) as $complaint)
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
                                    {{ $complaint->assignedUser->name }} ({{ ucfirst($complaint->assignedUser->role) }})
                                @else
                                    <span style="color: #94a3b8;">-</span>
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
    @else
        <div style="text-align: center; padding: 32px 16px; color: #64748b;">
            <p style="margin-bottom: 12px;">Belum ada pengaduan yang tercatat.</p>
            @if(auth()->user()->role === 'siswa')
                <a href="{{ route('complaints.create') }}" class="btn btn-primary btn-sm">+ Buat Pengaduan Sekarang</a>
            @endif
        </div>
    @endif
</div>

@if(isset($notifications) && $notifications->count() > 0)
    <div class="card">
        <div class="card-header">
            <h2 class="card-title" style="font-size: 16px;">Notifikasi Terbaru</h2>
        </div>
        <div style="display: flex; flex-direction: column; gap: 10px;">
            @foreach($notifications as $notif)
                <div style="display: flex; justify-content: space-between; align-items: center; gap: 12px; padding: 10px 14px; background: {{ $notif->is_read ? '#FAF4EC' : '#F6E3DC' }}; border: 1px solid {{ $notif->is_read ? '#E5D4C0' : '#E5B8AA' }}; border-radius: 8px; flex-wrap: wrap;">
                    <div>
                        <div style="font-weight: 600; font-size: 13.5px; color: #2D1E17;">
                            {{ $notif->title }}
                            @if(!$notif->is_read)
                                <span style="display: inline-block; font-size: 10px; background: #C2593F; color: #fff; padding: 1px 6px; border-radius: 9999px; margin-left: 6px;">Baru</span>
                            @endif
                        </div>
                        <div style="font-size: 13px; color: #5E483B;">{{ $notif->message }}</div>
                        <div style="font-size: 11px; color: #8A6F5E; margin-top: 2px;">{{ $notif->created_at?->diffForHumans() }}</div>
                    </div>
                    @if($notif->complaint_id)
                        <a href="{{ route('complaints.show', $notif->complaint_id) }}" class="btn btn-secondary btn-sm">Lihat</a>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
@endif
@endsection
