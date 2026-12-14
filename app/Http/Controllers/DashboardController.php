<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use App\Models\UserNotification;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $complaints = Complaint::with(['user', 'assignedUser'])
            ->visibleTo($user)
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get();

        $statusSummary = $complaints
            ->groupBy('status')
            ->map(fn ($items, $status) => (object) [
                'status' => $status,
                'total' => $items->count(),
            ])
            ->values();

        $notifications = UserNotification::where('user_id', $user->id)
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->take(5)
            ->get();

        $total = $complaints->count();
        $menunggu = $complaints->where('status', 'menunggu')->count();
        $diproses = $complaints->where('status', 'diproses')->count();
        $selesai = $complaints->where('status', 'selesai')->count();

        $monthlyLabels = [];
        $monthlyTotal = [];
        $monthlySelesai = [];

        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $monthKey = $month->format('Y-m');
            $monthComplaints = $complaints->filter(
                fn ($item) => $item->created_at && $item->created_at->format('Y-m') === $monthKey
            );

            $monthlyLabels[] = $month->translatedFormat('M Y');
            $monthlyTotal[] = $monthComplaints->count();
            $monthlySelesai[] = $monthComplaints->where('status', 'selesai')->count();
        }

        $chartStats = [
            'total' => $total,
            'menunggu' => $menunggu,
            'diproses' => $diproses,
            'selesai' => $selesai,
            'completionRate' => $total > 0 ? round(($selesai / $total) * 100, 1) : 0,
            'monthlyLabels' => $monthlyLabels,
            'monthlyTotal' => $monthlyTotal,
            'monthlySelesai' => $monthlySelesai,
        ];

        return view('dashboard', compact('complaints', 'statusSummary', 'notifications', 'chartStats'));
    }
}
