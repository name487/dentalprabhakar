<x-layout title="Calendar" active="calendar">
<div class="row between"><h1>{{ $heading }}</h1><a class="btn primary" href="{{ route('appointments.create') }}">Book appointment</a></div>
<div class="cal-head">
  <div class="seg">@foreach (['day', 'week', 'month'] as $option)<a @class(['on' => $view === $option]) href="{{ route('calendar', ['view' => $option, 'date' => $date->toDateString()]) }}">{{ ucfirst($option) }}</a>@endforeach</div>
  <div class="seg"><a aria-label="Previous" href="{{ route('calendar', ['view' => $view, 'date' => $previous->toDateString()]) }}">‹</a><a href="{{ route('calendar', ['view' => $view]) }}">Today</a><a aria-label="Next" href="{{ route('calendar', ['view' => $view, 'date' => $next->toDateString()]) }}">›</a></div></div>
@if ($view === 'month')
  <div class="month-wrap"><div class="month">
    @foreach (array_slice($days, 0, 7) as $day)<div class="dn">{{ $day->format('D') }}</div>@endforeach
    @foreach ($days as $day)
      <div @class(['mcell', 'out' => ! $day->isSameMonth($date), 'today' => $day->isToday()])>
        <a class="d" href="{{ route('calendar', ['view' => 'day', 'date' => $day->toDateString()]) }}">{{ $day->day }}</a>
        @foreach ($appointmentsByDay->get($day->toDateString(), []) as $appointment)
          <a class="mi mi-{{ $appointment->status }}" href="{{ route('appointments.edit', $appointment) }}">{{ $appointment->starts_at->format('g:i A') }} {{ $appointment->patient->name }}</a>
        @endforeach
      </div>
    @endforeach
  </div></div>
@else
  <div @class(['week', 'day' => $view === 'day'])>
    @foreach ($days as $day)
      <div @class(['wday', 'today' => $day->isToday()])><div class="dh"><span class="label">{{ $day->format('D') }}</span><b>{{ $day->day }}</b></div>
        @forelse ($appointmentsByDay->get($day->toDateString(), []) as $appointment)
          <a class="appt s-{{ $appointment->status }}" href="{{ route('appointments.edit', $appointment) }}"><span class="tm">{{ $appointment->starts_at->format('g:i A') }}</span><b>{{ $appointment->patient->name }}</b><span class="tr">{{ $appointment->treatment }}</span></a>
        @empty
          <span class="small muted">—</span>
        @endforelse
      </div>
    @endforeach
  </div>
@endif
</x-layout>
