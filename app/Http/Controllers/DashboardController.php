<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Goal;
use App\Models\Pillar;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $weekStart = now()->startOfWeek()->toDateString();
        $weekEnd = now()->endOfWeek()->toDateString();

        // This week's XP and number of entries, grouped by pillar
        $weekly = ActivityLog::query()
            ->join('activity_types', 'activity_types.id', '=', 'activity_logs.activity_type_id')
            ->where('activity_logs.user_id', $user->id)
            ->whereDate('activity_logs.logged_on', '>=', $weekStart)
            ->whereDate('activity_logs.logged_on', '<=', $weekEnd)
            ->selectRaw('activity_types.pillar_id, SUM(activity_logs.xp_earned) as xp, COUNT(*) as entries')
            ->groupBy('activity_types.pillar_id')
            ->get()
            ->keyBy('pillar_id');

        // The user's current weekly goal for each pillar (newest wins)
        $goals = Goal::where('user_id', $user->id)
            ->where('period', 'week')
            ->whereDate('starts_on', '<=', today()->toDateString())
            ->whereDate('ends_on', '>=', today()->toDateString())
            ->orderByDesc('id')
            ->get()
            ->unique('pillar_id')
            ->keyBy('pillar_id');

        // Day streak: consecutive days with at least one entry
        $dates = ActivityLog::where('user_id', $user->id)
            ->pluck('logged_on')
            ->map(fn ($d) => Carbon::parse($d)->toDateString())
            ->unique()
            ->values();

        $streak = 0;
        $day = today();
        if (! $dates->contains($day->toDateString())) {
            $day = $day->copy()->subDay(); // today not logged yet: the streak is still alive
        }
        while ($dates->contains($day->toDateString())) {
            $streak++;
            $day = $day->copy()->subDay();
        }

        // Latest 5 entries
        $recent = ActivityLog::with('activityType.pillar')
            ->where('user_id', $user->id)
            ->orderByDesc('logged_on')
            ->orderByDesc('id')
            ->limit(5)
            ->get();

        return view('dashboard', [
            'pillars' => Pillar::all(),
            'weekly' => $weekly,
            'goals' => $goals,
            'weekXp' => (int) $weekly->sum('xp'),
            'weekEntries' => (int) $weekly->sum('entries'),
            'streak' => $streak,
            'recent' => $recent,
        ]);
    }
}