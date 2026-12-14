@extends('layouts.app')

@section('title', 'Kelola Pengguna')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 12px;">
    <div>
        <h1 style="font-size: 22px; font-weight: 700; color: #2D1E17; margin-bottom: 4px;">Kelola Pengguna &amp; Role</h1>
        <p style="font-size: 14px; color: #8A6F5E; margin: 0;">
            Pendaftaran umum otomatis menjadi <strong>Siswa</strong>. Ubah role ke <strong>Guru</strong>, <strong>Teknisi</strong>, atau <strong>Admin</strong> setelah dikonfirmasi.
        </p>
    </div>
    <div style="display: flex; gap: 8px; flex-wrap: wrap; align-items: center;">
        <a href="{{ route('admin.users.export.excel', request()->only(['q', 'role'])) }}" data-no-transition class="btn btn-secondary btn-sm" title="Unduh daftar pengguna format Excel (.xlsx)">
            📊 Unduh Excel
        </a>
        <a href="{{ route('dashboard') }}" class="btn btn-secondary btn-sm">&larr; Kembali ke Dashboard</a>
    </div>
</div>

@if($errors->any())
    <div class="alert alert-danger">
        @foreach($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif

<div class="card">
    <div class="card-header">
        <h2 class="card-title" style="font-size: 16px;">Tambah Akun Baru (Opsional)</h2>
    </div>

    <form method="POST" action="{{ route('admin.users.store') }}" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 12px; align-items: end;">
        @csrf
        <div>
            <label for="new_name" class="form-label" style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 4px;">Nama Lengkap</label>
            <input type="text" id="new_name" name="name" class="form-control" value="{{ old('name') }}" placeholder="Contoh: Ibu Sari" required>
        </div>
        <div>
            <label for="new_email" class="form-label" style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 4px;">Email</label>
            <input type="email" id="new_email" name="email" class="form-control" value="{{ old('email') }}" placeholder="nama@sekolah.test" required>
        </div>
        <div>
            <label for="new_password" class="form-label" style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 4px;">Password</label>
            <input type="password" id="new_password" name="password" class="form-control" placeholder="Min. 6 karakter" required>
        </div>
        <div>
            <label for="new_role" class="form-label" style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 4px;">Role</label>
            <select id="new_role" name="role" class="form-control" required>
                @foreach($roles as $r)
                    <option value="{{ $r }}" {{ old('role') === $r ? 'selected' : '' }}>{{ ucfirst($r) }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center;">+ Tambah Akun</button>
        </div>
    </form>
</div>

<div class="card">
    <div class="card-header" style="flex-wrap: wrap; gap: 12px;">
        <h2 class="card-title" style="font-size: 16px;">Daftar Pengguna ({{ $users->count() }})</h2>

        <form method="GET" action="{{ route('admin.users.index') }}" style="display: flex; gap: 8px; flex-wrap: wrap; align-items: center;">
            <input
                type="text"
                name="q"
                class="form-control"
                style="width: 210px; padding: 6px 10px; font-size: 13px;"
                placeholder="Cari nama atau email..."
                value="{{ $search }}"
            >
            <select name="role" class="form-control" style="width: 140px; padding: 6px 10px; font-size: 13px;">
                <option value="">Semua Role</option>
                @foreach($roles as $r)
                    <option value="{{ $r }}" {{ $roleFilter === $r ? 'selected' : '' }}>{{ ucfirst($r) }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-secondary btn-sm">Filter</button>
            @if($search !== '' || $roleFilter !== '')
                <a href="{{ route('admin.users.index') }}" class="btn btn-secondary btn-sm">Reset</a>
            @endif
        </form>
    </div>

    @if($users->count())
        <div class="table-responsive">
            <table class="table js-datatable">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Role Saat Ini</th>
                        <th>Terdaftar</th>
                        <th class="no-sort" style="text-align: right;">Ubah Role</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                        <tr>
                            <td style="font-weight: 600;">
                                {{ $user->name }}
                                @if($user->id === auth()->id())
                                    <span style="font-size: 11px; color: #8A6F5E; font-weight: 500;">(Anda)</span>
                                @endif
                            </td>
                            <td><code>{{ $user->email }}</code></td>
                            <td>
                                <span class="badge" style="background-color: #F2E7D8; color: #5E483B;">
                                    {{ ucfirst($user->role) }}
                                </span>
                            </td>
                            <td style="font-size: 13px; color: #8A6F5E;">
                                {{ $user->created_at ? $user->created_at->format('d M Y H:i') : '-' }}
                            </td>
                            <td style="text-align: right;">
                                <form method="POST" action="{{ route('admin.users.update-role', $user) }}" style="display: inline-flex; gap: 6px; align-items: center;">
                                    @csrf
                                    @method('PATCH')
                                    <select name="role" class="form-control" style="width: 120px; padding: 5px 8px; font-size: 13px;">
                                        @foreach($roles as $r)
                                            <option value="{{ $r }}" {{ $user->role === $r ? 'selected' : '' }}>{{ ucfirst($r) }}</option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <p style="text-align: center; color: #8A6F5E; padding: 24px 0; margin: 0;">
            Tidak ada pengguna yang cocok dengan pencarian.
        </p>
    @endif
</div>
@endsection
