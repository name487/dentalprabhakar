@php($maxLoad = max(4, $loadByDay->max() ?? 0))
<x-layout title="Calendar" active="calendar">
<div class="row between"><div><div class="label">Dentist calendar</div><h1>{{ $heading }}</h1></div><a class="btn primary" href="{{ route('appointments.create', $view === 'day' ? ['date' => $date->toDateString()] : []) }}">Book appointment</a></div>
<div class="cal-head"><div class="row">
  <div class="seg">@foreach (['day', 'week', 'month'] as $option)<a @class(['on' => $view === $option]) href="{{ route('calendar', ['view' => $option, 'date' => $date->toDateString(), 'filter' => $filter]) }}">{{ ucfirst($option) }}</a>@endforeach</div>
  <div class="seg"><a aria-label="Previous" href="{{ route('calendar', ['view' => $view, 'date' => $previous->toDateString(), 'filter' => $filter]) }}">‹</a><a href="{{ route('calendar', ['view' => $view, 'filter' => $filter]) }}">Today</a><a aria-label="Next" href="{{ route('calendar', ['view' => $view, 'date' => $next->toDateString(), 'filter' => $filter]) }}">›</a></div></div>
  <div class="seg">@foreach (['all' => 'All', 'follow' => 'Follow-ups', 'repeat' => 'Repeat patients'] as $option => $label)<a @class(['on' => $filter === $option]) href="{{ route('calendar', ['view' => $view, 'date' => $date->toDateString(), 'filter' => $option]) }}">{{ $label }}</a>@endforeach</div></div>
<div class="stats">
  <div><span class="label">Scheduled</span><b>{{ $statusCounts->get('Scheduled', 0) }}</b></div>
  <div><span class="label">Completed</span><b>{{ $statusCounts->get('Completed', 0) }}</b></div>
  <div><span class="label">Cancelled / no-show</span><b>{{ $statusCounts->get('Cancelled', 0) + $statusCounts->get('No_show', 0) }}</b></div>
  <div><span class="label">Busiest day</span><b>@forelse ($busiestDay as $day => $count){{ Illuminate\Support\Carbon::parse($day)->format('D, j M') }} · {{ $count }}@empty—@endforelse</b></div></div>
@if ($view === 'day')
  <section class="panel"><div class="list">
    @forelse ($appointmentsByDay->get($date->toDateString(), []) as $appointment)
      <x-appointment-row :$appointment :show-date="false">
        @unless ($appointment->patient->trashed())<a class="btn sm" href="{{ route('patients.show', $appointment->patient) }}">Records</a>@endunless
      </x-appointment-row>
    @empty
      <div class="empty">Nothing booked for this day.</div>
    @endforelse
  </div></section>
@elseif ($view === 'week')
  <div class="week">
    @foreach ($days as $day)
      @php($load = $loadByDay->get($day->toDateString(), 0))
      <div @class(['wday', 'today' => $day->isToday()])><div class="dh"><span class="label">{{ $day->format('D') }}</span><b>{{ $day->day }}</b></div>
        @forelse ($appointmentsByDay->get($day->toDateString(), []) as $appointment)
          <a class="appt s-{{ $appointment->status }}" href="{{ route('appointments.edit', $appointment) }}"><span class="tm">{{ $appointment->starts_at->format('g:i A') }}</span><b>{{ $appointment->patient->name }}</b><span class="tr">{{ $appointment->treatment }}@if ($appointment->isFollowUp()) · follow-up @endif</span><span class="tag appt-tag {{ $appointment->statusTag() }}">{{ $appointment->statusLabel() }}</span></a>
        @empty
          <span class="small muted">—</span>
        @endforelse
        <div class="small muted" style="margin-top:auto">{{ $load }} {{ Str::plural('patient', $load) }}</div>
        <div class="load" style="margin-top:0"><i style="width:{{ round($load / $maxLoad * 100) }}%"></i></div>
        @if ($day->gte(today()))<a class="btn sm ghost" href="{{ route('appointments.create', ['date' => $day->toDateString()]) }}">+ Add</a>@endif
      </div>
    @endforeach
  </div>
@else
  <div class="month-wrap"><div class="month">
    @foreach (array_slice($days, 0, 7) as $day)<div class="dn">{{ $day->format('D') }}</div>@endforeach
    @foreach ($days as $day)
      @php($dayAppointments = $appointmentsByDay->get($day->toDateString(), collect()))
      @php($load = $loadByDay->get($day->toDateString(), 0))
      <div @class(['mcell', 'out' => ! $day->isSameMonth($date), 'today' => $day->isToday()])>
        <a class="d" href="{{ route('calendar', ['view' => 'day', 'date' => $day->toDateString(), 'filter' => $filter]) }}">{{ $day->day }}</a>
        @foreach ($dayAppointments->take(3) as $appointment)
          <a class="mi mi-{{ $appointment->status }}" href="{{ route('appointments.edit', $appointment) }}">{{ $appointment->starts_at->format('g:i A') }} {{ $appointment->patient->name }}</a>
        @endforeach
        @if ($dayAppointments->count() > 3)<span class="small muted">+{{ $dayAppointments->count() - 3 }} more</span>@endif
        @if ($load)<span class="load" style="width:100%"><i style="width:{{ round($load / $maxLoad * 100) }}%"></i></span>@endif
      </div>
    @endforeach
  </div></div>
@endif
</x-layout>
