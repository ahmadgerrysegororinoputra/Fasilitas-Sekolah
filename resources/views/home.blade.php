@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
<style>
    /* Full-Screen Seamless Editorial Showcase Theme - Homepage */
    body {
        background: #F7E6DF;
        color: #231917;
        min-height: 100vh;
    }

    /* Navbar Override */
    .navbar {
        background: rgba(255, 255, 255, 0.78);
        backdrop-filter: blur(18px);
        -webkit-backdrop-filter: blur(18px);
        border-bottom: 1px solid rgba(255, 255, 255, 0.55);
        position: sticky;
        top: 0;
        z-index: 50;
    }

    .navbar-brand {
        color: #1F1918;
    }

    .navbar-brand .logo-square {
        background: #1F1918;
        color: #FFFFFF;
        box-shadow: 0 4px 12px rgba(31, 25, 24, 0.18);
    }

    .nav-link {
        color: #574945;
    }

    .nav-link:hover {
        color: #1F1918;
        background-color: rgba(255, 255, 255, 0.75);
    }

    .nav-link.active {
        color: #1F1918;
        background-color: #FFFFFF;
        border: 1px solid rgba(31, 25, 24, 0.12);
        box-shadow: 0 2px 8px rgba(31, 25, 24, 0.06);
    }

    .nav-user {
        border-left-color: rgba(31, 25, 24, 0.15);
    }

    .user-name {
        color: #1F1918;
    }

    .user-role {
        color: #6B5C57;
    }

    .navbar .btn-secondary {
        background: rgba(255, 255, 255, 0.9);
        color: #1F1918;
        border: 1px solid rgba(31, 25, 24, 0.15);
        border-radius: 6px;
        padding: 7px 16px;
    }

    .navbar .btn-secondary:hover {
        background: #FFFFFF;
        border-color: #1F1918;
    }

    .navbar .btn-primary {
        background: #1F1918;
        color: #FFFFFF;
        border: none;
        border-radius: 6px;
        padding: 8px 18px;
        font-weight: 600;
        box-shadow: 0 4px 14px rgba(31, 25, 24, 0.2);
    }

    .navbar .btn-primary:hover {
        background: #362C2A;
        transform: translateY(-1px);
    }

    /* Main Container -> Full Width on Home */
    .container {
        max-width: 100%;
        width: 100%;
        margin: 0;
        padding: 0;
    }

    /* Seamless Full-Page Canvas */
    .sq-seamless-page {
        position: relative;
        overflow: hidden;
        background: #F7E6DF;
        width: 100%;
    }

    .sq-page-bg {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        pointer-events: none;
        z-index: 0;
    }

    /* Full-Screen Hero Section (Seamless) */
    .sq-hero-card {
        position: relative;
        z-index: 2;
        padding: 40px 24px 12px;
        display: flex;
        flex-direction: column;
    }

    .sq-hero-inner {
        position: relative;
        z-index: 2;
        max-width: 1120px;
        width: 100%;
        margin: 0 auto;
        display: flex;
        flex-direction: column;
    }

    .sq-below-container {
        position: relative;
        z-index: 2;
        max-width: 1120px;
        margin: 0 auto;
        padding: 28px 24px 48px;
    }

    /* Organic Layered Shapes (No Socks) */
    .sq-hero-bg {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        pointer-events: none;
        z-index: 0;
    }

    .sq-hero-top {
        position: relative;
        z-index: 2;
        max-width: 520px;
    }

    .sq-eyebrow {
        display: inline-block;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.14em;
        text-transform: uppercase;
        color: rgba(255, 255, 255, 0.92);
        background: rgba(255, 255, 255, 0.16);
        border: 1px solid rgba(255, 255, 255, 0.28);
        padding: 5px 12px;
        border-radius: 9999px;
        margin-bottom: 16px;
        backdrop-filter: blur(6px);
    }

    .sq-hero-title {
        font-size: 46px;
        line-height: 1.08;
        font-weight: 800;
        color: #FFFFFF;
        letter-spacing: -0.025em;
        margin: 0 0 14px;
        text-shadow: 0 2px 14px rgba(82, 46, 32, 0.18);
    }

    .sq-hero-subtitle {
        font-size: 15px;
        line-height: 1.6;
        color: rgba(255, 255, 255, 0.94);
        margin: 0 0 24px;
        max-width: 440px;
    }

    .sq-hero-actions {
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 26px;
    }

    .btn-sq-white {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #FFFFFF;
        color: #1F1918;
        font-size: 12.5px;
        font-weight: 700;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        padding: 13px 22px;
        border-radius: 4px;
        text-decoration: none;
        box-shadow: 0 10px 24px rgba(31, 25, 24, 0.16);
        transition: all 0.2s ease;
    }

    .btn-sq-white:hover {
        background: #FFFBF9;
        transform: translateY(-2px);
        box-shadow: 0 14px 28px rgba(31, 25, 24, 0.22);
    }

    .btn-sq-outline {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: rgba(255, 255, 255, 0.18);
        color: #FFFFFF;
        border: 1px solid rgba(255, 255, 255, 0.55);
        font-size: 12.5px;
        font-weight: 700;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        padding: 12px 20px;
        border-radius: 4px;
        text-decoration: none;
        backdrop-filter: blur(8px);
        transition: all 0.2s ease;
    }

    .btn-sq-outline:hover {
        background: rgba(255, 255, 255, 0.28);
        transform: translateY(-2px);
    }

    /* Center Laptop Mockup (Whole Laptop with Base, No Socks) */
    .sq-laptop-wrap {
        position: relative;
        z-index: 2;
        display: flex;
        flex-direction: column;
        align-items: center;
        margin-top: 4px;
    }

    .sq-laptop {
        width: 100%;
        max-width: 580px;
        background: #141416;
        border-radius: 16px 16px 6px 6px;
        padding: 12px 12px 10px;
        box-shadow: 0 22px 48px rgba(45, 28, 22, 0.24);
        border: 1px solid rgba(255, 255, 255, 0.14);
    }

    .sq-laptop-cam {
        width: 6px;
        height: 6px;
        background: #333338;
        border-radius: 50%;
        margin: 0 auto 9px;
    }

    .sq-laptop-screen {
        background: #FBF1EA;
        border-radius: 8px;
        padding: 22px 22px 20px;
        display: grid;
        grid-template-columns: 1.05fr 1fr;
        gap: 18px;
        align-items: center;
        border: 1px solid rgba(178, 128, 104, 0.22);
    }

    .sq-laptop-base {
        width: 100%;
        max-width: 650px;
        height: 14px;
        background: linear-gradient(180deg, #2C2C31 0%, #1B1B1F 100%);
        border-radius: 2px 2px 14px 14px;
        box-shadow: 0 18px 34px rgba(45, 28, 22, 0.26);
        position: relative;
    }

    .sq-laptop-base::before {
        content: '';
        position: absolute;
        top: 0;
        left: 50%;
        transform: translateX(-50%);
        width: 84px;
        height: 5px;
        background: #3F3F46;
        border-radius: 0 0 6px 6px;
    }

    .sq-screen-title {
        font-size: 19px;
        line-height: 1.2;
        font-weight: 700;
        color: #9C533B;
        margin: 0 0 10px;
    }

    .sq-screen-desc {
        font-size: 11.5px;
        line-height: 1.5;
        color: #6B5344;
        margin: 0 0 14px;
    }

    .sq-mini-badges {
        display: flex;
        gap: 6px;
        flex-wrap: wrap;
    }

    .sq-mini-badge {
        font-size: 10px;
        font-weight: 700;
        padding: 4px 8px;
        border-radius: 9999px;
    }

    .sq-badge-wait {
        background: #FBEBD8;
        color: #9A4D1A;
    }

    .sq-badge-proc {
        background: #F6E3DC;
        color: #A6442C;
    }

    .sq-badge-done {
        background: #E2F2E6;
        color: #1E6B3A;
    }

    .sq-screen-preview-card {
        background: #EED8C9;
        border-radius: 10px;
        padding: 14px;
        border: 1px solid rgba(178, 128, 104, 0.25);
    }

    .sq-preview-item {
        background: #FFFFFF;
        border-radius: 8px;
        padding: 10px 12px;
        margin-bottom: 8px;
        box-shadow: 0 4px 10px rgba(74, 46, 30, 0.06);
    }

    .sq-preview-item:last-child {
        margin-bottom: 0;
    }

    .sq-preview-label {
        font-size: 11.5px;
        font-weight: 700;
        color: #2D1E17;
        margin-bottom: 3px;
    }

    .sq-preview-meta {
        font-size: 10.5px;
        color: #7D6354;
    }

    /* 3-Step Feature Grid */
    .sq-feature-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
        margin-bottom: 24px;
    }

    .glass-feature-card {
        background: rgba(255, 255, 255, 0.88);
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
        border: 1px solid rgba(255, 255, 255, 0.85);
        border-radius: 16px;
        padding: 20px;
        box-shadow: 0 12px 30px rgba(31, 25, 24, 0.08);
        transition: all 0.2s ease;
    }

    .glass-feature-card:hover {
        transform: translateY(-2px);
        background: #FFFFFF;
        box-shadow: 0 16px 36px rgba(31, 25, 24, 0.12);
    }

    .glass-feature-top {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 10px;
    }

    .glass-icon-circle {
        width: 30px;
        height: 30px;
        border-radius: 50%;
        background: #B28068;
        color: #FFFFFF;
        font-size: 13px;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .glass-feature-title {
        font-size: 15px;
        font-weight: 700;
        color: #1F1918;
        margin: 0;
    }

    .glass-feature-desc {
        font-size: 13px;
        line-height: 1.55;
        color: #5E483B;
        margin: 0;
    }

    /* Glass Panels (Demo Table & Portfolio Banner) */
    .glass-panel {
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(18px);
        -webkit-backdrop-filter: blur(18px);
        border: 1px solid rgba(255, 255, 255, 0.85);
        border-radius: 18px;
        padding: 24px;
        margin-bottom: 24px;
        box-shadow: 0 14px 36px rgba(31, 25, 24, 0.08);
    }

    .glass-panel-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 18px;
        padding-bottom: 14px;
        border-bottom: 1px solid #EFE2D2;
    }

    .glass-panel-title {
        font-size: 17px;
        font-weight: 700;
        color: #1F1918;
        margin: 0;
    }

    .glass-panel-note {
        font-size: 12.5px;
        color: #6B5344;
    }

    .glass-panel code {
        background: #F6E3DC;
        color: #A6442C;
        padding: 3px 8px;
        border-radius: 6px;
        border: 1px solid rgba(194, 89, 63, 0.25);
        font-size: 12.5px;
    }

    .glass-panel .table th {
        background: #F7EDE5;
        color: #5E483B;
        border-bottom: 1px solid #E5D4C0;
        font-size: 12.5px;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .glass-panel .table td {
        color: #3D2B22;
        border-bottom: 1px solid #F2E7DC;
    }

    .glass-panel .table tbody tr:hover td {
        background: #FBF6F1;
    }

    .role-badge {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 9999px;
        font-size: 12px;
        font-weight: 600;
    }

    .role-siswa {
        background: #EFE4D6;
        color: #5E483B;
        border: 1px solid #D9C3AA;
    }

    .role-guru {
        background: #F5E6D3;
        color: #8A5326;
        border: 1px solid #E2C39E;
    }

    .role-teknisi {
        background: #FBEBD8;
        color: #9A4D1A;
        border: 1px solid #EAB98A;
    }

    .role-admin {
        background: #F6E3DC;
        color: #A6442C;
        border: 1px solid rgba(194, 89, 63, 0.4);
    }

    /* Footer Override */
    .footer {
        background: rgba(255, 255, 255, 0.8);
        backdrop-filter: blur(12px);
        border-top: 1px solid rgba(255, 255, 255, 0.6);
        color: #5E483B;
        padding: 18px 0;
    }

    .footer a {
        color: #A6442C;
    }

    @media (max-width: 820px) {
        .sq-hero-card {
            padding: 36px 20px 0;
            min-height: auto;
        }

        .sq-hero-title {
            font-size: 32px;
        }

        .sq-laptop-screen {
            grid-template-columns: 1fr;
        }

        .sq-feature-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="sq-seamless-page">
    <!-- Continuous Organic Warm Wave Background Across Entire Page -->
    <svg class="sq-page-bg" viewBox="0 0 1440 1200" preserveAspectRatio="xMidYMin slice" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
        <rect width="1440" height="1200" fill="#F7E6DF"/>
        <!-- Top Clay-Brown Wave -->
        <path d="M0,0 L1120,0 C980,180 780,170 570,250 C365,328 210,500 0,520 Z" fill="#B6846C"/>
        <!-- Left Warm Sand Curve (Continues smoothly past laptop) -->
        <path d="M0,410 C180,435 270,560 240,740 C215,890 110,960 0,980 Z" fill="#E3C1AB"/>
        <!-- Right Warm Beige Curve (Continues smoothly below laptop) -->
        <path d="M1440,460 C1240,440 1040,540 1010,720 C985,870 1120,980 1440,1010 Z" fill="#DFC2AE"/>
        <!-- Soft Bottom Clay Accent -->
        <path d="M1440,1060 C1220,1090 1020,1140 860,1200 L1440,1200 Z" fill="#EAD0BF"/>
    </svg>

<section class="sq-hero-card">

    <div class="sq-hero-inner">
        <div class="sq-hero-top">
            <span class="sq-eyebrow">Sistem Pengaduan Fasilitas</span>
            <h1 class="sq-hero-title">
                Laporkan semua fasilitas sekolah.
            </h1>
            <p class="sq-hero-subtitle">
                Sampaikan laporan kerusakan fasilitas kelas, laboratorium, atau area sekolah lainnya agar dapat segera di tindak lanjuti oleh guru dan teknisi.
            </p>

            <div class="sq-hero-actions">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn-sq-white">Buka Dashboard &rarr;</a>
                    @if(auth()->user()->role === 'siswa')
                        <a href="{{ route('complaints.create') }}" class="btn-sq-outline">Buat Pengaduan Baru</a>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="btn-sq-white">Masuk ke Akun &rarr;</a>
                @endauth
            </div>
        </div>

        <!-- Clean Laptop Preview Mockup (No Socks) -->
        <div class="sq-laptop-wrap" aria-hidden="true">
            <div class="sq-laptop">
                <div class="sq-laptop-cam"></div>
                <div class="sq-laptop-screen">
                    <div>
                        <h2 class="sq-screen-title">Pantau laporan lebih cepat &amp; rapi.</h2>
                        <p class="sq-screen-desc">
                            Semua laporan kerusakan tercatat lengkap beserta lokasi, kategori, foto bukti, dan progres perbaikan.
                        </p>
                        <div class="sq-mini-badges">
                            <span class="sq-mini-badge sq-badge-wait">Menunggu</span>
                            <span class="sq-mini-badge sq-badge-proc">Diproses</span>
                            <span class="sq-mini-badge sq-badge-done">Selesai</span>
                        </div>
                    </div>
                    <div class="sq-screen-preview-card">
                        <div class="sq-preview-item">
                            <div class="sq-preview-label">Proyektor Tidak Menyala</div>
                            <div class="sq-preview-meta">Lab Komputer 1 &bull; Diproses Teknisi</div>
                        </div>
                        <div class="sq-preview-item">
                            <div class="sq-preview-label">AC Ruang Kelas Bocor</div>
                            <div class="sq-preview-meta">Kelas XI IPA 2 &bull; Selesai Diperbaiki</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="sq-laptop-base"></div>
        </div>
    </div>
</section>

<div class="sq-below-container">
<div class="sq-feature-grid">
    <div class="glass-feature-card">
        <div class="glass-feature-top">
            <div class="glass-icon-circle">1</div>
            <h3 class="glass-feature-title">1. Kirim Laporan</h3>
        </div>
        <p class="glass-feature-desc">
            Tulis detail fasilitas yang rusak, nama ruangan/lokasi, serta ditujukan ke guru atau teknisi.
        </p>
    </div>

    <div class="glass-feature-card">
        <div class="glass-feature-top">
            <div class="glass-icon-circle">2</div>
            <h3 class="glass-feature-title">2. Foto Bukti</h3>
        </div>
        <p class="glass-feature-desc">
            Lampirkan foto kondisi fasilitas agar kerusakan dapat diidentifikasi dengan jelas.
        </p>
    </div>

    <div class="glass-feature-card">
        <div class="glass-feature-top">
            <div class="glass-icon-circle">3</div>
            <h3 class="glass-feature-title">3. Pantau Status</h3>
        </div>
        <p class="glass-feature-desc">
            Lihat progres penanganan laporan Anda (Menunggu, Diproses, hingga Selesai dikerjakan).
        </p>
    </div>
</div>

<div class="glass-panel">
    <div class="glass-panel-header">
        <h2 class="glass-panel-title">Akun Contoh untuk Pengujian</h2>
        <span class="glass-panel-note">Password semua akun: <code>password</code></span>
    </div>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Role</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><span class="role-badge role-siswa">Siswa</span></td>
                    <td>Siswa Contoh</td>
                    <td><code>siswa@sekolah.test</code></td>
                    <td>Dapat membuat dan melihat laporan miliknya</td>
                </tr>
                <tr>
                    <td><span class="role-badge role-guru">Guru</span></td>
                    <td>Bapak Guru</td>
                    <td><code>guru@sekolah.test</code></td>
                    <td>Melihat laporan yang ditujukan kepadanya &amp; update status</td>
                </tr>
                <tr>
                    <td><span class="role-badge role-teknisi">Teknisi</span></td>
                    <td>Teknisi Sekolah</td>
                    <td><code>teknisi@sekolah.test</code></td>
                    <td>Melihat tugas perbaikan teknis &amp; memberikan tanggapan</td>
                </tr>
                <tr>
                    <td><span class="role-badge role-admin">Admin</span></td>
                    <td>Admin Sekolah</td>
                    <td><code>admin@sekolah.test</code></td>
                    <td>Akses penuh ke semua laporan pengaduan</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
</div>
</div>
@endsection
