<x-layout title="Today" active="dashboard">
<div class="row between"><h1>{{ today()->format('j M Y') }}</h1><div class="row">
  <a class="btn" href="{{ route('appointments.create') }}">Book appointment</a>
  <a class="btn primary" href="{{ route('visits.create') }}">Start a visit</a></div></div>
<div class="stats">
  <div><span class="label">Appointments today</span><b>{{ $todaysAppointments->where('status', '!=', 'Cancelled')->count() }}</b></div>
  <div><span class="label">Visits today</span><b>{{ $visitsToday }}</b></div>
  <div><span class="label">Collected on today's visits</span><b>@inr($collectedToday)</b></div>
  <div><span class="label">Patients</span><b>{{ $patientCount }}</b></div></div>
<div class="grid2">
  @foreach (["Today's appointments" => $todaysAppointments, 'Next 7 days' => $upcomingAppointments] as $heading => $appointments)
    <section class="panel"><h2>{{ $heading }}</h2><div class="list">
      @forelse ($appointments as $appointment)
        <x-appointment-row :$appointment />
      @empty
        <div class="empty">No appointments.</div>
      @endforelse
    </div></section>
  @endforeach
</div>
</x-layout>
