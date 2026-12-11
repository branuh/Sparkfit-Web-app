@extends('layouts.app')

@section('title', 'Set a Goal')
@section('subtitle', 'Choose a pillar and how much XP you want to earn')

@section('content')
  <div class="row">
    <div class="col-12 col-lg-8 col-xl-6">
      <div class="card">

        @if (session('status'))
          <div class="alert-custom alert-custom-success">
            <i class="bi bi-check-circle-fill alert-custom-icon"></i>
            <div class="alert-custom-content">{{ session('status') }}</div>
          </div>
        @endif

        <form action="{{ route('goals.store') }}" method="POST">
          @csrf

          <div class="mb-3">
            <label for="pillar_id" class="form-label-custom">Pillar</label>
            <select id="pillar_id" name="pillar_id" class="form-select-custom" required>
              <option value="">Choose a pillar...</option>
              @foreach ($pillars as $pillar)
                <option value="{{ $pillar->id }}" @selected(old('pillar_id') == $pillar->id)>
                  {{ $pillar->name }}
                </option>
              @endforeach
            </select>
            @error('pillar_id')
              <span class="form-feedback-custom invalid-custom">{{ $message }}</span>
            @enderror
          </div>

          <div class="row">
            <div class="col-6 mb-3">
              <label for="period" class="form-label-custom">Period</label>
              <select id="period" name="period" class="form-select-custom" required>
                <option value="week" @selected(old('period', 'week') == 'week')>This week</option>
                <option value="month" @selected(old('period') == 'month')>This month</option>
                <option value="year" @selected(old('period') == 'year')>This year</option>
              </select>
              @error('period')
                <span class="form-feedback-custom invalid-custom">{{ $message }}</span>
              @enderror
            </div>

            <div class="col-6 mb-3">
              <label for="target_xp" class="form-label-custom">Target XP</label>
              <input type="number" min="1" id="target_xp" name="target_xp"
                     class="form-control-custom" placeholder="e.g. 300"
                     value="{{ old('target_xp') }}" required>
              @error('target_xp')
                <span class="form-feedback-custom invalid-custom">{{ $message }}</span>
              @enderror
            </div>
          </div>

          <div class="mb-4">
            <label for="title" class="form-label-custom">Title (optional)</label>
            <input type="text" id="title" name="title" class="form-control-custom"
                   placeholder="e.g. Get fitter this month" value="{{ old('title') }}">
            @error('title')
              <span class="form-feedback-custom invalid-custom">{{ $message }}</span>
            @enderror
          </div>

          <button type="submit" class="btn-custom btn-custom-primary">
            <i class="bi bi-bullseye"></i> Save Goal
          </button>
        </form>

      </div>
    </div>
  </div>
@endsection