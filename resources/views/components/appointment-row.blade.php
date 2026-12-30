@props(['appointment', 'showDate' => true])
<div class="li">
  @if ($showDate)<span class="mono small muted d">{{ $appointment->starts_at->format('D, j M') }}</span>@else<span class="t">{{ $appointment->starts_at->format('g:i A') }}</span>@endif
  <div class="grow"><b>{{ $appointment->patient->name }}</b> <span class="mono small muted">{{ $appointment->patient->code }}</span>
    <div class="small muted">{{ collect([$showDate ? $appointment->starts_at->format('g:i A') : null, $appointment->treatment, $appointment->reason])->filter()->implode(' · ') }}</div>
    @if ($appointment->patient->visits_exists)<span class="tag acc">Repeat</span>@endif</div>
  <span class="tag {{ $appointment->statusTag() }}">{{ $appointment->statusLabel() }}</span>
  {{ $slot }}
  <a class="btn sm ghost" href="{{ route('appointments.edit', $appointment) }}">Manage</a></div>
