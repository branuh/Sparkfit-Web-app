@extends('layouts.app')

@section('title', $selected ? 'Log ' . $selected->name : 'Log an Activity')
@section('subtitle', 'Record what you did and earn XP')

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

        @if ($selected)
          <div class="d-flex align-items-center justify-content-between mb-4">
            <div class="d-flex align-items-center gap-3">
              <div class="item-icon-wrapper"
                   style="background: {{ $selected->color }}22; color: {{ $selected->color }};">
                <i class="bi {{ $selected->icon }}"></i>
              </div>
              <div class="fw-bold">{{ $selected->name }} pillar</div>
            </div>
            <a href="{{ route('logs.create') }}" class="fs-xs text-muted-green">Change pillar</a>
          </div>
        @endif

        <form action="{{ route('logs.store') }}" method="POST">
          @csrf

          @if ($selected)
            <input type="hidden" name="pillar" value="{{ $selected->slug }}">
          @endif

          <div class="mb-3">
            <label for="activity_type_id" class="form-label-custom">Activity</label>
            <select id="activity_type_id" name="activity_type_id" class="form-select-custom" required>
              <option value="">Choose an activity...</option>
              @foreach ($pillars as $pillar)
                @if ($selected)
                  @foreach ($pillar->activityTypes as $type)
                    <option value="{{ $type->id }}" @selected(old('activity_type_id') == $type->id)>
                      {{ $type->name }} ({{ $type->unit }})
                    </option>
                  @endforeach
                @else
                  <optgroup label="{{ $pillar->name }}">
                    @foreach ($pillar->activityTypes as $type)
                      <option value="{{ $type->id }}" @selected(old('activity_type_id') == $type->id)>
                        {{ $type->name }} ({{ $type->unit }})
                      </option>
                    @endforeach
                  </optgroup>
                @endif
              @endforeach
            </select>
            @error('activity_type_id')
              <span class="form-feedback-custom invalid-custom">{{ $message }}</span>
            @enderror
          </div>

          <div class="row">
            <div class="col-6 mb-3">
              <label for="value" class="form-label-custom">Amount</label>
              <input type="number" step="0.01" min="0" id="value" name="value"
                     class="form-control-custom" placeholder="e.g. 30"
                     value="{{ old('value') }}" required>
              @error('value')
                <span class="form-feedback-custom invalid-custom">{{ $message }}</span>
              @enderror
            </div>

            <div class="col-6 mb-3">
              <label for="logged_on" class="form-label-custom">Date</label>
              <input type="date" id="logged_on" name="logged_on" class="form-control-custom"
                     max="{{ now()->toDateString() }}"
                     value="{{ old('logged_on', now()->toDateString()) }}" required>
              @error('logged_on')
                <span class="form-feedback-custom invalid-custom">{{ $message }}</span>
              @enderror
            </div>
          </div>

          <div class="mb-4">
            <label for="notes" class="form-label-custom">Notes (optional)</label>
            <textarea id="notes" name="notes" rows="3" class="form-control-custom"
                      placeholder="How did it go?">{{ old('notes') }}</textarea>
            @error('notes')
              <span class="form-feedback-custom invalid-custom">{{ $message }}</span>
            @enderror
          </div>

          <button type="submit" class="btn-custom btn-custom-primary">
            <i class="bi bi-plus-lg"></i> Save Entry
          </button>
        </form>

      </div>
    </div>
  </div>
@endsection