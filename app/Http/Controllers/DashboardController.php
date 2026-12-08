<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use App\Models\UserNotification;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $sql = "
            SELECT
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
        ";

        $whereSql = '';
        $bindings = [];

        if (in_array($user->role, ['guru', 'teknisi'], true)) {
            $whereSql = " WHERE (c.assigned_to = ? OR (c.assigned_to IS NULL AND c.recipient_role = ?))";
            $bindings[] = $user->id;
            $bindings[] = $user->role;
        } elseif ($user->role !== 'admin') {
            $whereSql = " WHERE c.user_id = ?";
            $bindings[] = $user->id;
        }

        $sql .= $whereSql . " ORDER BY c.created_at DESC, c.id DESC";

        $rows = DB::select($sql, $bindings);
        $complaints = Complaint::mapRawRows($rows);

        $statusSummaryQuery = Complaint::query()
            ->select('status', DB::raw('COUNT(*) AS total'));

        if (in_array($user->role, ['guru', 'teknisi'], true)) {
            $statusSummaryQuery->where(function ($q) use ($user) {
                $q->where('assigned_to', $user->id)
                    ->orWhere(function ($q2) use ($user) {
                        $q2->whereNull('assigned_to')
                            ->where('recipient_role', $user->role);
                    });
            });
        } elseif ($user->role !== 'admin') {
            $statusSummaryQuery->where('user_id', $user->id);
        }

        $statusSummary = $statusSummaryQuery->groupBy('status')->get();

        $notifications = UserNotification::where('user_id', $user->id)
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->take(5)
            ->get();

        return view('dashboard', compact('complaints', 'statusSummary', 'notifications'));
    }
}
