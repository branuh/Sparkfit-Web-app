@extends('layouts.app')

@section('title', 'My Records')
@section('subtitle', 'Your latest activity entries')

@section('content')
  <div class="table-card-custom">
    <div class="table-header-control">
      <div class="fw-bold">Latest {{ $logs->count() }} {{ Str::plural('entry', $logs->count()) }}</div>
      <a href="{{ route('logs.create') }}" class="btn-custom btn-custom-primary btn-custom-sm">
        <i class="bi bi-plus-lg"></i> Log activity
      </a>
    </div>

    @if ($logs->isEmpty())
      <div class="text-center p-5">
        <div class="mb-3 text-lime empty-state-icon"><i class="bi bi-journal-plus"></i></div>
        <h5 class="mb-2">No entries yet</h5>
        <p class="text-muted-green mb-0">Log your first activity and it will show up here.</p>
      </div>
    @else
      <div class="table-responsive">
        <table class="table-custom">
          <thead>
            <tr>
              <th>Date</th>
              <th>Activity</th>
              <th>Pillar</th>
              <th>Amount</th>
              <th>XP</th>
              <th>Notes</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($logs as $log)
              @php $pillar = $log->activityType->pillar; @endphp
              <tr>
                <td>{{ $log->logged_on->format('D, d M Y') }}</td>
                <td>
                  <div class="table-user-cell">
                    <i class="bi {{ $log->activityType->icon }}" style="color: {{ $pillar->color }};"></i>
                    <span class="table-product-name">{{ $log->activityType->name }}</span>
                  </div>
                </td>
                <td>
                  <span class="badge-table"
                        style="background: {{ $pillar->color }}1A; color: {{ $pillar->color }};">
                    {{ $pillar->name }}
                  </span>
                </td>
                <td>{{ (float) $log->value }} {{ $log->activityType->unit }}</td>
                <td class="table-amount">+{{ $log->xp_earned }}</td>
                <td class="text-muted-green">{{ \Illuminate\Support\Str::limit($log->notes, 40) }}</td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    @endif
  </div>
@endsection