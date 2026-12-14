<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Fasilitas Sekolah') - Pengaduan Fasilitas</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            background-color: #F7E6DF;
            color: #231917;
            line-height: 1.5;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            position: relative;
        }

        .sq-global-bg {
            position: fixed;
            inset: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            pointer-events: none;
        }

        /* Navbar */
        .navbar {
            background: rgba(255, 255, 255, 0.78);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.55);
            position: sticky;
            top: 0;
            z-index: 50;
        }

        .navbar-container {
            max-width: 1120px;
            margin: 0 auto;
            padding: 0 16px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: #1F1918;
            font-weight: 700;
            font-size: 16px;
        }

        .navbar-brand .logo-square {
            width: 32px;
            height: 32px;
            background: #C2593F;
            color: #ffffff;
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .nav-link {
            text-decoration: none;
            color: #574945;
            font-size: 14px;
            padding: 6px 12px;
            border-radius: 6px;
            transition: background 0.15s ease, color 0.15s ease;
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
            font-weight: 600;
        }

        .nav-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 18px;
            height: 18px;
            padding: 0 5px;
            font-size: 11px;
            font-weight: 700;
            line-height: 1;
            color: #ffffff;
            background-color: #B6846C;
            border-radius: 9999px;
            margin-left: 6px;
            vertical-align: middle;
        }

        .nav-user {
            display: flex;
            align-items: center;
            gap: 10px;
            padding-left: 10px;
            border-left: 1px solid #E5D4C0;
        }

        .user-info {
            font-size: 13px;
            text-align: right;
            line-height: 1.3;
        }

        .user-name {
            font-weight: 600;
            color: #2D1E17;
        }

        .user-role {
            font-size: 11px;
            color: #8A6F5E;
            text-transform: capitalize;
        }

        /* Container */
        .container {
            max-width: 1120px;
            width: 100%;
            margin: 28px auto 40px;
            padding: 0 16px;
            flex: 1;
        }

        /* Card */
        .card {
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.85);
            border-radius: 18px;
            padding: 24px 26px;
            margin-bottom: 20px;
            box-shadow: 0 14px 36px rgba(31, 25, 24, 0.08);
        }

        .card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 16px;
            padding-bottom: 12px;
            border-bottom: 1px solid #EFE2D2;
        }

        .card-title {
            font-size: 18px;
            font-weight: 700;
            color: #1F1918;
        }

        /* Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 9px 18px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            border: 1px solid transparent;
            cursor: pointer;
            line-height: 1.4;
            font-family: inherit;
            transition: all 0.18s ease;
        }

        .btn-primary {
            background-color: #1F1918;
            color: #ffffff;
            border-color: #1F1918;
            box-shadow: 0 4px 12px rgba(31, 25, 24, 0.2);
        }

        .btn-primary:hover {
            background-color: #362C2A;
            border-color: #362C2A;
            box-shadow: 0 6px 16px rgba(31, 25, 24, 0.28);
            transform: translateY(-1px);
        }

        .btn-secondary {
            background-color: rgba(255, 255, 255, 0.9);
            color: #1F1918;
            border-color: rgba(31, 25, 24, 0.15);
        }

        .btn-secondary:hover {
            background-color: #FFFFFF;
            border-color: #1F1918;
        }

        .btn-danger {
            background-color: #dc2626;
            color: #ffffff;
            border-color: #dc2626;
        }

        .btn-danger:hover {
            background-color: #b91c1c;
        }

        .btn-sm {
            padding: 5px 10px;
            font-size: 13px;
        }

        /* Table */
        .table-responsive {
            width: 100%;
            overflow-x: auto;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        .table th {
            background-color: #F2E7D8;
            padding: 10px 14px;
            font-size: 13px;
            font-weight: 600;
            color: #5E483B;
            border-bottom: 2px solid #E5D4C0;
            white-space: nowrap;
        }

        .table td {
            padding: 12px 14px;
            font-size: 14px;
            color: #3D2B22;
            border-bottom: 1px solid #F0E4D4;
            vertical-align: middle;
        }

        .table tbody tr:hover td {
            background-color: #F9F2E8;
        }

        /* Badges */
        .badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 600;
            text-transform: capitalize;
        }

        .badge-menunggu { background-color: #fef3c7; color: #92400e; }
        .badge-diproses { background-color: #dbeafe; color: #1e40af; }
        .badge-selesai  { background-color: #dcfce7; color: #166534; }
        .badge-ditolak  { background-color: #fee2e2; color: #991b1b; }

        /* Stepper Tracking */
        .stepper-container {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            position: relative;
            margin: 14px 0 8px;
        }

        .stepper-track {
            position: absolute;
            top: 14px;
            left: 40px;
            right: 40px;
            height: 2px;
            background-color: #E5D4C0;
            z-index: 1;
        }

        .step-item {
            position: relative;
            z-index: 2;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            flex: 1;
        }

        .step-circle {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background-color: #ffffff;
            border: 2px solid #cbd5e1;
            color: #64748b;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .step-item.completed .step-circle {
            background-color: #16a34a;
            border-color: #16a34a;
            color: #ffffff;
        }

        .step-item.active .step-circle {
            background-color: #C2593F;
            border-color: #C2593F;
            color: #ffffff;
            box-shadow: 0 0 0 3px #F6E3DC;
        }

        .step-item.rejected .step-circle {
            background-color: #dc2626;
            border-color: #dc2626;
            color: #ffffff;
        }

        .step-title {
            font-size: 13px;
            font-weight: 600;
            color: #2D1E17;
            margin-bottom: 2px;
        }

        .step-desc {
            font-size: 11px;
            color: #8A6F5E;
            max-width: 140px;
            line-height: 1.3;
        }

        @media (max-width: 640px) {
            .stepper-container {
                flex-direction: column;
                gap: 16px;
            }

            .stepper-track {
                top: 14px;
                bottom: 14px;
                left: 14px;
                right: auto;
                width: 2px;
                height: auto;
            }

            .step-item {
                flex-direction: row;
                align-items: flex-start;
                text-align: left;
                gap: 12px;
                width: 100%;
            }

            .step-circle {
                margin-bottom: 0;
                flex-shrink: 0;
            }

            .step-desc {
                max-width: none;
            }
        }

        /* Forms */
        .form-group {
            margin-bottom: 16px;
        }

        .form-label {
            display: block;
            font-size: 13.5px;
            font-weight: 600;
            color: #3D2B22;
            letter-spacing: 0.01em;
            margin-bottom: 7px;
        }

        .form-label .required {
            color: #C2593F;
        }

        .form-control,
        .form-select,
        textarea {
            width: 100%;
            padding: 10px 14px;
            border: 1.5px solid #DECBB4;
            border-radius: 10px;
            font-size: 14px;
            color: #2D1E17;
            background-color: #FFFFFF;
            font-family: inherit;
            transition: border-color 0.2s ease, box-shadow 0.2s ease, background-color 0.2s ease;
        }

        .form-control::placeholder,
        textarea::placeholder {
            color: #A8907E;
        }

        .form-control:hover,
        .form-select:hover,
        textarea:hover {
            border-color: #C4A58B;
        }

        .form-select {
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%23A6442C' stroke-width='2.2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 14px center;
            background-size: 16px;
            padding-right: 40px;
            cursor: pointer;
        }

        .form-select option {
            background-color: #FFFBF5;
            color: #2D1E17;
            padding: 8px;
        }

        input[type="file"].form-control {
            padding: 7px 10px;
            background-color: #FAF4EC;
            color: #5E483B;
            cursor: pointer;
        }

        input[type="file"].form-control::file-selector-button {
            background-color: #F6E3DC;
            color: #A6442C;
            border: 1px solid #E5B8AA;
            border-radius: 7px;
            padding: 6px 14px;
            margin-right: 12px;
            font-size: 13px;
            font-weight: 600;
            font-family: inherit;
            cursor: pointer;
            transition: all 0.15s ease;
        }

        input[type="file"].form-control::file-selector-button:hover {
            background-color: #C2593F;
            color: #FFFBF5;
            border-color: #C2593F;
        }

        .form-control:focus,
        .form-select:focus,
        textarea:focus {
            outline: none;
            border-color: #C2593F;
            background-color: #FFFFFF;
            box-shadow: 0 0 0 3px rgba(194, 89, 63, 0.16);
        }

        .form-text {
            font-size: 12px;
            color: #8A6F5E;
            margin-top: 6px;
        }

        /* Alerts */
        .alert {
            padding: 12px 16px;
            border-radius: 6px;
            font-size: 14px;
            margin-bottom: 16px;
        }

        .alert-success {
            background-color: #f0fdf4;
            color: #166534;
            border: 1px solid #bbf7d0;
        }

        .alert-danger {
            background-color: #fef2f2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        /* Footer */
        .footer {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(12px);
            border-top: 1px solid rgba(255, 255, 255, 0.6);
            padding: 18px 0;
            font-size: 13px;
            color: #5E483B;
            margin-top: auto;
        }

        .footer-container {
            max-width: 1120px;
            margin: 0 auto;
            padding: 0 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
        }

        .footer a {
            color: #A6442C;
            text-decoration: none;
        }

        .footer a:hover {
            text-decoration: underline;
        }

        /* Page Transition */
        @keyframes pageFadeIn {
            from {
                opacity: 0;
                transform: translateY(6px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        main.container {
            animation: pageFadeIn 0.24s ease-out both;
            transition: opacity 0.16s ease, transform 0.16s ease;
        }

        body.page-leaving main.container {
            opacity: 0;
            transform: translateY(-4px);
        }

        @media (prefers-reduced-motion: reduce) {
            main.container {
                animation: none;
                transition: none;
            }
            body.page-leaving main.container {
                opacity: 1;
                transform: none;
            }
        }

        @media (max-width: 768px) {
            .navbar-container {
                height: auto;
                padding: 12px 16px;
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }

            .nav-links {
                flex-wrap: wrap;
                width: 100%;
            }

            .nav-user {
                border-left: none;
                padding-left: 0;
                width: 100%;
                justify-content: space-between;
                border-top: 1px solid #f1f5f9;
                padding-top: 8px;
            }
        }
    </style>
    <link rel="stylesheet" href="https://cdn.datatables.net/2.1.8/css/dataTables.dataTables.min.css">
    <style>
        /* DataTables Warm Theme Overrides */
        .dt-container {
            padding: 12px 16px;
            font-size: 13.5px;
            color: #2D1E17;
        }
        .card > .table-responsive > .dt-container {
            padding: 4px 0 0;
        }
        .dt-container .dt-length,
        .dt-container .dt-search {
            margin-bottom: 10px;
            color: #5E483B;
            font-size: 13px;
        }
        .dt-container .dt-input {
            background-color: #FFFFFF;
            border: 1px solid #DECBB4;
            border-radius: 8px;
            padding: 5px 10px;
            color: #2D1E17;
            font-size: 13px;
        }
        .dt-container .dt-input:focus {
            outline: none;
            border-color: #C2593F;
        }
        .dt-container .dt-info {
            color: #8A6F5E;
            font-size: 12.5px;
        }
        .dt-container .dt-paging .dt-paging-button {
            border-radius: 6px !important;
            border: 1px solid transparent !important;
            color: #5E483B !important;
            padding: 4px 10px !important;
            font-size: 13px !important;
        }
        .dt-container .dt-paging .dt-paging-button.current,
        .dt-container .dt-paging .dt-paging-button.current:hover {
            background: #C2593F !important;
            color: #FFFFFF !important;
            border-color: #C2593F !important;
        }
        .dt-container .dt-paging .dt-paging-button:hover:not(.disabled):not(.current) {
            background: #F6E3DC !important;
            color: #2D1E17 !important;
            border-color: #E5B8AA !important;
        }
        table.dataTable thead th,
        table.dataTable thead td {
            border-bottom: 1px solid #E5D4C0 !important;
        }
        table.dataTable tbody td {
            border-bottom: 1px solid #F2E7D8 !important;
        }
    </style>
</head>
<body>

<svg class="sq-global-bg" viewBox="0 0 1440 900" preserveAspectRatio="xMidYMin slice" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
    <rect width="1440" height="900" fill="#F7E6DF"/>
    <path d="M0,0 L1120,0 C980,180 780,170 570,250 C365,328 210,500 0,520 Z" fill="#B6846C"/>
    <path d="M0,410 C180,435 270,560 240,740 C215,840 110,885 0,900 Z" fill="#E3C1AB"/>
    <path d="M1440,420 C1240,400 1040,500 1010,680 C985,810 1120,885 1440,900 Z" fill="#DFC2AE"/>
</svg>

<header class="navbar">
    <div class="navbar-container">
        <a href="{{ route('home') }}" class="navbar-brand">
            <span>Pengaduan Fasilitas</span>
        </a>

        @auth
            @php
                $pendingNotifCount = auth()->user()->pendingNotificationsCount();
            @endphp
            <nav class="nav-links">
                <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a>
                <a href="{{ route('complaints.index') }}" class="nav-link {{ request()->routeIs('complaints.index') ? 'active' : '' }}">
                    Daftar Pengaduan
                    @if($pendingNotifCount > 0)
                        <span class="nav-badge" title="{{ $pendingNotifCount }} pengaduan memerlukan perhatian">{{ $pendingNotifCount }}</span>
                    @endif
                </a>
                @if(auth()->user()->role === 'siswa')
                    <a href="{{ route('complaints.create') }}" class="nav-link {{ request()->routeIs('complaints.create') ? 'active' : '' }}">Buat Pengaduan</a>
                @endif
                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('admin.users.index') }}" class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">Kelola Pengguna</a>
                    <a href="{{ route('admin.categories.index') }}" class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">Kelola Kategori</a>
                @endif
            </nav>

            <div class="nav-user">
                <div class="user-info">
                    <div class="user-name">{{ auth()->user()->name }}</div>
                    <div class="user-role">{{ auth()->user()->role }}</div>
                </div>
                <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                    @csrf
                    <button type="submit" class="btn btn-secondary btn-sm">Keluar</button>
                </form>
            </div>
        @else
            <nav class="nav-links">
                <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a>
                <a href="{{ route('login') }}" class="btn btn-primary btn-sm">Masuk</a>
            </nav>
        @endauth
    </div>
</header>

<main class="container">
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @yield('content')
</main>

<footer class="footer">
    <div class="footer-container">
        <div>&copy; {{ date('Y') }} Pengaduan Fasilitas Sekolah</div>
    </div>
</footer>

<script>
    (function () {
        window.addEventListener('pageshow', function () {
            document.body.classList.remove('page-leaving');
        });

        document.addEventListener('click', function (e) {
            if (e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) {
                return;
            }

            var link = e.target.closest('a[href]');
            if (!link) return;

            var rawHref = link.getAttribute('href');
            if (!rawHref || rawHref.charAt(0) === '#' || rawHref.indexOf('javascript:') === 0 || rawHref.indexOf('mailto:') === 0 || rawHref.indexOf('tel:') === 0) {
                return;
            }

            if ((link.target && link.target !== '_self') || link.hasAttribute('download') || link.hasAttribute('data-no-transition')) {
                return;
            }

            var targetUrl;
            try {
                targetUrl = new URL(link.href, window.location.href);
            } catch (err) {
                return;
            }

            if (targetUrl.origin !== window.location.origin) {
                return;
            }

            if (targetUrl.pathname === window.location.pathname && targetUrl.search === window.location.search && targetUrl.hash !== '') {
                return;
            }

            e.preventDefault();
            document.body.classList.add('page-leaving');
            setTimeout(function () {
                window.location.href = link.href;
            }, 150);
        });
    })();
</script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.min.js"></script>
<script>
    (function () {
        if (typeof window.jQuery === 'undefined' || typeof window.jQuery.fn.DataTable === 'undefined') {
            return;
        }

        window.jQuery(function ($) {
            $('.js-datatable').each(function () {
                if ($.fn.DataTable.isDataTable(this)) return;

                var $table = $(this);
                var pageLength = parseInt($table.attr('data-page-length') || '10', 10);

                $table.DataTable({
                    pageLength: pageLength,
                    lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, 'Semua']],
                    order: [],
                    columnDefs: [
                        { targets: 'no-sort', orderable: false, searchable: false }
                    ],
                    language: {
                        search: 'Cari:',
                        searchPlaceholder: 'Ketik kata kunci...',
                        lengthMenu: 'Tampilkan _MENU_ data',
                        info: 'Menampilkan _START_ - _END_ dari _TOTAL_ data',
                        infoEmpty: 'Menampilkan 0 data',
                        infoFiltered: '(disaring dari _MAX_ total data)',
                        zeroRecords: 'Tidak ada data yang cocok',
                        emptyTable: 'Belum ada data tersedia',
                    }
                });
            });
        });
    })();
</script>
@stack('scripts')
</body>
</html>
