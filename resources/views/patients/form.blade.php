@php($heading = $patient->exists ? 'Edit patient' : 'Register patient')
<x-layout :title="$heading" active="patients.index">
<form class="panel stack" method="post" action="{{ $patient->exists ? route('patients.update', $patient) : route('patients.store') }}">
  @csrf
  @if ($patient->exists) @method('put') @endif
  <h2>{{ $heading }}</h2>
  <x-field label="Full name *" name="name" :value="$patient->name" required />
  <div class="fgrid">
    <x-field label="Age *" name="age" :value="$patient->exists ? $patient->current_age : null" type="number" min="0" max="150" required />
    <x-select label="Gender" name="gender" :options="App\Models\Patient::GENDERS" :value="$patient->gender" />
    <x-field label="Mobile" name="mobile" :value="$patient->mobile" type="tel" /></div>
  <x-field label="Address" name="address" :value="$patient->address" />
  <x-field label="Medical conditions" name="conditions" :value="$patient->conditions" />
  <x-field label="Allergies (e.g. Penicillin, NSAID)" name="allergies" :value="$patient->allergies" />
  <div class="row end"><a class="btn" href="{{ $patient->exists ? route('patients.show', $patient) : route('patients.index') }}">Cancel</a><button class="btn primary">Save</button></div>
</form>
</x-layout>
