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

@if(auth()->user()->role === 'admin')
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 16px; margin-bottom: 24px;">
    <div class="card" style="margin-bottom: 0;">
        <div class="card-header" style="margin-bottom: 12px;">
            <div>
                <h2 class="card-title" style="font-size: 16px;">Persentase Laporan Selesai</h2>
                <p style="font-size: 12.5px; color: #8A6F5E; margin: 2px 0 0;">
                    {{ $chartStats['selesai'] }} dari {{ $chartStats['total'] }} laporan telah beres dikerjakan
                </p>
            </div>
            <span style="font-size: 18px; font-weight: 700; color: #15803d; background: #dcfce7; padding: 4px 10px; border-radius: 9999px;">
                {{ $chartStats['completionRate'] }}%
            </span>
        </div>

        @if($chartStats['total'] > 0)
            <div style="position: relative; height: 240px; display: flex; align-items: center; justify-content: center;">
                <canvas id="complaintStatusChart"></canvas>
            </div>
        @else
            <div style="height: 240px; display: flex; align-items: center; justify-content: center; color: #8A6F5E; font-size: 13.5px;">
                Belum ada data laporan untuk ditampilkan.
            </div>
        @endif
    </div>

    <div class="card" style="margin-bottom: 0;">
        <div class="card-header" style="margin-bottom: 12px;">
            <div>
                <h2 class="card-title" style="font-size: 16px;">Tren Laporan (6 Bulan Terakhir)</h2>
                <p style="font-size: 12.5px; color: #8A6F5E; margin: 2px 0 0;">
                    Perbandingan laporan masuk dan yang selesai dikerjakan
                </p>
            </div>
        </div>
        <div style="position: relative; height: 240px;">
            <canvas id="complaintMonthlyChart"></canvas>
        </div>
    </div>
</div>
@endif

<div class="card">
    <div class="card-header">
        <h2 class="card-title" style="font-size: 16px;">Pengaduan Terkini</h2>
        <a href="{{ route('complaints.index') }}" class="btn btn-secondary btn-sm">Lihat Semua &rarr;</a>
    </div>

    @if($complaints->count())
        <div class="table-responsive">
            <table class="table js-datatable">
                <thead>
                    <tr>
                        <th>Judul</th>
                        <th>Fasilitas</th>
                        <th>Lokasi</th>
                        <th>Petugas</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th class="no-sort" style="text-align: right;">Aksi</th>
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

@if(auth()->user()->role === 'admin')
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<script>
    (function () {
        if (typeof Chart === 'undefined') return;

        var chartData = @json($chartStats);

        var statusCanvas = document.getElementById('complaintStatusChart');
        if (statusCanvas && chartData.total > 0) {
            new Chart(statusCanvas, {
                type: 'doughnut',
                data: {
                    labels: ['Selesai', 'Diproses', 'Menunggu'],
                    datasets: [{
                        data: [chartData.selesai, chartData.diproses, chartData.menunggu],
                        backgroundColor: ['#15803d', '#1d4ed8', '#b45309'],
                        borderColor: '#FFFBF5',
                        borderWidth: 2,
                        hoverOffset: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '64%',
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                color: '#2D1E17',
                                usePointStyle: true,
                                padding: 16
                            }
                        },
                        tooltip: {
                            callbacks: {
                                label: function (context) {
                                    var value = context.parsed || 0;
                                    var pct = chartData.total > 0
                                        ? ((value / chartData.total) * 100).toFixed(1)
                                        : '0.0';
                                    return context.label + ': ' + value + ' laporan (' + pct + '%)';
                                }
                            }
                        }
                    }
                }
            });
        }

        var monthlyCanvas = document.getElementById('complaintMonthlyChart');
        if (monthlyCanvas) {
            new Chart(monthlyCanvas, {
                type: 'bar',
                data: {
                    labels: chartData.monthlyLabels,
                    datasets: [
                        {
                            label: 'Total Laporan',
                            data: chartData.monthlyTotal,
                            backgroundColor: 'rgba(194, 89, 63, 0.75)',
                            borderColor: '#C2593F',
                            borderWidth: 1,
                            borderRadius: 6
                        },
                        {
                            label: 'Selesai Dikerjakan',
                            data: chartData.monthlySelesai,
                            backgroundColor: 'rgba(21, 128, 61, 0.8)',
                            borderColor: '#15803d',
                            borderWidth: 1,
                            borderRadius: 6
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                stepSize: 1,
                                precision: 0,
                                color: '#5E483B'
                            },
                            grid: {
                                color: 'rgba(138, 111, 94, 0.15)'
                            }
                        },
                        x: {
                            ticks: {
                                color: '#5E483B'
                            },
                            grid: {
                                display: false
                            }
                        }
                    },
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                color: '#2D1E17',
                                usePointStyle: true,
                                padding: 16
                            }
                        }
                    }
                }
            });
        }
    })();
</script>
@endpush
@endif
