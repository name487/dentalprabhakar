<x-layout title="Today" active="dashboard">
<div class="row between"><div><div class="label">Today</div><h1>{{ today()->format('l, j F') }}</h1></div><div class="row">
  <a class="btn" href="{{ route('appointments.create') }}">Book appointment</a>
  <a class="btn primary" href="{{ route('visits.create') }}">Start a visit</a></div></div>
<div class="stats">
  <div><span class="label">Appointments today</span><b>{{ $todaysAppointments->where('status', '!=', 'Cancelled')->count() }}</b></div>
  <div><span class="label">Visits today</span><b>{{ $todaysVisits->count() }}</b></div>
  <div><span class="label">Billed today</span><b>@inr($todaysVisits->sum('total'))</b><span class="small muted">@inr($todaysVisits->sum(fn ($visit) => $visit->paid())) collected</span></div>
  <div><span class="label">Follow-ups booked</span><b>{{ $todaysVisits->whereNotNull('followUp')->count() }}</b></div></div>
<div class="grid2">
  <section class="panel"><div class="panel-h"><h2>Today's appointments</h2><a class="btn sm ghost" href="{{ route('calendar') }}">Open calendar</a></div><div class="list">
    @forelse ($todaysAppointments as $appointment)
      <x-appointment-row :$appointment :show-date="false">
        @if ($appointment->status === 'Scheduled')<a class="btn sm" href="{{ route('visits.create', ['appointment' => $appointment->id]) }}">Start visit</a>@endif
      </x-appointment-row>
    @empty
      <div class="empty">No appointments today. Walk-in patients start from <b>Start a visit</b>.</div>
    @endforelse
  </div></section>
  <section class="panel"><div class="panel-h"><h2>Next 7 days</h2><span class="tag">{{ $upcomingAppointments->count() }} booked</span></div><div class="list">
    @forelse ($upcomingAppointments->take(8) as $appointment)
      <x-appointment-row :$appointment />
    @empty
      <div class="empty">Nothing booked this week.</div>
    @endforelse
  </div></section>
</div>
<section class="panel"><div class="panel-h"><h2>Today's visits</h2><a class="btn sm ghost" href="{{ route('patients.index') }}">All patients</a></div>
  @if ($todaysVisits->isEmpty())
    <div class="empty">No visits recorded today.</div>
  @else
    <div class="tbl-wrap"><table><tr><th>Time</th><th>Patient</th><th>Bill</th><th>Follow-up</th><th></th></tr>
      @foreach ($todaysVisits as $visit)
        <tr><td>{{ $visit->timeLabel() }}</td><td><b>{{ $visit->patient->name }}</b> <span class="mono small muted">{{ $visit->patient->code }}</span></td>
          <td>@inr($visit->total) @if ($visit->due() > 0)<span class="tag warn">Due @inr($visit->due())</span>@else<span class="tag good">Paid</span>@endif</td>
          <td>@if ($visit->followUp)<span class="tag acc">{{ $visit->followUp->starts_at->format('j M Y, g:i A') }}</span>@else<span class="muted">—</span>@endif</td>
          <td>@unless ($visit->patient->trashed())<a class="btn sm" href="{{ route('patients.show', $visit->patient) }}">Open</a>@endunless</td></tr>
      @endforeach</table></div>
  @endif
</section>
</x-layout>
