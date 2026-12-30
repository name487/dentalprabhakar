<x-layout title="Book appointment" active="calendar">
<form class="panel stack" method="post" action="{{ route('appointments.store') }}">
  @csrf
  <h2>Book appointment</h2>
  <x-patient-select :$patients :selected="$selectedPatientId" />
  <div class="fgrid"><x-field label="Date" name="date" type="date" :value="today()->toDateString()" min="{{ today()->toDateString() }}" required />
    <x-field label="Time" name="time" type="time" value="11:00" required /></div>
  <x-select label="Treatment" name="treatment" :options="$treatments" required />
  <x-field label="Reason" name="reason" />
  <div class="row end"><a class="btn" href="{{ route('calendar') }}">Cancel</a><button class="btn primary">Book</button></div>
</form>
</x-layout>
