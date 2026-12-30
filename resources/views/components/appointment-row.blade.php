@props(['appointment'])
<div class="li"><span class="t">{{ $appointment->starts_at->format('g:i A') }}</span>
  <div class="grow"><b>{{ $appointment->patient->name }}</b>
    <div class="small muted">{{ collect([$appointment->starts_at->format('j M Y'), $appointment->treatment, $appointment->reason])->filter()->implode(' · ') }}</div></div>
  <span class="tag {{ $appointment->statusTag() }}">{{ $appointment->statusLabel() }}</span>
  <a class="btn sm" href="{{ route('appointments.edit', $appointment) }}">Manage</a></div>
