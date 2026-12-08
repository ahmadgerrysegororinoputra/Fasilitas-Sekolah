@extends('layouts.app')

@section('title', 'Buat Pengaduan')

@section('content')
<style>
    .complaint-form-wrap {
        max-width: 740px;
        margin: 0 auto 24px;
    }

    .complaint-back-link {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: #7C6558;
        text-decoration: none;
        font-size: 13px;
        font-weight: 500;
        transition: color 0.15s ease;
    }

    .complaint-back-link:hover {
        color: #231917;
    }

    .complaint-page-title {
        font-size: 28px;
        font-weight: 800;
        color: #1F1918;
        letter-spacing: -0.02em;
        margin-top: 8px;
        margin-bottom: 4px;
    }

    .complaint-page-subtitle {
        font-size: 14px;
        color: #7C6558;
        margin: 0 0 22px;
    }

    .form-section-card {
        background: rgba(255, 255, 255, 0.94);
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
        border: 1px solid rgba(222, 203, 180, 0.55);
        border-radius: 18px;
        padding: 24px 26px;
        margin-bottom: 18px;
        box-shadow: 0 10px 30px rgba(31, 25, 24, 0.05);
    }

    .section-header {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 20px;
    }

    .section-badge {
        width: 28px;
        height: 28px;
        border-radius: 9999px;
        background-color: #FDECE0;
        color: #D96326;
        font-size: 13px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .section-title {
        font-size: 16px;
        font-weight: 700;
        color: #1F1918;
        margin: 0;
    }

    .form-grid-2 {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
    }

    .input-with-icon {
        position: relative;
    }

    .input-icon-left {
        position: absolute;
        left: 13px;
        top: 50%;
        transform: translateY(-50%);
        color: #9A8475;
        pointer-events: none;
        display: inline-flex;
        align-items: center;
    }

    .input-with-icon .form-select,
    .input-with-icon .form-control {
        padding-left: 38px;
    }

    /* Tingkat Urgensi Selector */
    .urgency-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 12px;
    }

    .urgency-option {
        position: relative;
    }

    .urgency-option input[type="radio"] {
        position: absolute;
        opacity: 0;
        width: 0;
        height: 0;
    }

    .urgency-pill {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 11px 14px;
        border: 1.5px solid #E5D7C6;
        border-radius: 12px;
        background-color: #FFFFFF;
        color: #3D2B22;
        font-size: 13.5px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.18s ease;
        user-select: none;
    }

    .urgency-pill:hover {
        border-color: #D4B59A;
        background-color: #FCF9F6;
    }

    .urgency-option input[type="radio"]:checked + .urgency-pill {
        border-color: #EA7327;
        background-color: #FFF7F0;
        color: #C24E12;
        box-shadow: 0 2px 10px rgba(234, 115, 39, 0.12);
    }

    .urgency-option input[type="radio"]:focus-visible + .urgency-pill {
        outline: 2px solid #EA7327;
        outline-offset: 2px;
    }

    .urgency-dot {
        width: 8px;
        height: 8px;
        border-radius: 9999px;
        display: inline-block;
        flex-shrink: 0;
    }

    .dot-rendah { background-color: #16A34A; }
    .dot-sedang { background-color: #F59E0B; }
    .dot-tinggi { background-color: #E11D48; }

    /* Dropzone Upload */
    .photo-dropzone {
        border: 1.5px dashed #DECBB4;
        border-radius: 14px;
        background-color: #FAF7F4;
        padding: 28px 20px;
        text-align: center;
        cursor: pointer;
        transition: border-color 0.2s ease, background-color 0.2s ease;
    }

    .photo-dropzone:hover,
    .photo-dropzone.is-dragover {
        border-color: #EA7327;
        background-color: #FFF7F0;
    }

    .dropzone-icon-wrap {
        width: 44px;
        height: 44px;
        border-radius: 9999px;
        background-color: #FDECE0;
        color: #EA7327;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 12px;
    }

    .dropzone-title {
        font-size: 13.5px;
        color: #3D2B22;
        font-weight: 500;
        margin-bottom: 4px;
    }

    .dropzone-title strong {
        color: #D95D24;
        font-weight: 700;
    }

    .dropzone-hint {
        font-size: 12px;
        color: #8A6F5E;
    }

    .photo-preview-card {
        display: none;
        margin-top: 14px;
        padding: 12px;
        border: 1px solid #E5D7C6;
        border-radius: 12px;
        background-color: #FFFFFF;
        align-items: center;
        gap: 14px;
    }

    .photo-preview-card.is-visible {
        display: flex;
    }

    .photo-preview-thumb {
        width: 72px;
        height: 72px;
        object-fit: cover;
        border-radius: 8px;
        border: 1px solid #EFE2D2;
        flex-shrink: 0;
    }

    .photo-preview-meta {
        flex: 1;
        min-width: 0;
    }

    .photo-preview-name {
        font-size: 13px;
        font-weight: 600;
        color: #1F1918;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .photo-preview-size {
        font-size: 12px;
        color: #8A6F5E;
        margin-top: 2px;
    }

    .photo-remove-btn {
        background: #FEF2F2;
        color: #DC2626;
        border: 1px solid #FECACA;
        border-radius: 8px;
        padding: 6px 11px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        font-family: inherit;
    }

    .photo-remove-btn:hover {
        background: #FEE2E2;
    }

    /* Footer Actions */
    .form-actions-bar {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 12px;
        margin-top: 20px;
    }

    .btn-cancel-pill {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 10px 22px;
        border-radius: 12px;
        font-size: 14px;
        font-weight: 600;
        color: #3D2B22;
        background-color: rgba(255, 255, 255, 0.92);
        border: 1.5px solid #DECBB4;
        text-decoration: none;
        transition: all 0.18s ease;
    }

    .btn-cancel-pill:hover {
        background-color: #FFFFFF;
        border-color: #B89D84;
    }

    .btn-submit-gradient {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 11px 24px;
        border-radius: 12px;
        font-size: 14px;
        font-weight: 700;
        color: #FFFFFF;
        background: linear-gradient(135deg, #F97316 0%, #EF4444 100%);
        border: none;
        cursor: pointer;
        font-family: inherit;
        box-shadow: 0 8px 20px rgba(239, 68, 68, 0.25);
        transition: transform 0.16s ease, box-shadow 0.16s ease, filter 0.16s ease;
    }

    .btn-submit-gradient:hover {
        transform: translateY(-1px);
        box-shadow: 0 10px 24px rgba(239, 68, 68, 0.34);
        filter: brightness(1.03);
    }

    @media (max-width: 640px) {
        .form-grid-2,
        .urgency-grid {
            grid-template-columns: 1fr;
        }

        .form-section-card {
            padding: 20px 18px;
        }

        .form-actions-bar {
            flex-direction: column-reverse;
            align-items: stretch;
        }
    }
</style>

<div class="complaint-form-wrap">
    <div>
        <a href="{{ route('complaints.index') }}" class="complaint-back-link">&larr; Kembali ke Daftar</a>
        <h1 class="complaint-page-title">Form Pengaduan Fasilitas</h1>
        <p class="complaint-page-subtitle">Lengkapi detail kerusakan fasilitas sekolah agar segera ditindaklanjuti.</p>
    </div>

    @if(isset($errors) && $errors->any())
        <div class="alert alert-danger" style="margin-bottom: 18px;">
            <ul style="margin-left: 18px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('complaints.store') }}" enctype="multipart/form-data">
        @csrf

        {{-- Section 1: Informasi Fasilitas --}}
        <div class="form-section-card">
            <div class="section-header">
                <span class="section-badge">1</span>
                <h2 class="section-title">Informasi Fasilitas</h2>
            </div>

            <div class="form-group">
                <label for="title" class="form-label">Judul Pengaduan <span class="required">*</span></label>
                <input
                    type="text"
                    id="title"
                    name="title"
                    class="form-control"
                    placeholder="Contoh: Proyektor kelas tidak mau menyala"
                    value="{{ old('title') }}"
                    required
                >
            </div>

            <div class="form-grid-2">
                <div class="form-group">
                    <label for="facility" class="form-label">Nama Fasilitas <span class="required">*</span></label>
                    <input
                        type="text"
                        id="facility"
                        name="facility"
                        class="form-control"
                        placeholder="Contoh: Proyektor, Kursi, AC"
                        value="{{ old('facility') }}"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="category_id" class="form-label">Kategori Fasilitas</label>
                    <select name="category_id" id="category_id" class="form-select">
                        <option value="">Pilih Kategori</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="form-group" style="margin-bottom: 0;">
                <label for="location" class="form-label">Lokasi / Ruangan <span class="required">*</span></label>
                <div class="input-with-icon">
                    <span class="input-icon-left" aria-hidden="true">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                            <circle cx="12" cy="10" r="3"></circle>
                        </svg>
                    </span>
                    <input
                        type="text"
                        id="location"
                        name="location"
                        class="form-control"
                        placeholder="Contoh: Ruangan 322"
                        value="{{ old('location') }}"
                        required
                    >
                </div>
            </div>
        </div>

        {{-- Section 2: Detail Kerusakan --}}
        <div class="form-section-card">
            <div class="section-header">
                <span class="section-badge">2</span>
                <h2 class="section-title">Detail Kerusakan</h2>
            </div>

            <div class="form-group">
                <label for="recipient_role" class="form-label">Ditujukan Kepada <span class="required">*</span></label>
                <select name="recipient_role" id="recipient_role" class="form-select" required>
                    <option value="">Pilih Tujuan</option>
                    <option value="guru" @selected(old('recipient_role') === 'guru')>Guru</option>
                    <option value="teknisi" @selected(old('recipient_role') === 'teknisi')>Teknisi</option>
                </select>
            </div>

            @php
                $selectedUrgency = old('urgency', 'sedang');
            @endphp
            <div class="form-group">
                <span class="form-label">Tingkat Urgensi</span>
                <div class="urgency-grid">
                    <label class="urgency-option">
                        <input type="radio" name="urgency" value="rendah" @checked($selectedUrgency === 'rendah')>
                        <span class="urgency-pill">
                            <span class="urgency-dot dot-rendah"></span>
                            Rendah
                        </span>
                    </label>
                    <label class="urgency-option">
                        <input type="radio" name="urgency" value="sedang" @checked($selectedUrgency === 'sedang')>
                        <span class="urgency-pill">
                            <span class="urgency-dot dot-sedang"></span>
                            Sedang
                        </span>
                    </label>
                    <label class="urgency-option">
                        <input type="radio" name="urgency" value="tinggi" @checked($selectedUrgency === 'tinggi')>
                        <span class="urgency-pill">
                            <span class="urgency-dot dot-tinggi"></span>
                            Tinggi
                        </span>
                    </label>
                </div>
            </div>

            <div class="form-group">
                <label for="description" class="form-label">Deskripsi Kerusakan <span class="required">*</span></label>
                <textarea
                    id="description"
                    name="description"
                    rows="4"
                    class="form-control"
                    placeholder="Jelaskan kendala atau kerusakan yang terjadi..."
                    required
                >{{ old('description') }}</textarea>
            </div>

            <div class="form-group" style="margin-bottom: 0;">
                <label for="photo" class="form-label">Foto Kerusakan <span style="font-weight: 500; color: #8A6F5E;">(Opsional)</span></label>
                <input
                    type="file"
                    id="photo"
                    name="photo"
                    accept="image/jpeg,image/png,image/webp"
                    style="display: none;"
                    onchange="handlePhotoSelect(this)"
                >

                <div
                    id="photoDropzone"
                    class="photo-dropzone"
                    role="button"
                    tabindex="0"
                    aria-label="Unggah foto kerusakan"
                    onclick="document.getElementById('photo').click()"
                    onkeydown="if(event.key === 'Enter' || event.key === ' ') { event.preventDefault(); document.getElementById('photo').click(); }"
                >
                    <div class="dropzone-icon-wrap" aria-hidden="true">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M19.35 10.04A7.49 7.49 0 0 0 12 4C9.11 4 6.6 5.64 5.35 8.04A5.994 5.994 0 0 0 0 14c0 3.31 2.69 6 6 6h13c2.76 0 5-2.24 5-5 0-2.64-2.05-4.78-4.65-4.96zM14 13v4h-4v-4H7l5-5 5 5h-3z"/>
                        </svg>
                    </div>
                    <div class="dropzone-title">
                        <strong>Klik untuk unggah</strong> atau seret foto ke sini
                    </div>
                    <div class="dropzone-hint">Format JPG, PNG, atau WEBP. Maksimal 2 MB.</div>
                </div>

                <div id="previewWrap" class="photo-preview-card">
                    <img id="previewImg" src="#" alt="Pratinjau Foto" class="photo-preview-thumb">
                    <div class="photo-preview-meta">
                        <div id="previewName" class="photo-preview-name"></div>
                        <div id="previewSize" class="photo-preview-size"></div>
                    </div>
                    <button type="button" class="photo-remove-btn" onclick="clearPhoto()">Hapus</button>
                </div>
            </div>
        </div>

        <div class="form-actions-bar">
            <a href="{{ route('complaints.index') }}" class="btn-cancel-pill">Batal</a>
            <button type="submit" class="btn-submit-gradient">Kirim Pengaduan</button>
        </div>
    </form>
</div>

<script>
    function handlePhotoSelect(input) {
        const file = input.files && input.files[0];
        const preview = document.getElementById('previewImg');
        const wrap = document.getElementById('previewWrap');
        const nameEl = document.getElementById('previewName');
        const sizeEl = document.getElementById('previewSize');

        if (!file) {
            wrap.classList.remove('is-visible');
            return;
        }

        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            nameEl.textContent = file.name;
            sizeEl.textContent = (file.size / 1024).toFixed(1) + ' KB';
            wrap.classList.add('is-visible');
        };
        reader.readAsDataURL(file);
    }

    function clearPhoto() {
        const input = document.getElementById('photo');
        const wrap = document.getElementById('previewWrap');
        const preview = document.getElementById('previewImg');
        input.value = '';
        preview.src = '#';
        wrap.classList.remove('is-visible');
    }

    document.addEventListener('DOMContentLoaded', function() {
        const dropzone = document.getElementById('photoDropzone');
        const fileInput = document.getElementById('photo');

        ['dragenter', 'dragover'].forEach(evtName => {
            dropzone.addEventListener(evtName, function(e) {
                e.preventDefault();
                e.stopPropagation();
                dropzone.classList.add('is-dragover');
            });
        });

        ['dragleave', 'drop'].forEach(evtName => {
            dropzone.addEventListener(evtName, function(e) {
                e.preventDefault();
                e.stopPropagation();
                dropzone.classList.remove('is-dragover');
            });
        });

        dropzone.addEventListener('drop', function(e) {
            const files = e.dataTransfer && e.dataTransfer.files;
            if (files && files.length > 0) {
                const dt = new DataTransfer();
                dt.items.add(files[0]);
                fileInput.files = dt.files;
                handlePhotoSelect(fileInput);
            }
        });
    });
</script>
@endsection
