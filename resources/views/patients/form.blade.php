@php($heading = $patient->exists ? 'Update patient details' : 'Register new patient')
<x-layout :title="$heading" active="{{ $startVisit ? 'visits.create' : 'patients.index' }}">
@if ($startVisit)<x-visit-steps :current="1" />@endif
<form class="panel stack" method="post" action="{{ $patient->exists ? route('patients.update', $patient) : route('patients.store') }}">
  @csrf
  @if ($patient->exists) @method('put') @endif
  @if ($startVisit)<input type="hidden" name="start_visit" value="1">@endif
  <div class="row between"><h2>{{ $heading }}</h2><span class="mono muted small">{{ $patient->exists ? $patient->code : 'Code assigned automatically' }}</span></div>
  <div class="fgrid">
    <x-field label="Full name *" name="name" :value="$patient->name" placeholder="e.g. Priya Sharma" required />
    <x-field label="Age *" name="age" :value="$patient->exists ? $patient->current_age : null" type="number" min="0" max="150" placeholder="Years" required />
    <x-select label="Gender *" name="gender" :options="App\Models\Patient::GENDERS" :value="$patient->gender" /></div>
  <div class="fgrid">
    <x-field label="Mobile number" name="mobile" :value="$patient->mobile" type="tel" placeholder="98XXXXXXXX" />
    <x-field label="Area / address" name="address" :value="$patient->address" /></div>
  <div class="sect">Medical conditions</div>
  <x-tag-input label="Conditions diagnosed" name="conditions" :values="$patient->conditions ?? []" :options="config('clinic.conditions')" tone="warn" placeholder="Type a condition and press Enter, e.g. Type 2 diabetes" />
  <x-field label="Medicines currently taking" name="current_medicines" :value="$patient->current_medicines" placeholder="e.g. Metformin 500 mg twice a day" />
  <div class="sect">Vitals</div>
  <x-vitals-fields :vitals="$patient->vitals ?? []" />
  <div class="sect">Sensitivity</div>
  <x-tag-input label="Triggers" name="sensitivities" :values="$patient->sensitivities ?? []" :options="config('clinic.sensitivities')" placeholder="Type a trigger and press Enter" />
  <x-field label="Location & severity" name="sensitivity_note" :value="$patient->sensitivity_note" placeholder="e.g. Lower-left molar, mild" />
  <div class="sect">Allergies</div>
  <x-tag-input label="Allergens" name="allergies" :values="$patient->allergies ?? []" :options="config('clinic.allergies')" tone="bad" placeholder="Type an allergen and press Enter, e.g. Iodine" />
  <x-field label="Reaction notes" name="allergy_note" :value="$patient->allergy_note" placeholder="e.g. Rash from penicillin" />
  <div class="row end"><a class="btn" href="{{ $patient->exists ? route('patients.show', $patient) : ($startVisit ? route('visits.create') : route('patients.index')) }}">Cancel</a>
    <button class="btn primary">{{ $patient->exists ? 'Save changes' : ($startVisit ? 'Create patient & continue' : 'Register patient') }}</button></div>
</form>
<script src="{{ asset('assets/forms.js') }}?v={{ filemtime(public_path('assets/forms.js')) }}"></script>
</x-layout>
