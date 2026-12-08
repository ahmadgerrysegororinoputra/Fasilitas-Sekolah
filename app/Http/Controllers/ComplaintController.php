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
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ComplaintController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();

        $whereClauses = [];
        $bindings = [];

        if ($user->role === 'siswa') {
            $whereClauses[] = 'c.user_id = ?';
            $bindings[] = $user->id;
        } elseif (in_array($user->role, ['guru', 'teknisi'], true)) {
            $whereClauses[] = '(c.assigned_to = ? OR (c.assigned_to IS NULL AND c.recipient_role = ?))';
            $bindings[] = $user->id;
            $bindings[] = $user->role;
        }

        if ($request->filled('status')) {
            $whereClauses[] = 'c.status = ?';
            $bindings[] = $request->status;
        }

        if ($request->filled('search')) {
            $like = '%' . $request->search . '%';
            $whereClauses[] = '(c.title LIKE ? OR c.facility LIKE ? OR c.location LIKE ? OR u.name LIKE ?)';
            array_push($bindings, $like, $like, $like, $like);
        }

        $whereSql = $whereClauses ? ('WHERE ' . implode(' AND ', $whereClauses)) : '';

        $countRow = DB::selectOne(
            "SELECT COUNT(*) AS total FROM complaints c INNER JOIN users u ON u.id = c.user_id {$whereSql}",
            $bindings
        );
        $total = (int) ($countRow->total ?? 0);

        $perPage = 10;
        $currentPage = max(1, (int) LengthAwarePaginator::resolveCurrentPage());
        $offset = ($currentPage - 1) * $perPage;

        $rows = DB::select(
            "SELECT
                c.*,
                u.id AS reporter_id,
                u.name AS reporter_name,
                u.email AS reporter_email,
                u.role AS reporter_role,
                au.id AS assigned_user_id,
                au.name AS assigned_user_name,
                au.email AS assigned_user_email,
                au.role AS assigned_user_role
            FROM complaints c
            INNER JOIN users u ON u.id = c.user_id
            LEFT JOIN users au ON au.id = c.assigned_to
            {$whereSql}
            ORDER BY c.created_at DESC, c.id DESC
            LIMIT {$perPage} OFFSET {$offset}",
            $bindings
        );

        $complaints = new LengthAwarePaginator(
            Complaint::mapRawRows($rows),
            $total,
            $perPage,
            $currentPage,
            [
                'path' => $request->url(),
                'query' => $request->query(),
            ]
        );

        return view('complaints.index', compact('complaints'));
    }

    public function create()
    {
        $recipients = collect(DB::select(
            "SELECT * FROM users WHERE role IN ('guru', 'teknisi') ORDER BY role ASC, name ASC"
        ));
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

        $now = now()->format('Y-m-d H:i:s');

        DB::insert(
            "INSERT INTO complaints (user_id, assigned_to, title, facility, category_id, location, location_id, recipient_role, urgency, urgency_id, description, photo, status, created_at, updated_at)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)",
            [
                auth()->id(),
                $data['assigned_to'] ?? null,
                $data['title'],
                $data['facility'],
                $data['category_id'] ?? null,
                $locationText,
                $data['location_id'] ?? null,
                $data['recipient_role'],
                $urgencySlug,
                $urgencyId,
                $data['description'],
                $photoPath,
                'menunggu',
                $now,
                $now,
            ]
        );

        $complaintId = (int) DB::getPdo()->lastInsertId();

        ComplaintLog::create([
            'complaint_id' => $complaintId,
            'user_id' => auth()->id(),
            'status_from' => null,
            'status_to' => 'menunggu',
            'note' => 'Pengaduan baru dibuat oleh pelapor.',
        ]);

        if (!empty($data['assigned_to'])) {
            UserNotification::create([
                'user_id' => $data['assigned_to'],
                'complaint_id' => $complaintId,
                'title' => 'Pengaduan Baru Ditugaskan',
                'message' => auth()->user()->name . ' mengirim pengaduan: ' . $data['title'],
            ]);
        } else {
            User::whereIn('role', ['admin', $data['recipient_role']])->each(function (User $recipientUser) use ($complaintId, $data) {
                UserNotification::create([
                    'user_id' => $recipientUser->id,
                    'complaint_id' => $complaintId,
                    'title' => 'Pengaduan Baru Masuk',
                    'message' => auth()->user()->name . ' mengirim pengaduan: ' . $data['title'],
                ]);
            });
        }

        return redirect()
            ->route('complaints.index')
            ->with('success', 'Komplain berhasil dikirim.');
    }

    public function show(int|string $id)
    {
        $complaint = $this->findComplaintOrFail($id);
        $this->authorizeComplaint($complaint);

        UserNotification::where('user_id', auth()->id())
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

        $recipients = collect(DB::select(
            "SELECT * FROM users WHERE role IN ('guru', 'teknisi') ORDER BY role ASC, name ASC"
        ));
        $locations = Location::orderBy('name')->get();
        $categories = FacilityCategory::orderBy('name')->get();

        return view('complaints.edit', compact('complaint', 'recipients', 'locations', 'categories'));
    }

    public function update(Request $request, int|string $id)
    {
        $complaint = $this->findComplaintOrFail($id);
        $user = auth()->user();
        $now = now()->format('Y-m-d H:i:s');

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

            DB::update(
                "UPDATE complaints
                 SET title = ?, facility = ?, category_id = ?, location = ?, location_id = ?, recipient_role = ?, assigned_to = ?, urgency = ?, urgency_id = ?, description = ?, photo = ?, updated_at = ?
                 WHERE id = ?",
                [
                    $data['title'],
                    $data['facility'],
                    $data['category_id'] ?? null,
                    $locationText,
                    $data['location_id'] ?? null,
                    $data['recipient_role'],
                    $data['assigned_to'] ?? null,
                    $urgencySlug,
                    $urgencyId,
                    $data['description'],
                    $photoPath,
                    $now,
                    $complaint->id,
                ]
            );

            ComplaintLog::create([
                'complaint_id' => $complaint->id,
                'user_id' => $user->id,
                'status_from' => $complaint->status,
                'status_to' => $complaint->status,
                'note' => 'Detail pengaduan diperbarui oleh pelapor.',
            ]);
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

            DB::update(
                "UPDATE complaints
                 SET status = ?, response = ?, assigned_to = ?, updated_at = ?
                 WHERE id = ?",
                [
                    $data['status'],
                    $data['response'] ?? null,
                    $data['assigned_to'] ?? null,
                    $now,
                    $complaint->id,
                ]
            );

            ComplaintLog::create([
                'complaint_id' => $complaint->id,
                'user_id' => $user->id,
                'status_from' => $complaint->status,
                'status_to' => $data['status'],
                'note' => !empty($data['response']) ? $data['response'] : 'Status diperbarui oleh ' . $user->name . '.',
            ]);

            UserNotification::create([
                'user_id' => $complaint->user_id,
                'complaint_id' => $complaint->id,
                'title' => 'Status Pengaduan: ' . ucfirst($data['status']),
                'message' => 'Pengaduan "' . $complaint->title . '" kini berstatus ' . $data['status'] . '.',
            ]);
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

        $user = auth()->user();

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

        if (auth()->id() !== $complaint->user_id) {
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
                'user_id' => auth()->id(),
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
        $row = DB::selectOne(
            "SELECT
                c.*,
                u.id AS reporter_id,
                u.name AS reporter_name,
                u.email AS reporter_email,
                u.role AS reporter_role,
                au.id AS assigned_user_id,
                au.name AS assigned_user_name,
                au.email AS assigned_user_email,
                au.role AS assigned_user_role
            FROM complaints c
            INNER JOIN users u ON u.id = c.user_id
            LEFT JOIN users au ON au.id = c.assigned_to
            WHERE c.id = ?
            LIMIT 1",
            [$id]
        );

        if (!$row) {
            abort(404);
        }

        return Complaint::hydrateFromRawRow($row);
    }

    private function authorizeComplaint(Complaint $complaint): void
    {
        $user = auth()->user();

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
