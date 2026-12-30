@props(['patient'])
<div class="row" style="flex-wrap:nowrap"><div class="avatar">{{ $patient->initials }}</div><div><h3>{{ $patient->name }}</h3>
  <div class="small muted"><span class="mono">{{ $patient->code }}</span> · {{ $patient->current_age }} y · {{ $patient->gender }}@if ($patient->mobile) · {{ $patient->mobile }}@endif</div></div></div>
<x-patient-chips :$patient />
<dl class="kv"><dt>Vitals</dt><dd>{{ $patient::describeVitals($patient->vitals) }}</dd>
  @if ($patient->current_medicines)<dt>Medicines</dt><dd>{{ $patient->current_medicines }}</dd>@endif
  @if ($patient->sensitivity_note)<dt>Sensitivity</dt><dd>{{ $patient->sensitivity_note }}</dd>@endif
  <dt>Visits</dt><dd>{{ $patient->visits->count() }}@if ($patient->visits->isNotEmpty()) · last on {{ $patient->visits->first()->visited_on->format('j M Y') }}@endif</dd></dl>
@if ($patient->visits->isNotEmpty())
  <div><div class="label">Previous visits</div><div class="list">
    @foreach ($patient->visits->take(5) as $visit)
      <div class="li" style="align-items:flex-start"><span class="mono small muted d">{{ $visit->visited_on->format('j M Y') }}</span><div class="grow small"><b>{{ Str::limit($visit->diagnosis, 80) }}</b>
        @if ($visit->treatment_done)<div class="muted">{{ Str::limit($visit->treatment_done, 80) }}</div>@endif
        @if ($visit->teeth)<div class="muted">Teeth: <span class="mono">{{ implode(', ', $visit->teeth) }}</span></div>@endif
        @if ($visit->prescriptionItems->isNotEmpty())<div class="muted">Rx: {{ $visit->prescriptionItems->pluck('medicine')->implode(', ') }}</div>@endif</div></div>
    @endforeach
  </div></div>
@endif
