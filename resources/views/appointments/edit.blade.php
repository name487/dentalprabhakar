<x-layout title="Manage appointment" active="calendar">
<form class="panel stack" method="post" action="{{ route('appointments.update', $appointment) }}">
  @csrf @method('put')
  <div class="row between"><div><h2>Manage appointment</h2><div class="muted">{{ $appointment->patient->name }} · {{ $appointment->patient->code }}</div></div>
    @unless ($appointment->patient->trashed())
      <div class="row"><a class="btn" href="{{ route('patients.show', $appointment->patient) }}">Open patient</a>
        @if ($appointment->status === App\Models\Appointment::SCHEDULED)<a class="btn primary" href="{{ route('visits.create', ['appointment' => $appointment->id]) }}">Start visit</a>@endif</div>
    @endunless</div>
  <div class="fgrid"><x-field label="Date" name="date" type="date" :value="$appointment->starts_at->toDateString()" required />
    <x-field label="Time" name="time" type="time" :value="$appointment->starts_at->format('H:i')" required />
    <x-select label="Status" name="status" :options="App\Models\Appointment::STATUSES" :value="$appointment->status" /></div>
  <x-select label="Treatment" name="treatment" :options="$treatments" :value="$appointment->treatment" required />
  <x-field label="Reason" name="reason" :value="$appointment->reason" />
  <div class="row end"><a class="btn" href="{{ route('calendar', ['date' => $appointment->starts_at->toDateString()]) }}">Cancel</a><button class="btn primary">Save</button></div>
</form>
</x-layout>
