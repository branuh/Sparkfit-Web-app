<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\ActivityType;
use App\Models\Pillar;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
        // List the signed-in user's latest entries
    public function index(Request $request)
    {
        $logs = ActivityLog::with('activityType.pillar')
            ->where('user_id', $request->user()->id)
            ->orderByDesc('logged_on')
            ->orderByDesc('id')
            ->limit(30)
            ->get();

        return view('logs.index', ['logs' => $logs]);
    }

    // Show the form
    public function create(Request $request)
    {
        $selected = Pillar::with('activityTypes')
            ->where('slug', $request->query('pillar'))
            ->first();

        return view('logs.create', [
            'pillars' => $selected ? collect([$selected]) : Pillar::with('activityTypes')->get(),
            'selected' => $selected,
        ]);
    }

    // Save what was submitted
    public function store(Request $request)
    {
        $data = $request->validate([
            'activity_type_id' => ['required', 'exists:activity_types,id'],
            'logged_on' => ['required', 'date', 'before_or_equal:today'],
            'value' => ['required', 'numeric', 'gt:0', 'max:100000'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $type = ActivityType::findOrFail($data['activity_type_id']);
        $xp = (int) round($data['value'] * $type->xp_per_unit);

        ActivityLog::create([
            'user_id' => $request->user()->id,
            'activity_type_id' => $type->id,
            'logged_on' => $data['logged_on'],
            'value' => $data['value'],
            'xp_earned' => $xp,
            'notes' => $data['notes'] ?? null,
        ]);

        return redirect()
            ->route('logs.create', array_filter(['pillar' => $request->input('pillar')]))
            ->with('status', "Logged {$type->name}! You earned {$xp} XP.");
    }
}