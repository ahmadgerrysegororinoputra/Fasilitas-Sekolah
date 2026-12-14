@extends('layouts.app')

@section('title', 'Kelola Kategori Fasilitas')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 12px;">
    <div>
        <h1 style="font-size: 22px; font-weight: 700; color: #2D1E17; margin-bottom: 4px;">Kelola Kategori Fasilitas</h1>
        <p style="font-size: 14px; color: #8A6F5E; margin: 0;">
            Tambah, ubah, atau hapus kategori fasilitas yang muncul pada form pengaduan.
        </p>
    </div>
    <a href="{{ route('dashboard') }}" class="btn btn-secondary btn-sm">&larr; Kembali ke Dashboard</a>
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
        <h2 class="card-title" style="font-size: 16px;">Tambah Kategori Baru</h2>
    </div>

    <form method="POST" action="{{ route('admin.categories.store') }}" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 12px; align-items: end;">
        @csrf
        <div>
            <label for="cat_name" class="form-label" style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 4px;">Nama Kategori</label>
            <input type="text" id="cat_name" name="name" class="form-control" value="{{ old('name') }}" placeholder="Contoh: Olahraga & Lapangan" required>
        </div>
        <div>
            <label for="cat_description" class="form-label" style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 4px;">Deskripsi (Opsional)</label>
            <input type="text" id="cat_description" name="description" class="form-control" value="{{ old('description') }}" placeholder="Contoh: Peralatan olahraga, ring basket, gawang">
        </div>
        <div>
            <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center;">+ Tambah Kategori</button>
        </div>
    </form>
</div>

<div class="card">
    <div class="card-header" style="flex-wrap: wrap; gap: 12px;">
        <h2 class="card-title" style="font-size: 16px;">Daftar Kategori ({{ $categories->count() }})</h2>

        <form method="GET" action="{{ route('admin.categories.index') }}" style="display: flex; gap: 8px; flex-wrap: wrap; align-items: center;">
            <input
                type="text"
                name="q"
                class="form-control"
                style="width: 220px; padding: 6px 10px; font-size: 13px;"
                placeholder="Cari nama atau deskripsi..."
                value="{{ $search }}"
            >
            <button type="submit" class="btn btn-secondary btn-sm">Cari</button>
            @if($search !== '')
                <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary btn-sm">Reset</a>
            @endif
        </form>
    </div>

    @if($categories->count())
        <div class="table-responsive">
            <table class="table js-datatable">
                <thead>
                    <tr>
                        <th>Nama Kategori</th>
                        <th>Deskripsi</th>
                        <th>Dipakai</th>
                        <th class="no-sort" style="text-align: right;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($categories as $category)
                        <tr>
                            <td>
                                <span style="display: none;">{{ $category->name }}</span>
                                <input type="text" form="update-cat-{{ $category->id }}" name="name" class="form-control" style="padding: 5px 8px; font-size: 13px;" value="{{ $category->name }}" required>
                            </td>
                            <td>
                                <span style="display: none;">{{ $category->description }}</span>
                                <input type="text" form="update-cat-{{ $category->id }}" name="description" class="form-control" style="padding: 5px 8px; font-size: 13px;" value="{{ $category->description }}" placeholder="-">
                            </td>
                            <td style="font-size: 13px; color: #5E483B; white-space: nowrap;">
                                {{ $category->complaints_count }} laporan
                            </td>
                            <td style="text-align: right; white-space: nowrap;">
                                <form id="update-cat-{{ $category->id }}" method="POST" action="{{ route('admin.categories.update', $category) }}" style="display: inline-block; margin: 0;">
                                    @csrf
                                    @method('PUT')
                                    <button type="submit" class="btn btn-secondary btn-sm">Simpan</button>
                                </form>
                                <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" style="display: inline-block; margin: 0;" onsubmit="return confirm('Hapus kategori {{ addslashes($category->name) }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <p style="font-size: 14px; color: #8A6F5E; margin: 0;">Belum ada kategori fasilitas yang sesuai.</p>
    @endif
</div>
@endsection
