<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use App\Models\ComplaintComment;
use App\Models\ComplaintFeedback;
use App\Models\ComplaintLog;
use App\Models\FacilityCategory;
use App\Models\Location;
use App\Models\Urgency;
use App\Models\User;
use App\Models\UserNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class ComplaintController extends Controller
{
    public function index(Request $request)
    {
        $query = Complaint::with(['user', 'assignedUser'])
            ->visibleTo(Auth::user());

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $like = '%' . $request->search . '%';
            $query->where(function ($q) use ($like) {
                $q->where('title', 'like', $like)
                    ->orWhere('facility', 'like', $like)
                    ->orWhere('location', 'like', $like)
                    ->orWhereHas('user', fn ($uq) => $uq->where('name', 'like', $like));
            });
        }

        $complaints = $query
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get();

        return view('complaints.index', compact('complaints'));
    }

    public function create()
    {
        $recipients = User::whereIn('role', ['guru', 'teknisi'])
            ->orderBy('role')
            ->orderBy('name')
            ->get();
        $locations = Location::orderBy('name')->get();
        $categories = FacilityCategory::orderBy('name')->get();

        return view('complaints.create', compact('recipients', 'locations', 'categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'facility' => ['required', 'string', 'max:100'],
            'category_id' => ['nullable', 'exists:facility_categories,id'],
            'location_id' => ['nullable', 'exists:locations,id'],
            'location' => ['nullable', 'string', 'max:150'],
            'recipient_role' => ['required', 'in:guru,teknisi'],
            'assigned_to' => ['nullable', 'exists:users,id'],
            'urgency' => ['nullable', 'in:rendah,sedang,tinggi'],
            'description' => ['required', 'string'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $locationText = trim((string) ($data['location'] ?? ''));
        if (!empty($data['location_id'])) {
            $loc = Location::find($data['location_id']);
            if ($loc && $locationText === '') {
                $locationText = $loc->name;
            }
        }

        if ($locationText === '') {
            return back()
                ->withErrors(['location_id' => 'Lokasi atau ruangan wajib dipilih atau diisi.'])
                ->withInput();
        }

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('complaints', 'public');
        }

        $urgencySlug = $data['urgency'] ?? 'sedang';
        $urgencyId = Urgency::where('slug', $urgencySlug)->value('id');

        DB::beginTransaction();

        try {
            $complaint = Complaint::create([
                'user_id' => Auth::id(),
                'assigned_to' => $data['assigned_to'] ?? null,
                'title' => $data['title'],
                'facility' => $data['facility'],
                'category_id' => $data['category_id'] ?? null,
                'location' => $locationText,
                'location_id' => $data['location_id'] ?? null,
                'recipient_role' => $data['recipient_role'],
                'urgency' => $urgencySlug,
                'urgency_id' => $urgencyId,
                'description' => $data['description'],
                'photo' => $photoPath,
                'status' => 'menunggu',
            ]);

            $complaintId = $complaint->id;

            if (!empty($data['assigned_to'])) {
                UserNotification::create([
                    'user_id' => $data['assigned_to'],
                    'complaint_id' => $complaintId,
                    'title' => 'Pengaduan Baru Ditugaskan',
                    'message' => Auth::user()->name . ' mengirim pengaduan: ' . $data['title'],
                ]);
            } else {
                User::whereIn('role', ['admin', $data['recipient_role']])->each(function (User $recipientUser) use ($complaintId, $data) {
                    UserNotification::create([
                        'user_id' => $recipientUser->id,
                        'complaint_id' => $complaintId,
                        'title' => 'Pengaduan Baru Masuk',
                        'message' => Auth::user()->name . ' mengirim pengaduan: ' . $data['title'],
                    ]);
                });
            }

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();

            if ($photoPath) {
                Storage::disk('public')->delete($photoPath);
            }

            throw $e;
        }

        return redirect()
            ->route('complaints.index')
            ->with('success', 'Komplain berhasil dikirim.');
    }

    public function show(int|string $id)
    {
        $complaint = $this->findComplaintOrFail($id);
        $this->authorizeComplaint($complaint);

        UserNotification::where('user_id', Auth::id())
            ->where('complaint_id', $complaint->id)
            ->where('is_read', false)
            ->update([
                'is_read' => true,
                'read_at' => now(),
            ]);

        $category = $complaint->category_id ? FacilityCategory::find($complaint->category_id) : null;
        $locationRef = $complaint->location_id ? Location::find($complaint->location_id) : null;
        $logs = ComplaintLog::with('user')
            ->where('complaint_id', $complaint->id)
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get();
        $comments = ComplaintComment::with('user')
            ->where('complaint_id', $complaint->id)
            ->orderBy('created_at')
            ->orderBy('id')
            ->get();
        $feedback = ComplaintFeedback::with('user')
            ->where('complaint_id', $complaint->id)
            ->first();

        return view('complaints.show', compact('complaint', 'category', 'locationRef', 'logs', 'comments', 'feedback'));
    }

    public function edit(int|string $id)
    {
        $complaint = $this->findComplaintOrFail($id);
        $this->authorizeComplaint($complaint);

        $recipients = User::whereIn('role', ['guru', 'teknisi'])
            ->orderBy('role')
            ->orderBy('name')
            ->get();
        $locations = Location::orderBy('name')->get();
        $categories = FacilityCategory::orderBy('name')->get();

        return view('complaints.edit', compact('complaint', 'recipients', 'locations', 'categories'));
    }

    public function update(Request $request, int|string $id)
    {
        $complaint = $this->findComplaintOrFail($id);
        $user = Auth::user();

        if ($user->role === 'siswa') {
            $this->authorizeComplaint($complaint);

            $data = $request->validate([
                'title' => ['required', 'string', 'max:150'],
                'facility' => ['required', 'string', 'max:100'],
                'category_id' => ['nullable', 'exists:facility_categories,id'],
                'location_id' => ['nullable', 'exists:locations,id'],
                'location' => ['nullable', 'string', 'max:150'],
                'recipient_role' => ['required', 'in:guru,teknisi'],
                'assigned_to' => ['nullable', 'exists:users,id'],
                'urgency' => ['nullable', 'in:rendah,sedang,tinggi'],
                'description' => ['required', 'string'],
                'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            ]);

            $locationText = trim((string) ($data['location'] ?? ''));
            if (!empty($data['location_id'])) {
                $loc = Location::find($data['location_id']);
                if ($loc && $locationText === '') {
                    $locationText = $loc->name;
                }
            }

            if ($locationText === '') {
                return back()
                    ->withErrors(['location_id' => 'Lokasi atau ruangan wajib dipilih atau diisi.'])
                    ->withInput();
            }

            $photoPath = $complaint->photo;
            if ($request->hasFile('photo')) {
                if ($complaint->photo) {
                    Storage::disk('public')->delete($complaint->photo);
                }

                $photoPath = $request->file('photo')->store('complaints', 'public');
            }

            $urgencySlug = $data['urgency'] ?? ($complaint->urgency ?? 'sedang');
            $urgencyId = Urgency::where('slug', $urgencySlug)->value('id');

            DB::beginTransaction();

            try {
                $complaint->update([
                    'title' => $data['title'],
                    'facility' => $data['facility'],
                    'category_id' => $data['category_id'] ?? null,
                    'location' => $locationText,
                    'location_id' => $data['location_id'] ?? null,
                    'recipient_role' => $data['recipient_role'],
                    'assigned_to' => $data['assigned_to'] ?? null,
                    'urgency' => $urgencySlug,
                    'urgency_id' => $urgencyId,
                    'description' => $data['description'],
                    'photo' => $photoPath,
                ]);

                ComplaintLog::create([
                    'complaint_id' => $complaint->id,
                    'user_id' => $user->id,
                    'status_from' => $complaint->status,
                    'status_to' => $complaint->status,
                    'note' => 'Detail pengaduan diperbarui oleh pelapor.',
                ]);

                DB::commit();
            } catch (\Throwable $e) {
                DB::rollBack();

                throw $e;
            }
        } else {
            if (!in_array($user->role, ['admin', 'guru', 'teknisi'], true)) {
                abort(403);
            }

            $canHandleUnassigned = $complaint->assigned_to === null && $complaint->recipient_role === $user->role;
            if ($user->role !== 'admin' && $complaint->assigned_to !== $user->id && !$canHandleUnassigned) {
                abort(403);
            }

            $data = $request->validate([
                'status' => ['required', 'in:menunggu,diproses,selesai,ditolak'],
                'response' => ['nullable', 'string'],
                'assigned_to' => ['nullable', 'exists:users,id'],
            ]);

            $previousStatus = $complaint->status;

            DB::beginTransaction();

            try {
                $complaint->update([
                    'status' => $data['status'],
                    'response' => $data['response'] ?? null,
                    'assigned_to' => $data['assigned_to'] ?? null,
                ]);

                ComplaintLog::create([
                    'complaint_id' => $complaint->id,
                    'user_id' => $user->id,
                    'status_from' => $previousStatus,
                    'status_to' => $data['status'],
                    'note' => !empty($data['response']) ? $data['response'] : 'Status diperbarui oleh ' . $user->name . '.',
                ]);

                UserNotification::create([
                    'user_id' => $complaint->user_id,
                    'complaint_id' => $complaint->id,
                    'title' => 'Status Pengaduan: ' . ucfirst($data['status']),
                    'message' => 'Pengaduan "' . $complaint->title . '" kini berstatus ' . $data['status'] . '.',
                ]);

                DB::commit();
            } catch (\Throwable $e) {
                DB::rollBack();

                throw $e;
            }
        }

        return redirect()
            ->route('complaints.show', $complaint->id)
            ->with('success', 'Komplain berhasil diperbarui.');
    }

    public function storeComment(Request $request, int|string $id)
    {
        $complaint = $this->findComplaintOrFail($id);
        $this->authorizeComplaint($complaint);

        $data = $request->validate([
            'message' => ['required', 'string', 'max:1000'],
        ]);

        $user = Auth::user();

        ComplaintComment::create([
            'complaint_id' => $complaint->id,
            'user_id' => $user->id,
            'message' => $data['message'],
        ]);

        if ($user->id !== $complaint->user_id) {
            UserNotification::create([
                'user_id' => $complaint->user_id,
                'complaint_id' => $complaint->id,
                'title' => 'Komentar Baru dari ' . $user->name,
                'message' => $data['message'],
            ]);
        } elseif ($complaint->assigned_to) {
            UserNotification::create([
                'user_id' => $complaint->assigned_to,
                'complaint_id' => $complaint->id,
                'title' => 'Komentar Baru dari ' . $user->name,
                'message' => $data['message'],
            ]);
        }

        return redirect()
            ->route('complaints.show', $complaint->id)
            ->with('success', 'Komentar berhasil ditambahkan.');
    }

    public function storeFeedback(Request $request, int|string $id)
    {
        $complaint = $this->findComplaintOrFail($id);

        if (Auth::id() !== $complaint->user_id) {
            abort(403);
        }

        if ($complaint->status !== 'selesai') {
            return back()->with('error', 'Penilaian hanya dapat diberikan setelah pengaduan selesai.');
        }

        $data = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ]);

        ComplaintFeedback::updateOrCreate(
            ['complaint_id' => $complaint->id],
            [
                'user_id' => Auth::id(),
                'rating' => $data['rating'],
                'comment' => $data['comment'] ?? null,
            ]
        );

        return redirect()
            ->route('complaints.show', $complaint->id)
            ->with('success', 'Terima kasih atas penilaian dan ulasan Anda.');
    }

    public function destroy(int|string $id)
    {
        $complaint = $this->findComplaintOrFail($id);
        $this->authorizeComplaint($complaint);

        DB::beginTransaction();

        try {
            Complaint::where('id', $complaint->id)->delete();

            if ($complaint->photo) {
                Storage::disk('public')->delete($complaint->photo);
            }

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();

            throw $e;
        }

        return redirect()
            ->route('complaints.index')
            ->with('success', 'Komplain berhasil dihapus.');
    }

    private function findComplaintOrFail(int|string $id): Complaint
    {
        return Complaint::with(['user', 'assignedUser'])->findOrFail($id);
    }

    private function authorizeComplaint(Complaint $complaint): void
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            return;
        }

        if ($user->role === 'siswa' && $complaint->user_id === $user->id) {
            return;
        }

        if (in_array($user->role, ['guru', 'teknisi'], true) && ($complaint->assigned_to === $user->id || ($complaint->assigned_to === null && $complaint->recipient_role === $user->role))) {
            return;
        }

        abort(403);
    }
}
