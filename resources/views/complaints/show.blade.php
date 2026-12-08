@extends('layouts.app')

@section('title', 'Detail Pengaduan #' . $complaint->id)

@section('content')
<div style="max-width: 860px; margin: 0 auto;">
    <div style="margin-bottom: 16px;">
        <a href="{{ route('complaints.index') }}" style="color: #64748b; text-decoration: none; font-size: 13px;">&larr; Kembali ke Daftar Pengaduan</a>
        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-top: 6px; flex-wrap: wrap; gap: 10px;">
            <h1 style="font-size: 22px; font-weight: 700; color: #0f172a;">{{ $complaint->title }}</h1>
            <span class="badge badge-{{ $complaint->status }}" style="font-size: 13px; padding: 4px 10px;">
                {{ ucfirst($complaint->status) }}
            </span>
        </div>
        <div style="font-size: 13px; color: #64748b; margin-top: 2px;">
            Diajukan pada {{ $complaint->created_at->format('d M Y, H:i') }} WIB
        </div>
    </div>

    {{-- Progress Stepper / Alur Penanganan --}}
    <div class="card" style="padding: 20px 24px; margin-bottom: 20px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; border-bottom: 1px solid #f1f5f9; padding-bottom: 10px;">
            <h2 style="font-size: 15px; font-weight: 700; color: #0f172a; margin: 0;">
                Alur & Progres Penanganan
            </h2>
            <span class="badge badge-{{ $complaint->status }}">
                Status: {{ ucfirst($complaint->status) }}
            </span>
        </div>

        @if($complaint->status === 'ditolak')
            <div class="stepper-container" style="max-width: 480px; margin: 16px auto 8px;">
                <div class="stepper-track" style="background-color: #fecaca;"></div>

                <div class="step-item completed">
                    <div class="step-circle">&#10003;</div>
                    <div class="step-title">Laporan Dikirim</div>
                    <div class="step-desc">{{ $complaint->created_at->format('d/m/Y H:i') }}</div>
                </div>

                <div class="step-item rejected">
                    <div class="step-circle">&#10005;</div>
                    <div class="step-title" style="color: #dc2626;">Laporan Ditolak</div>
                    <div class="step-desc">{{ $complaint->response ? 'Lihat catatan alasan di bawah' : 'Tidak memenuhi kriteria' }}</div>
                </div>
            </div>
        @else
            @php
                $isAssigned = !is_null($complaint->assigned_to);
                $isProcessing = in_array($complaint->status, ['diproses', 'selesai'], true);
                $isDone = ($complaint->status === 'selesai');
            @endphp

            <div class="stepper-container">
                <div class="stepper-track"></div>

                {{-- Step 1: Laporan Dikirim --}}
                <div class="step-item completed">
                    <div class="step-circle">&#10003;</div>
                    <div class="step-title">1. Laporan Masuk</div>
                    <div class="step-desc">{{ $complaint->created_at->format('d/m/Y H:i') }}</div>
                </div>

                {{-- Step 2: Penugasan Petugas --}}
                <div class="step-item {{ $isAssigned ? 'completed' : ($complaint->status === 'menunggu' ? 'active' : '') }}">
                    <div class="step-circle">
                        @if($isAssigned)
                            &#10003;
                        @else
                            2
                        @endif
                    </div>
                    <div class="step-title">2. Disposisi Petugas</div>
                    <div class="step-desc">
                        @if($complaint->assignedUser)
                            {{ $complaint->assignedUser->name }} ({{ ucfirst($complaint->assignedUser->role) }})
                        @else
                            Ditujukan ke {{ ucfirst($complaint->recipient_role) }}
                        @endif
                    </div>
                </div>

                {{-- Step 3: Proses Penanganan --}}
                <div class="step-item {{ $isDone ? 'completed' : ($complaint->status === 'diproses' ? 'active' : '') }}">
                    <div class="step-circle">
                        @if($isDone)
                            &#10003;
                        @else
                            3
                        @endif
                    </div>
                    <div class="step-title">3. Sedang Ditangani</div>
                    <div class="step-desc">
                        @if($complaint->status === 'diproses')
                            Petugas sedang melakukan perbaikan
                        @elseif($isDone)
                            Telah selesai dikerjakan
                        @else
                            Menunggu giliran pengerjaan
                        @endif
                    </div>
                </div>

                {{-- Step 4: Selesai --}}
                <div class="step-item {{ $isDone ? 'completed' : '' }}">
                    <div class="step-circle">
                        @if($isDone)
                            &#10003;
                        @else
                            4
                        @endif
                    </div>
                    <div class="step-title">4. Selesai</div>
                    <div class="step-desc">
                        @if($isDone)
                            Fasilitas siap digunakan kembali
                        @else
                            Verifikasi tuntas
                        @endif
                    </div>
                </div>
            </div>
        @endif
    </div>

    <div class="card">
        <h2 style="font-size: 15px; font-weight: 700; color: #0f172a; margin-bottom: 12px; border-bottom: 1px solid #f1f5f9; padding-bottom: 8px;">
            Informasi Pengaduan
        </h2>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 14px; margin-bottom: 16px;">
            <div>
                <div style="font-size: 12px; color: #64748b;">Nama Pelapor</div>
                <div style="font-weight: 600; color: #0f172a;">{{ $complaint->user->name }}</div>
                <div style="font-size: 12px; color: #94a3b8;">{{ $complaint->user->email }}</div>
            </div>

            <div>
                <div style="font-size: 12px; color: #64748b;">Fasilitas</div>
                <div style="font-weight: 600; color: #0f172a;">{{ $complaint->facility }}</div>
            </div>

            <div>
                <div style="font-size: 12px; color: #64748b;">Lokasi / Ruangan</div>
                <div style="font-weight: 600; color: #0f172a;">{{ $complaint->location }}</div>
            </div>

            <div>
                <div style="font-size: 12px; color: #64748b;">Petugas Ditugaskan</div>
                <div style="font-weight: 600; color: #0f172a;">
                    @if($complaint->assignedUser)
                        {{ $complaint->assignedUser->name }} ({{ ucfirst($complaint->assignedUser->role) }})
                    @else
                        <span style="color: #94a3b8; font-weight: normal;">{{ ucfirst($complaint->recipient_role) }} (Belum ditentukan)</span>
                    @endif
                </div>
            </div>
        </div>

        <div style="margin-top: 14px;">
            <div style="font-size: 12px; color: #64748b; margin-bottom: 4px;">Deskripsi Kerusakan</div>
            <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px; padding: 12px 14px; font-size: 14px; line-height: 1.6; white-space: pre-line;">
                {{ $complaint->description }}
            </div>
        </div>
    </div>

    @if($complaint->photo)
        <div class="card">
            <h2 style="font-size: 15px; font-weight: 700; color: #0f172a; margin-bottom: 12px; border-bottom: 1px solid #f1f5f9; padding-bottom: 8px;">
                Foto Bukti Kerusakan
            </h2>
            <div style="text-align: center;">
                <img src="{{ asset('storage/' . $complaint->photo) }}" alt="Foto Kerusakan" style="max-width: 100%; max-height: 450px; border-radius: 6px; border: 1px solid #e2e8f0;">
            </div>
        </div>
    @endif

    @if($complaint->response)
        <div class="card" style="border-left: 4px solid #C2593F;">
            <h2 style="font-size: 15px; font-weight: 700; color: #2D1E17; margin-bottom: 8px;">
                Tanggapan / Catatan Petugas
            </h2>
            <div style="font-size: 14px; color: #3D2B22; line-height: 1.6;">
                {{ $complaint->response }}
            </div>
            <div style="font-size: 12px; color: #8A6F5E; margin-top: 8px;">
                Oleh: {{ $complaint->assignedUser?->name ?? 'Petugas Sekolah' }}
            </div>
        </div>
    @endif

    @if(isset($category) || isset($locationRef))
        <div class="card" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 12px;">
            <div>
                <div style="font-size: 12px; color: #8A6F5E;">Kategori Fasilitas</div>
                <div style="font-weight: 600; color: #2D1E17;">{{ $category?->name ?? '-' }}</div>
            </div>
            <div>
                <div style="font-size: 12px; color: #8A6F5E;">Detail Lokasi</div>
                <div style="font-weight: 600; color: #2D1E17;">
                    @if($locationRef)
                        {{ $locationRef->name }}
                        @if($locationRef->building || $locationRef->floor)
                            ({{ trim(($locationRef->building ?? '') . ' ' . ($locationRef->floor ?? '')) }})
                        @endif
                    @else
                        {{ $complaint->location }}
                    @endif
                </div>
            </div>
        </div>
    @endif

    @if(isset($logs) && $logs->count() > 0)
        <div class="card">
            <h2 style="font-size: 15px; font-weight: 700; color: #2D1E17; margin-bottom: 12px; border-bottom: 1px solid #F0E4D4; padding-bottom: 8px;">
                Riwayat Status Pengaduan
            </h2>
            <div style="display: flex; flex-direction: column; gap: 10px;">
                @foreach($logs as $log)
                    <div style="padding: 10px 12px; background: #FAF4EC; border: 1px solid #E5D4C0; border-radius: 8px; font-size: 13px;">
                        <div style="display: flex; justify-content: space-between; gap: 8px; flex-wrap: wrap;">
                            <strong style="color: #2D1E17;">
                                {{ $log->status_from ? ucfirst($log->status_from) . ' → ' : '' }}{{ ucfirst($log->status_to) }}
                            </strong>
                            <span style="color: #8A6F5E; font-size: 12px;">
                                {{ $log->created_at?->format('d M Y, H:i') }} • {{ $log->user?->name ?? 'Sistem' }}
                            </span>
                        </div>
                        @if($log->note)
                            <div style="color: #5E483B; margin-top: 4px;">{{ $log->note }}</div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <div class="card">
        <h2 style="font-size: 15px; font-weight: 700; color: #2D1E17; margin-bottom: 12px; border-bottom: 1px solid #F0E4D4; padding-bottom: 8px;">
            Diskusi &amp; Komentar
        </h2>

        @if(isset($comments) && $comments->count() > 0)
            <div style="display: flex; flex-direction: column; gap: 10px; margin-bottom: 16px;">
                @foreach($comments as $comment)
                    <div style="padding: 10px 14px; background: #FAF4EC; border: 1px solid #E5D4C0; border-radius: 8px;">
                        <div style="display: flex; justify-content: space-between; gap: 8px; font-size: 12px; margin-bottom: 4px;">
                            <strong style="color: #2D1E17;">{{ $comment->user?->name ?? 'Pengguna' }} ({{ ucfirst($comment->user?->role ?? '-') }})</strong>
                            <span style="color: #8A6F5E;">{{ $comment->created_at?->format('d M Y, H:i') }}</span>
                        </div>
                        <div style="font-size: 13.5px; color: #3D2B22; white-space: pre-line;">{{ $comment->message }}</div>
                    </div>
                @endforeach
            </div>
        @else
            <p style="font-size: 13px; color: #8A6F5E; margin-bottom: 14px;">Belum ada komentar pada pengaduan ini.</p>
        @endif

        <form method="POST" action="{{ route('complaints.comments.store', $complaint->id) }}">
            @csrf
            <div class="form-group" style="margin-bottom: 10px;">
                <textarea name="message" rows="2" class="form-control" placeholder="Tulis komentar atau pertanyaan terkait pengaduan ini..." required></textarea>
            </div>
            <button type="submit" class="btn btn-secondary btn-sm">Kirim Komentar</button>
        </form>
    </div>

    @if($complaint->status === 'selesai')
        <div class="card">
            <h2 style="font-size: 15px; font-weight: 700; color: #2D1E17; margin-bottom: 12px; border-bottom: 1px solid #F0E4D4; padding-bottom: 8px;">
                Penilaian &amp; Ulasan Penyelesaian
            </h2>

            @if(isset($feedback) && $feedback)
                <div style="padding: 12px 14px; background: #FAF4EC; border: 1px solid #E5D4C0; border-radius: 8px; margin-bottom: 12px;">
                    <div style="font-weight: 700; color: #C2593F; margin-bottom: 4px;">
                        Rating: {{ str_repeat('★', $feedback->rating) }}{{ str_repeat('☆', 5 - $feedback->rating) }} ({{ $feedback->rating }}/5)
                    </div>
                    @if($feedback->comment)
                        <div style="font-size: 13.5px; color: #3D2B22;">{{ $feedback->comment }}</div>
                    @endif
                    <div style="font-size: 12px; color: #8A6F5E; margin-top: 6px;">
                        Oleh: {{ $feedback->user?->name ?? 'Pelapor' }}
                    </div>
                </div>
            @endif

            @if(auth()->id() === $complaint->user_id)
                <form method="POST" action="{{ route('complaints.feedback.store', $complaint->id) }}">
                    @csrf
                    <div class="form-group">
                        <label for="rating" class="form-label">Beri Rating <span class="required">*</span></label>
                        <select name="rating" id="rating" class="form-select" required>
                            <option value="5" @selected(($feedback->rating ?? 5) == 5)>5 — Sangat Puas</option>
                            <option value="4" @selected(($feedback->rating ?? 0) == 4)>4 — Puas</option>
                            <option value="3" @selected(($feedback->rating ?? 0) == 3)>3 — Cukup</option>
                            <option value="2" @selected(($feedback->rating ?? 0) == 2)>2 — Kurang</option>
                            <option value="1" @selected(($feedback->rating ?? 0) == 1)>1 — Sangat Kurang</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="feedback_comment" class="form-label">Ulasan (Opsional)</label>
                        <textarea name="comment" id="feedback_comment" rows="2" class="form-control" placeholder="Bagaimana hasil perbaikan fasilitas ini?">{{ $feedback->comment ?? '' }}</textarea>
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm">{{ isset($feedback) && $feedback ? 'Perbarui Ulasan' : 'Kirim Ulasan' }}</button>
                </form>
            @elseif(!isset($feedback) || !$feedback)
                <p style="font-size: 13px; color: #8A6F5E; margin: 0;">Pelapor belum memberikan penilaian.</p>
            @endif
        </div>
    @endif

    <div style="display: flex; gap: 10px; flex-wrap: wrap;">
        <a href="{{ route('complaints.edit', $complaint) }}" class="btn btn-primary">
            @if(auth()->user()->role === 'siswa')
                Edit Pengaduan
            @else
                Update Status / Tanggapan
            @endif
        </a>

        @if(auth()->user()->role === 'siswa')
            <form action="{{ route('complaints.destroy', $complaint) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pengaduan ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Hapus Pengaduan</button>
            </form>
        @endif

        <button onclick="window.print()" class="btn btn-secondary" title="Cetak lembar bukti pengaduan ini">
            🖨️ Cetak Lembar Ini
        </button>

        <a href="{{ route('complaints.index') }}" class="btn btn-secondary">Kembali ke Daftar</a>
    </div>
</div>
@endsection
