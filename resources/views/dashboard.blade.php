@extends('layouts.app')

@section('title', 'Dashboard')
@section('subtitle', 'Your four pillars at a glance')

@push('styles')
<style>
  /* Dimmed gym picture behind the page */
  body::before {
    content: '';
    position: fixed;
    inset: 0;
    z-index: -1;
    background:
      linear-gradient(rgba(248, 245, 255, 0.6), rgba(248, 245, 255, 0.6)),
      url('{{ asset('assets/images/gym-hero.svg') }}') center / cover no-repeat;
  }
</style>
@endpush

@section('content')
  <div class="row g-4 mb-2">
    @foreach ($pillars as $pillar)
      @php
        $row = $weekly->get($pillar->id);
        $xp = (int) ($row->xp ?? 0);
        $entries = (int) ($row->entries ?? 0);
        $percent = min(100, (int) round($xp / $weeklyTarget * 100));
      @endphp

      <div class="col-12 col-md-6 col-xl-3">
        <div class="card card-stat">
          <div class="d-flex align-items-center justify-content-between mb-3">
            <div class="stat-label mb-0">{{ $pillar->name }}</div>
            <div class="item-icon-wrapper"
                 style="background: {{ $pillar->color }}22; color: {{ $pillar->color }};">
              <i class="bi {{ $pillar->icon }}"></i>
            </div>
          </div>

          <div class="stat-value">{{ $percent }}%</div>

          <div class="progress mb-2">
            <div class="progress-bar" style="width: {{ $percent }}%; background-color: {{ $pillar->color }};"></div>
          </div>

          <div class="fs-xs text-muted-green">
            {{ $xp }} / {{ $weeklyTarget }} XP this week &middot;
            {{ $entries }} {{ Str::plural('entry', $entries) }}
          </div>
        </div>
      </div>
    @endforeach
  </div>
@endsection