@extends('layouts.app')

@section('title', 'Kelola Lokasi')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 12px;">
    <div>
        <h1 style="font-size: 22px; font-weight: 700; color: #2D1E17; margin-bottom: 4px;">Kelola Master Lokasi</h1>
        <p style="font-size: 14px; color: #8A6F5E; margin: 0;">
            Tambah, ubah, atau hapus daftar lokasi/ruangan sekolah untuk pilihan pelaporan fasilitas.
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
        <h2 class="card-title" style="font-size: 16px;">Tambah Lokasi Baru</h2>
    </div>

    <form method="POST" action="{{ route('admin.locations.store') }}" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(170px, 1fr)); gap: 12px; align-items: end;">
        @csrf
        <div>
            <label for="loc_name" class="form-label" style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 4px;">Nama Lokasi</label>
            <input type="text" id="loc_name" name="name" class="form-control" value="{{ old('name') }}" placeholder="Contoh: Lab PPLG 3" required>
        </div>
        <div>
            <label for="loc_building" class="form-label" style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 4px;">Gedung</label>
            <input type="text" id="loc_building" name="building" class="form-control" value="{{ old('building') }}" placeholder="Contoh: Gedung B">
        </div>
        <div>
            <label for="loc_floor" class="form-label" style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 4px;">Lantai</label>
            <input type="text" id="loc_floor" name="floor" class="form-control" value="{{ old('floor') }}" placeholder="Contoh: Lantai 2">
        </div>
        <div>
            <label for="loc_code" class="form-label" style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 4px;">Kode</label>
            <input type="text" id="loc_code" name="code" class="form-control" value="{{ old('code') }}" placeholder="Contoh: LAB-PPLG-3">
        </div>
        <div>
            <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center;">+ Tambah Lokasi</button>
        </div>
    </form>
</div>

<div class="card">
    <div class="card-header" style="flex-wrap: wrap; gap: 12px;">
        <h2 class="card-title" style="font-size: 16px;">Daftar Lokasi ({{ $locations->count() }})</h2>

        <form method="GET" action="{{ route('admin.locations.index') }}" style="display: flex; gap: 8px; flex-wrap: wrap; align-items: center;">
            <input
                type="text"
                name="q"
                class="form-control"
                style="width: 220px; padding: 6px 10px; font-size: 13px;"
                placeholder="Cari nama, gedung, atau kode..."
                value="{{ $search }}"
            >
            <button type="submit" class="btn btn-secondary btn-sm">Cari</button>
            @if($search !== '')
                <a href="{{ route('admin.locations.index') }}" class="btn btn-secondary btn-sm">Reset</a>
            @endif
        </form>
    </div>

    @if($locations->count())
        <div class="table-responsive">
            <table class="table js-datatable">
                <thead>
                    <tr>
                        <th>Nama Lokasi</th>
                        <th>Gedung</th>
                        <th>Lantai</th>
                        <th>Kode</th>
                        <th class="no-sort" style="text-align: right;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($locations as $location)
                        <tr>
                            <td>
                                <span style="display: none;">{{ $location->name }}</span>
                                <input type="text" form="update-loc-{{ $location->id }}" name="name" class="form-control" style="padding: 5px 8px; font-size: 13px;" value="{{ $location->name }}" required>
                            </td>
                            <td>
                                <span style="display: none;">{{ $location->building }}</span>
                                <input type="text" form="update-loc-{{ $location->id }}" name="building" class="form-control" style="padding: 5px 8px; font-size: 13px;" value="{{ $location->building }}">
                            </td>
                            <td>
                                <span style="display: none;">{{ $location->floor }}</span>
                                <input type="text" form="update-loc-{{ $location->id }}" name="floor" class="form-control" style="padding: 5px 8px; font-size: 13px;" value="{{ $location->floor }}">
                            </td>
                            <td>
                                <span style="display: none;">{{ $location->code }}</span>
                                <input type="text" form="update-loc-{{ $location->id }}" name="code" class="form-control" style="padding: 5px 8px; font-size: 13px;" value="{{ $location->code }}">
                            </td>
                            <td style="text-align: right; white-space: nowrap;">
                                <form id="update-loc-{{ $location->id }}" method="POST" action="{{ route('admin.locations.update', $location) }}" style="display: inline-block; margin: 0;">
                                    @csrf
                                    @method('PUT')
                                    <button type="submit" class="btn btn-secondary btn-sm">Simpan</button>
                                </form>
                                <form method="POST" action="{{ route('admin.locations.destroy', $location) }}" style="display: inline-block; margin: 0;" onsubmit="return confirm('Hapus lokasi {{ $location->name }}?')">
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
        <p style="font-size: 14px; color: #8A6F5E; margin: 0;">Belum ada data lokasi yang sesuai.</p>
    @endif
</div>
@endsection
