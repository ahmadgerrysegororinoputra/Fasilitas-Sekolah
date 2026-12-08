@extends('layouts.app')

@section('title', 'Masuk ke Akun')

@section('content')
@php
    $isRegisterActive = old('name') !== null || $errors->has('name') || $errors->has('password_confirmation');
@endphp

<style>
    /* Full-Screen Seamless Editorial Showcase Theme - Auth Page (Matches Home Page) */
    body {
        background: #F7E6DF;
        color: #231917;
        min-height: 100vh;
    }

    /* Navbar Override (Matches Home Page) */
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

    /* Footer Override (Matches Home Page) */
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

    /* Full-Width Container + Seamless Organic Background */
    .container {
        max-width: 100%;
        width: 100%;
        margin: 0;
        padding: 0;
    }

    .sq-auth-page {
        position: relative;
        overflow: hidden;
        background: #F7E6DF;
        min-height: calc(100vh - 122px);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 36px 20px;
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

    .auth-page-wrap {
        position: relative;
        z-index: 2;
        width: 100%;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }

    .auth-container {
        background-color: #FFFFFF;
        border-radius: 24px;
        box-shadow: 0 24px 54px rgba(45, 28, 22, 0.16), 0 0 0 1px rgba(182, 132, 108, 0.22);
        position: relative;
        overflow: hidden;
        width: 100%;
        max-width: 820px;
        min-height: 510px;
    }

    .auth-container p {
        font-size: 13px;
        line-height: 1.5;
        letter-spacing: 0.2px;
        margin: 14px 0;
    }

    .auth-container span.auth-subtitle {
        font-size: 12px;
        color: #8A6F5E;
        margin-bottom: 10px;
        display: block;
    }

    .auth-container a.auth-link {
        color: #6B5344;
        font-size: 12.5px;
        text-decoration: none;
        margin: 10px 0 14px;
        display: inline-block;
        transition: color 0.2s ease;
    }

    .auth-container a.auth-link:hover {
        color: #B6846C;
    }

    .auth-btn {
        background: #1F1918;
        color: #FFFFFF;
        font-size: 12px;
        padding: 11px 42px;
        border: 1px solid transparent;
        border-radius: 6px;
        font-weight: 700;
        letter-spacing: 0.8px;
        text-transform: uppercase;
        margin-top: 8px;
        cursor: pointer;
        box-shadow: 0 6px 18px rgba(31, 25, 24, 0.22);
        transition: background-color 0.2s ease, box-shadow 0.2s ease, transform 0.1s ease;
    }

    .auth-btn:hover {
        background: #362C2A;
        box-shadow: 0 8px 22px rgba(31, 25, 24, 0.3);
    }

    .auth-btn:active {
        transform: scale(0.98);
    }

    .auth-btn.auth-btn-hidden {
        background: transparent;
        color: #FFFFFF;
        border-color: rgba(255, 255, 255, 0.85);
        box-shadow: none;
    }

    .auth-btn.auth-btn-hidden:hover {
        background-color: rgba(255, 255, 255, 0.16);
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.12);
    }

    .auth-container form {
        background-color: #FFFFFF;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-direction: column;
        padding: 0 40px;
        height: 100%;
        text-align: center;
    }

    .auth-title {
        font-size: 26px;
        font-weight: 700;
        color: #1F1918;
        margin-bottom: 12px;
    }

    .auth-input {
        background-color: #FBF4EF;
        border: 1px solid #E8D7CB;
        margin: 6px 0;
        padding: 11px 15px;
        font-size: 13.5px;
        border-radius: 8px;
        width: 100%;
        outline: none;
        color: #231917;
        transition: border-color 0.2s ease, background-color 0.2s ease;
    }

    .auth-input:focus {
        background-color: #FFFFFF;
        border-color: #B6846C;
        box-shadow: 0 0 0 3px rgba(182, 132, 108, 0.18);
    }

    .form-container {
        position: absolute;
        top: 0;
        height: 100%;
        transition: all 0.6s ease-in-out;
    }

    .sign-in {
        left: 0;
        width: 50%;
        z-index: 2;
    }

    .auth-container.active .sign-in {
        transform: translateX(100%);
        opacity: 0;
        pointer-events: none;
    }

    .sign-up {
        left: 0;
        width: 50%;
        opacity: 0;
        z-index: 1;
        pointer-events: none;
    }

    .auth-container.active .sign-up {
        transform: translateX(100%);
        opacity: 1;
        z-index: 5;
        pointer-events: auto;
        animation: authMove 0.6s;
    }

    @keyframes authMove {
        0%, 49.99% {
            opacity: 0;
            z-index: 1;
        }
        50%, 100% {
            opacity: 1;
            z-index: 5;
        }
    }

    .social-icons {
        margin: 8px 0 14px;
        display: flex;
        gap: 8px;
        justify-content: center;
    }

    .social-icons button {
        border: 1px solid #D9C3AA;
        border-radius: 8px;
        display: inline-flex;
        justify-content: center;
        align-items: center;
        width: 38px;
        height: 38px;
        background: #FFFBF5;
        color: #5E483B;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        transition: border-color 0.2s ease, color 0.2s ease, background-color 0.2s ease;
    }

    .social-icons button:hover {
        border-color: #C2593F;
        color: #A6442C;
        background-color: #F6E3DC;
        box-shadow: 0 4px 10px rgba(194, 89, 63, 0.16);
    }

    .toggle-container {
        position: absolute;
        top: 0;
        left: 50%;
        width: 50%;
        height: 100%;
        overflow: hidden;
        transition: all 0.6s ease-in-out;
        border-radius: 110px 0 0 90px;
        z-index: 20;
    }

    .auth-container.active .toggle-container {
        transform: translateX(-100%);
        border-radius: 0 110px 90px 0;
    }

    .toggle {
        background: linear-gradient(135deg, #C48F76 0%, #B6846C 55%, #9B6B54 100%);
        color: #FFFFFF;
        position: relative;
        left: -100%;
        height: 100%;
        width: 200%;
        transform: translateX(0);
        transition: all 0.6s ease-in-out;
    }

    .auth-container.active .toggle {
        transform: translateX(50%);
    }

    .toggle-panel {
        position: absolute;
        width: 50%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-direction: column;
        padding: 0 34px;
        text-align: center;
        top: 0;
        transform: translateX(0);
        transition: all 0.6s ease-in-out;
    }

    .toggle-panel h2 {
        font-size: 26px;
        font-weight: 700;
        color: #ffffff;
        margin-bottom: 4px;
    }

    .toggle-panel p {
        color: rgba(255, 255, 255, 0.9);
    }

    .toggle-left {
        transform: translateX(-200%);
    }

    .auth-container.active .toggle-left {
        transform: translateX(0);
    }

    .toggle-right {
        right: 0;
        transform: translateX(0);
    }

    .auth-container.active .toggle-right {
        transform: translateX(200%);
    }

    .auth-alert {
        width: 100%;
        background-color: #fef2f2;
        border: 1px solid #fecaca;
        color: #b91c1c;
        border-radius: 8px;
        padding: 8px 12px;
        font-size: 12px;
        text-align: left;
        margin-bottom: 10px;
    }

    .auth-alert-success {
        width: 100%;
        background-color: #ecfdf5;
        border: 1px solid #a7f3d0;
        color: #047857;
        border-radius: 8px;
        padding: 8px 12px;
        font-size: 12px;
        text-align: left;
        margin-bottom: 10px;
    }

    .mobile-switch {
        display: none;
        margin-top: 14px;
        font-size: 12.5px;
        color: #6B5344;
    }

    .mobile-switch button {
        background: none;
        border: none;
        color: #C2593F;
        font-weight: 700;
        cursor: pointer;
        padding: 0;
        font-size: 12.5px;
    }

    .demo-accounts-card {
        width: 100%;
        max-width: 820px;
        margin-top: 16px;
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
        border: 1px solid rgba(255, 255, 255, 0.85);
        border-radius: 16px;
        padding: 14px 18px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
        font-size: 13px;
        color: #5E483B;
        box-shadow: 0 12px 30px rgba(31, 25, 24, 0.08);
    }

    .demo-accounts-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .demo-pill-btn {
        background: #F7EDE5;
        border: 1px solid #E5D4C0;
        color: #231917;
        border-radius: 6px;
        padding: 6px 12px;
        font-size: 12.5px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .demo-pill-btn:hover {
        border-color: #1F1918;
        color: #FFFFFF;
        background: #1F1918;
        box-shadow: 0 4px 12px rgba(31, 25, 24, 0.2);
    }

    @media (max-width: 768px) {
        .auth-container {
            min-height: 540px;
            border-radius: 20px;
        }

        .toggle-container {
            display: none;
        }

        .sign-in,
        .sign-up {
            width: 100%;
        }

        .auth-container.active .sign-in {
            transform: translateX(-100%);
        }

        .auth-container.active .sign-up {
            transform: translateX(0);
        }

        .auth-container form {
            padding: 0 24px;
        }

        .mobile-switch {
            display: block;
        }

        .demo-accounts-card {
            flex-direction: column;
            align-items: flex-start;
        }
    }
</style>

<div class="sq-auth-page">
    <svg class="sq-page-bg" viewBox="0 0 1440 900" preserveAspectRatio="xMidYMin slice" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
        <rect width="1440" height="900" fill="#F7E6DF"/>
        <path d="M0,0 L1120,0 C980,180 780,170 570,250 C365,328 210,500 0,520 Z" fill="#B6846C"/>
        <path d="M0,410 C180,435 270,560 240,740 C215,840 110,885 0,900 Z" fill="#E3C1AB"/>
        <path d="M1440,420 C1240,400 1040,500 1010,680 C985,810 1120,885 1440,900 Z" fill="#DFC2AE"/>
    </svg>

<div class="auth-page-wrap">
    <div class="auth-container {{ $isRegisterActive ? 'active' : '' }}" id="authContainer">
        <!-- Sign Up Form -->
        <div class="form-container sign-up">
            <form method="POST" action="{{ route('register.process') }}">
                @csrf
                <h1 class="auth-title">Create Account</h1>
                <span class="auth-subtitle">Daftar akun siswa untuk pengaduan fasilitas</span>

                @if($isRegisterActive && isset($errors) && $errors->any())
                    <div class="auth-alert">
                        @foreach($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <input
                    type="text"
                    name="name"
                    class="auth-input"
                    placeholder="Nama Lengkap"
                    value="{{ old('name') }}"
                    required
                >
                <input
                    type="email"
                    name="email"
                    class="auth-input"
                    placeholder="Email (nama@sekolah.test)"
                    value="{{ $isRegisterActive ? old('email') : '' }}"
                    required
                >
                <input
                    type="password"
                    name="password"
                    class="auth-input"
                    placeholder="Password (min. 6 karakter)"
                    required
                >
                <input
                    type="password"
                    name="password_confirmation"
                    class="auth-input"
                    placeholder="Konfirmasi Password"
                    required
                >

                <button type="submit" class="auth-btn">Sign Up</button>

                <div class="mobile-switch">
                    Sudah punya akun? <button type="button" id="mobileLoginBtn">Sign In</button>
                </div>
            </form>
        </div>

        <!-- Sign In Form -->
        <div class="form-container sign-in">
            <form method="POST" action="{{ route('login.process') }}">
                @csrf
                <h1 class="auth-title">Sign In</h1>

                <div class="social-icons" aria-label="Pilih Cepat Akun Demo">
                    <button type="button" onclick="setLogin('siswa@sekolah.test')" title="Isi Cepat: Siswa">S</button>
                    <button type="button" onclick="setLogin('guru@sekolah.test')" title="Isi Cepat: Guru">G</button>
                    <button type="button" onclick="setLogin('teknisi@sekolah.test')" title="Isi Cepat: Teknisi">T</button>
                    <button type="button" onclick="setLogin('admin@sekolah.test')" title="Isi Cepat: Admin">A</button>
                </div>

                <span class="auth-subtitle">Sign In With Email &amp; Password</span>

                @if(session('auth_success'))
                    <div class="auth-alert-success">
                        {{ session('auth_success') }}
                    </div>
                @endif

                @if(!$isRegisterActive && isset($errors) && $errors->any())
                    <div class="auth-alert">
                        @foreach($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <input
                    type="email"
                    id="email"
                    name="email"
                    class="auth-input"
                    placeholder="Enter E-mail"
                    value="{{ !$isRegisterActive ? old('email') : '' }}"
                    required
                    autofocus
                >
                <input
                    type="password"
                    id="password"
                    name="password"
                    class="auth-input"
                    placeholder="Enter Password"
                    required
                >

                <a href="#" class="auth-link" onclick="event.preventDefault(); alert('Silakan hubungi admin sekolah untuk reset password akun Anda.');">
                    Forgot Password?
                </a>

                <button type="submit" class="auth-btn">Sign In</button>

                <div class="mobile-switch">
                    Belum punya akun siswa? <button type="button" id="mobileRegisterBtn">Sign Up</button>
                </div>
            </form>
        </div>

        <!-- Sliding Red Overlay Panel -->
        <div class="toggle-container">
            <div class="toggle">
                <div class="toggle-panel toggle-left">
                    <h2>Welcome Back!</h2>
                    <p>Sudah punya akun? Masuk untuk memantau laporan fasilitas sekolah</p>
                    <button type="button" class="auth-btn auth-btn-hidden" id="login">Sign In</button>
                </div>
                <div class="toggle-panel toggle-right">
                    <h2>Hallo</h2>
                    <p>Sign up now and enjoy our site</p>
                    <button type="button" class="auth-btn auth-btn-hidden" id="register">Sign Up</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Pilihan cepat akun demo -->
    <div class="demo-accounts-card">
        <div style="font-weight: 600; color: #334155;">Akun Uji Coba (Klik untuk isi cepat):</div>
        <div class="demo-accounts-actions">
            <button type="button" class="demo-pill-btn" onclick="setLogin('siswa@sekolah.test')">Siswa</button>
            <button type="button" class="demo-pill-btn" onclick="setLogin('guru@sekolah.test')">Guru</button>
            <button type="button" class="demo-pill-btn" onclick="setLogin('teknisi@sekolah.test')">Teknisi</button>
            <button type="button" class="demo-pill-btn" onclick="setLogin('admin@sekolah.test')">Admin</button>
        </div>
    </div>
</div>
</div>

<script>
    const authContainer = document.getElementById('authContainer');
    const registerBtn = document.getElementById('register');
    const loginBtn = document.getElementById('login');
    const mobileRegisterBtn = document.getElementById('mobileRegisterBtn');
    const mobileLoginBtn = document.getElementById('mobileLoginBtn');

    if (registerBtn) {
        registerBtn.addEventListener('click', () => {
            authContainer.classList.add('active');
        });
    }

    if (loginBtn) {
        loginBtn.addEventListener('click', () => {
            authContainer.classList.remove('active');
        });
    }

    if (mobileRegisterBtn) {
        mobileRegisterBtn.addEventListener('click', () => {
            authContainer.classList.add('active');
        });
    }

    if (mobileLoginBtn) {
        mobileLoginBtn.addEventListener('click', () => {
            authContainer.classList.remove('active');
        });
    }

    function setLogin(email) {
        authContainer.classList.remove('active');
        document.getElementById('email').value = email;
        document.getElementById('password').value = 'password';
    }
</script>
@endsection
