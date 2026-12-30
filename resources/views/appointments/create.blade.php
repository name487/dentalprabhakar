<x-layout title="Book appointment" active="calendar">
<form class="panel stack" method="post" action="{{ route('appointments.store') }}">
  @csrf
  <h2>Book appointment</h2>
  <x-patient-select :$patients :selected="$selectedPatientId" />
  <div class="fgrid"><x-field label="Date" name="date" type="date" :value="$date" min="{{ today()->toDateString() }}" required />
    <x-field label="Time" name="time" type="time" :value="config('clinic.appointment_time')" required /></div>
  <x-treatment-picker :$treatments />
  <x-field label="Reason / notes" name="reason" placeholder="e.g. Severe pain on lower right molar" />
  <div class="row end"><a class="btn" href="{{ route('calendar') }}">Cancel</a><button class="btn primary">Book appointment</button></div>
</form>
</x-layout>
