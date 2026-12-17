<?php

namespace App\Http\Controllers;

use App\Models\AccessLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class AccessLogController extends Controller
{
    public function index(Request $request)
    {
        abort_unless(auth()->user()?->isAdmin(), 403, 'Akses ditolak: Hanya Admin yang dapat melihat History Akses.');

        $query = AccessLog::with('user');

        if ($search = trim((string) $request->input('search'))) {
            $query->where(function ($q) use ($search) {
                $q->where('user_name', 'like', "%{$search}%")
                    ->orWhere('user_email', 'like', "%{$search}%")
                    ->orWhere('ip_address', 'like', "%{$search}%")
                    ->orWhere('device_browser', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($eventType = $request->input('event_type')) {
            $query->where('event_type', $eventType);
        }

        if ($userId = $request->input('user_id')) {
            $query->where('user_id', $userId);
        }

        if ($startDate = $request->input('start_date')) {
            $query->whereDate('accessed_at', '>=', $startDate);
        }

        if ($endDate = $request->input('end_date')) {
            $query->whereDate('accessed_at', '<=', $endDate);
        }

        $logs = $query->latest('accessed_at')->latest('id')->paginate(15)->withQueryString();
        $users = User::orderBy('name')->get();

        $today = now()->toDateString();
        $summary = [
            'today_logins' => AccessLog::whereDate('accessed_at', $today)->where('event_type', 'login')->count(),
            'today_logouts' => AccessLog::whereDate('accessed_at', $today)->where('event_type', 'logout')->count(),
            'failed_logins' => AccessLog::where('event_type', 'failed_login')->count(),
            'total_activities' => AccessLog::where('event_type', 'activity')->count(),
        ];

        return view('access-logs.index', compact('logs', 'users', 'summary'));
    }

    /**
     * Simpan koordinat GPS petugas setelah berhasil login agar History Akses tetap mencatat lokasi
     * tanpa memicu popup geolocation di halaman login publik.
     */
    public function recordLocation(Request $request)
    {
        $validated = $request->validate([
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
        ]);

        $user = $request->user();
        if (!$user || !Schema::hasColumn('access_logs', 'latitude')) {
            return response()->json(['saved' => false], 200);
        }

        $latestLoginLog = AccessLog::where('user_id', $user->id)
            ->where('event_type', 'login')
            ->where(function ($q) {
                $q->whereNull('location_name')
                    ->orWhere('location_name', 'not like', 'GPS Presisi%');
            })
            ->where('accessed_at', '>=', now()->subMinutes(15))
            ->latest('accessed_at')
            ->latest('id')
            ->first();

        if ($latestLoginLog) {
            $latestLoginLog->update([
                'latitude' => (float) $validated['latitude'],
                'longitude' => (float) $validated['longitude'],
                'location_name' => 'GPS Presisi',
            ]);
        }

        return response()->json(['saved' => (bool) $latestLoginLog]);
    }
}
