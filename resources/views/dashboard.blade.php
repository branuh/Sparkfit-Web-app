@extends('layouts.app')

@section('title', 'Dashboard')
@section('subtitle', 'Your four pillars at a glance')

@push('styles')
<style>
  /* Bright gym picture behind this page */
  body::before {
    content: '';
    position: fixed;
    inset: 0;
    z-index: -1;
    background:
      linear-gradient(rgba(255, 255, 255, 0.25), rgba(255, 255, 255, 0.25)),
      url('{{ asset('assets/images/gym-hero.svg') }}') center / cover no-repeat;
    filter: saturate(1.35) brightness(1.08);
  }

  /* Greeting banner */
  .dash-banner {
    background: linear-gradient(135deg, #6D28D9, #DB2777);
    color: #fff;
    border-radius: var(--radius-xxl);
    padding: 1.75rem 2rem;
    margin-bottom: 1.5rem;
    box-shadow: 0 16px 40px rgba(109, 40, 217, 0.3);
  }
  .dash-banner h2 { color: #fff; margin-bottom: 0.25rem; }
  .dash-banner p { margin: 0; opacity: 0.9; }

  /* Mini stats */
  .mini-stat { display: flex; align-items: center; gap: 0.9rem; }
  .mini-stat-icon {
    width: 48px; height: 48px;
    border-radius: 14px;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.35rem;
    flex-shrink: 0;
  }
  .mini-stat-value { font-size: 1.6rem; font-weight: 800; line-height: 1; }
  .mini-stat-label { font-size: 0.8rem; color: var(--text-muted-green); }

  /* Pillar cards with progress rings */
  .pillar-card {
    border-top: 4px solid var(--pc);
    text-align: center;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
  }
  .pillar-card:hover { transform: translateY(-4px); box-shadow: var(--shadow-lg); }

  .ring { position: relative; width: 124px; height: 124px; margin: 0.75rem auto 1rem; }
  .ring svg { width: 100%; height: 100%; }
  .ring-track { fill: none; stroke: rgba(11, 19, 15, 0.08); stroke-width: 9; }
  .ring-fill {
    fill: none;
    stroke: var(--pc);
    stroke-width: 9;
    stroke-linecap: round;
    animation: ringGrow 0.9s ease both;
  }
  @keyframes ringGrow { from { stroke-dasharray: 0 100; } }

  .ring-label {
    position: absolute; inset: 0;
    display: flex; flex-direction: column;
    align-items: center; justify-content: center;
    line-height: 1.1;
  }
  .ring-label strong { font-size: 1.65rem; font-weight: 800; }
  .ring-label span { font-size: 0.7rem; color: var(--text-muted-green); }
</style>
@endpush

@section('content')
  @php
    $hour = now()->hour;
    $greeting = $hour < 12 ? 'Good morning' : ($hour < 17 ? 'Good afternoon' : 'Good evening');
  @endphp

  {{-- Greeting --}}
  <div class="dash-banner">
    <h2>{{ $greeting }}, {{ auth()->user()->name }}!</h2>
    <p>{{ $weekXp > 0 ? 'Great work this week. Keep the momentum going.' : 'Log your first activity this week and watch your rings fill up.' }}</p>
  </div>

  {{-- Quick stats --}}
  <div class="row g-4 mb-2">
    <div class="col-12 col-md-4">
      <div class="card mb-0">
        <div class="mini-stat">
          <div class="mini-stat-icon" style="background: #6D28D91A; color: #6D28D9;"><i class="bi bi-lightning-charge-fill"></i></div>
          <div>
            <div class="mini-stat-value">{{ $weekXp }}</div>
            <div class="mini-stat-label">XP this week</div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-12 col-md-4">
      <div class="card mb-0">
        <div class="mini-stat">
          <div class="mini-stat-icon" style="background: #3B82F61A; color: #3B82F6;"><i class="bi bi-journal-check"></i></div>
          <div>
            <div class="mini-stat-value">{{ $weekEntries }}</div>
            <div class="mini-stat-label">{{ Str::plural('entry', $weekEntries) }} this week</div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-12 col-md-4">
      <div class="card mb-0">
        <div class="mini-stat">
          <div class="mini-stat-icon" style="background: #F973161A; color: #F97316;"><i class="bi bi-fire"></i></div>
          <div>
            <div class="mini-stat-value">{{ $streak }}</div>
            <div class="mini-stat-label">day {{ Str::plural('streak', $streak) }}</div>
          </div>
        </div>
      </div>
    </div>
  </div>

  {{-- Pillar cards --}}
  <div class="row g-4 mt-0 mb-2">
    @foreach ($pillars as $pillar)
      @php
        $row = $weekly->get($pillar->id);
        $xp = (int) ($row->xp ?? 0);
        $entries = (int) ($row->entries ?? 0);
        $goal = $goals->get($pillar->id);
        $percent = $goal ? min(100, (int) round($xp / $goal->target_xp * 100)) : 0;
      @endphp

      <div class="col-12 col-md-6 col-xl-3">
        <div class="card card-stat pillar-card" style="--pc: {{ $pillar->color }};">
          <div class="d-flex align-items-center justify-content-between">
            <div class="fw-bold">{{ $pillar->name }}</div>
            <div class="item-icon-wrapper"
                 style="background: {{ $pillar->color }}22; color: {{ $pillar->color }};">
              <i class="bi {{ $pillar->icon }}"></i>
            </div>
          </div>

          <div class="ring">
            <svg viewBox="0 0 100 100">
              <circle class="ring-track" cx="50" cy="50" r="42" pathLength="100"></circle>
              <circle class="ring-fill" cx="50" cy="50" r="42" pathLength="100"
                      stroke-dasharray="{{ $percent }} 100" transform="rotate(-90 50 50)"></circle>
            </svg>
            <div class="ring-label">
              @if ($goal)
                <strong>{{ $percent }}%</strong><span>of goal</span>
              @else
                <strong>{{ $xp }}</strong><span>XP</span>
              @endif
            </div>
          </div>

          <div class="fs-xs text-muted-green mb-3">
            @if ($goal)
              {{ $xp }} / {{ $goal->target_xp }} XP this week
            @else
              No weekly goal yet
            @endif
            &middot; {{ $entries }} {{ Str::plural('entry', $entries) }}
          </div>

          @if ($goal && $percent >= 100)
            <div class="mb-3"><span class="badge-table success">Goal reached</span></div>
          @endif

          <div class="d-flex gap-2 justify-content-center">
            <a href="{{ route('logs.create', ['pillar' => $pillar->slug]) }}"
               class="btn-custom btn-custom-primary btn-custom-sm">
              <i class="bi bi-plus-lg"></i> Log
            </a>
            @unless ($goal)
              <a href="{{ route('goals.create') }}" class="btn-custom btn-custom-light btn-custom-sm">
                <i class="bi bi-bullseye"></i> Set goal
              </a>
            @endunless
          </div>
        </div>
      </div>
    @endforeach
  </div>

  {{-- Recent activity --}}
  <div class="card">
    <div class="card-header">
      <h5 class="card-title">Recent activity</h5>
      <a href="{{ route('logs.index') }}" class="fs-xs fw-bold">View all</a>
    </div>

    @if ($recent->isEmpty())
      <p class="text-muted-green mb-0">Nothing logged yet. Use <strong>Quick Add</strong> or the Log buttons above to start.</p>
    @else
      <div class="transaction-list">
        @foreach ($recent as $log)
          @php $p = $log->activityType->pillar; @endphp
          <div class="transaction-item">
            <div class="transaction-icon" style="background: {{ $p->color }}22; color: {{ $p->color }};">
              <i class="bi {{ $log->activityType->icon }}"></i>
            </div>
            <div class="transaction-info">
              <div class="transaction-name">{{ $log->activityType->name }} &middot; {{ (float) $log->value }} {{ $log->activityType->unit }}</div>
              <div class="transaction-date">{{ $log->logged_on->format('D, d M') }} &middot; {{ $p->name }}</div>
            </div>
            <div class="transaction-amount" style="color: {{ $p->color }};">+{{ $log->xp_earned }} XP</div>
          </div>
        @endforeach
      </div>
    @endif
  </div>
@endsection