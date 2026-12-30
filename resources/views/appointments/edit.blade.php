@php($patient = $appointment->patient)
<x-layout title="Manage appointment" active="calendar">
<section class="panel stack">
  <div class="row between"><h2>{{ $patient->name }}</h2><span class="tag {{ $appointment->statusTag() }}">{{ $appointment->statusLabel() }}</span></div>
  <dl class="kv"><dt>Patient code</dt><dd class="mono">{{ $patient->code }}</dd>
    <dt>When</dt><dd>{{ $appointment->starts_at->format('l, j F Y, g:i A') }}</dd>
    <dt>Type</dt><dd>{{ $appointment->isFollowUp() ? 'Follow-up from a visit' : 'Booked appointment' }}@if ($patient->visits()->exists()) · repeat patient @endif</dd></dl>
  <x-patient-chips :$patient />
  @unless ($patient->trashed())
    <div class="row"><a class="btn" href="{{ route('patients.show', $patient) }}">Open records</a>
      @if ($appointment->status === App\Models\Appointment::SCHEDULED)<a class="btn primary" href="{{ route('visits.create', ['appointment' => $appointment->id]) }}">Start visit</a>@endif</div>
  @endunless
</section>
<form class="panel stack" method="post" action="{{ route('appointments.update', $appointment) }}">
  @csrf @method('put')
  <h2>Reschedule or change</h2>
  <div class="fgrid"><x-field label="Date" name="date" type="date" :value="$appointment->starts_at->toDateString()" required />
    <x-field label="Time" name="time" type="time" :value="$appointment->starts_at->format('H:i')" required />
    <x-select label="Status" name="status" :options="App\Models\Appointment::STATUSES" :value="$appointment->status" /></div>
  <x-treatment-picker :$treatments :value="$appointment->treatment" />
  <x-field label="Reason / notes" name="reason" :value="$appointment->reason" />
  <div class="row end"><a class="btn" href="{{ route('calendar', ['date' => $appointment->starts_at->toDateString()]) }}">Cancel</a><button class="btn primary">Save</button></div>
</form>
<form method="post" action="{{ route('appointments.destroy', $appointment) }}" onsubmit="return confirm('Delete this appointment? This cannot be undone.')">
  @csrf @method('delete')
  <button class="btn sm ghost danger">Delete appointment</button></form>
</x-layout>
