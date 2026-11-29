<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Pillar;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $weekStart = now()->startOfWeek()->toDateString();
        $weekEnd = now()->endOfWeek()->toDateString();

        // This week's XP and number of entries, grouped by pillar
        $weekly = ActivityLog::query()
            ->join('activity_types', 'activity_types.id', '=', 'activity_logs.activity_type_id')
            ->where('activity_logs.user_id', $request->user()->id)
            ->whereDate('activity_logs.logged_on', '>=', $weekStart)
            ->whereDate('activity_logs.logged_on', '<=', $weekEnd)
            ->selectRaw('activity_types.pillar_id, SUM(activity_logs.xp_earned) as xp, COUNT(*) as entries')
            ->groupBy('activity_types.pillar_id')
            ->get()
            ->keyBy('pillar_id');

        return view('dashboard', [
            'pillars' => Pillar::all(),
            'weekly' => $weekly,
            'weeklyTarget' => 200, // temporary, goals will replace this
        ]);
    }
}