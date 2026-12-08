@extends('layouts.app')

@section('title', 'Edit Pengaduan')

@section('content')
<div style="max-width: 760px; margin: 0 auto;">
    <div style="margin-bottom: 16px;">
        <a href="{{ route('complaints.show', $complaint) }}" style="color: #64748b; text-decoration: none; font-size: 13px;">&larr; Kembali ke Detail</a>
        <h1 style="font-size: 22px; font-weight: 700; color: #0f172a; margin-top: 4px;">
            @if(auth()->user()->role === 'siswa')
                Edit Data Pengaduan
            @else
                Tindak Lanjut & Update Status
            @endif
        </h1>
    </div>

    <div class="card">
        @if(isset($errors) && $errors->any())
            <div class="alert alert-danger">
                <ul style="margin-left: 18px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('complaints.update', $complaint) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            @if(auth()->user()->role === 'siswa')
                <div class="form-group">
                    <label for="title" class="form-label">Judul Pengaduan <span class="required">*</span></label>
                    <input
                        type="text"
                        id="title"
                        name="title"
                        class="form-control"
                        value="{{ old('title', $complaint->title) }}"
                        required
                    >
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
                    <div class="form-group">
                        <label for="facility" class="form-label">Nama Fasilitas <span class="required">*</span></label>
                        <input
                            type="text"
                            id="facility"
                            name="facility"
                            class="form-control"
                            value="{{ old('facility', $complaint->facility) }}"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="category_id" class="form-label">Kategori Fasilitas</label>
                        <select name="category_id" id="category_id" class="form-select">
                            <option value="">Pilih Kategori</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" @selected(old('category_id', $complaint->category_id) == $category->id)>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label for="location_id" class="form-label">Lokasi / Ruangan <span class="required">*</span></label>
                    <select name="location_id" id="location_id" class="form-select" required>
                        <option value=""> Pilih Lokasi / Ruangan </option>
                        @foreach($locations as $loc)
                            <option value="{{ $loc->id }}" @selected(old('location_id', $complaint->location_id) == $loc->id)>
                                {{ $loc->name }}@if($loc->building) — {{ $loc->building }}@endif
                            </option>
                        @endforeach
                    </select>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
                    <div class="form-group">
                        <label for="recipient_role" class="form-label">Ditujukan Kepada <span class="required">*</span></label>
                        <select name="recipient_role" id="recipient_role" class="form-select" required>
                            <option value="guru" @selected(old('recipient_role', $complaint->recipient_role) === 'guru')>Guru</option>
                            <option value="teknisi" @selected(old('recipient_role', $complaint->recipient_role) === 'teknisi')>Teknisi</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="assigned_to" class="form-label">Pilih Petugas (Opsional)</label>
                        <select name="assigned_to" id="assigned_to" class="form-select">
                            <option value="">-- Boleh dikosongkan --</option>
                            @foreach($recipients as $recipient)
                                <option value="{{ $recipient->id }}" @selected(old('assigned_to', $complaint->assigned_to) == $recipient->id)>
                                    {{ $recipient->name }} ({{ ucfirst($recipient->role) }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label for="description" class="form-label">Deskripsi Kerusakan <span class="required">*</span></label>
                    <textarea
                        id="description"
                        name="description"
                        rows="4"
                        class="form-control"
                        required
                    >{{ old('description', $complaint->description) }}</textarea>
                </div>

                <div class="form-group">
                    <label for="photo" class="form-label">Ganti Foto Kerusakan (Opsional)</label>
                    <input
                        type="file"
                        id="photo"
                        name="photo"
                        class="form-control"
                        accept="image/jpeg,image/png,image/webp"
                    >
                    <div class="form-text">Biarkan kosong jika tidak ingin mengganti foto saat ini.</div>

                    @if($complaint->photo)
                        <div style="margin-top: 10px;">
                            <span style="font-size: 12px; color: #64748b; display: block; margin-bottom: 4px;">Foto saat ini:</span>
                            <img src="{{ asset('storage/' . $complaint->photo) }}" alt="Foto lama" style="max-height: 150px; border-radius: 6px; border: 1px solid #e2e8f0;">
                        </div>
                    @endif
                </div>
            @else
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
                    <div class="form-group">
                        <label for="status" class="form-label">Status Penanganan <span class="required">*</span></label>
                        <select name="status" id="status" class="form-select" required>
                            <option value="menunggu" @selected(old('status', $complaint->status) === 'menunggu')>Menunggu</option>
                            <option value="diproses" @selected(old('status', $complaint->status) === 'diproses')>Diproses</option>
                            <option value="selesai" @selected(old('status', $complaint->status) === 'selesai')>Selesai</option>
                            <option value="ditolak" @selected(old('status', $complaint->status) === 'ditolak')>Ditolak</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="assigned_to" class="form-label">Petugas Ditugaskan</label>
                        <select name="assigned_to" id="assigned_to" class="form-select">
                            <option value="">-- Belum ada petugas --</option>
                            @foreach($recipients as $recipient)
                                <option value="{{ $recipient->id }}" @selected(old('assigned_to', $complaint->assigned_to) == $recipient->id)>
                                    {{ $recipient->name }} ({{ ucfirst($recipient->role) }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label for="response" class="form-label">Tanggapan / Catatan Petugas</label>
                    <textarea
                        name="response"
                        id="response"
                        rows="4"
                        class="form-control"
                        placeholder="Tuliskan keterangan perbaikan atau tanggapan..."
                    >{{ old('response', $complaint->response) }}</textarea>
                </div>
            @endif

            <div style="display: flex; gap: 10px; margin-top: 20px; padding-top: 16px; border-top: 1px solid #f1f5f9;">
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="{{ route('complaints.show', $complaint) }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
