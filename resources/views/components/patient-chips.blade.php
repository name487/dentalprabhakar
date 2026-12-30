@props(['patient'])
<div class="chips">
  @foreach ($patient->knownAllergies() as $allergy)<span class="tag bad">Allergy: {{ $allergy }}</span>@endforeach
  @foreach ($patient->conditions ?? [] as $condition)<span class="tag warn">{{ $condition }}</span>@endforeach
  @foreach ($patient->knownSensitivities() as $sensitivity)<span class="tag acc">Sensitive: {{ $sensitivity }}</span>@endforeach
  @if (! $patient->knownAllergies() && ! $patient->conditions && ! $patient->knownSensitivities())<span class="small muted">No allergies or conditions recorded.</span>@endif
</div>
