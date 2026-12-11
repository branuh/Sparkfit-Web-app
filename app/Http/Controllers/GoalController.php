<?php

namespace App\Http\Controllers;

use App\Models\Goal;
use App\Models\Pillar;
use Illuminate\Http\Request;

class GoalController extends Controller
{
    // Show the form
    public function create()
    {
        return view('goals.create', [
            'pillars' => Pillar::all(),
        ]);
    }

    // Save the goal
    public function store(Request $request)
    {
        $data = $request->validate([
            'pillar_id' => ['required', 'exists:pillars,id'],
            'period' => ['required', 'in:week,month,year'],
            'target_xp' => ['required', 'integer', 'min:1', 'max:1000000'],
            'title' => ['nullable', 'string', 'max:255'],
        ]);

        // Work out the dates from the period (Monday to Sunday for a week)
        [$start, $end] = match ($data['period']) {
            'week' => [now()->startOfWeek(), now()->endOfWeek()],
            'month' => [now()->startOfMonth(), now()->endOfMonth()],
            'year' => [now()->startOfYear(), now()->endOfYear()],
        };

        $pillar = Pillar::findOrFail($data['pillar_id']);

        Goal::create([
            'user_id' => $request->user()->id,
            'pillar_id' => $pillar->id,
            'title' => $data['title'] ?: "{$pillar->name} {$data['period']} goal",
            'period' => $data['period'],
            'target_xp' => $data['target_xp'],
            'starts_on' => $start->toDateString(),
            'ends_on' => $end->toDateString(),
        ]);

        return redirect()
            ->route('goals.create')
            ->with('status', "Goal saved: {$data['target_xp']} XP for {$pillar->name} this {$data['period']}.");
    }
}