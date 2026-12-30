<x-layout :title="$patient->name" active="patients.index">
<div><a class="btn sm ghost" href="{{ route('patients.index') }}">← All patients</a></div>
<div class="row between"><div class="row" style="flex-wrap:nowrap"><div class="avatar">{{ $patient->initials }}</div><div><h1>{{ $patient->name }}</h1>
  <div class="muted"><span class="mono">{{ $patient->code }}</span> · {{ collect([$patient->current_age.' y', $patient->gender, $patient->mobile, $patient->address])->filter()->implode(' · ') }}</div></div></div>
  <div class="row"><a class="btn" href="{{ route('patients.edit', $patient) }}">Edit details</a>
    <a class="btn" href="{{ route('appointments.create', ['patient' => $patient->id]) }}">Book appointment</a>
    <a class="btn primary" href="{{ route('visits.create', ['patient' => $patient->id]) }}">Start visit</a></div></div>
@if ($balanceDue > 0)<div class="alertbar warn"><span>Balance due across visits: <b>@inr($balanceDue)</b></span></div>@endif
<div class="split"><aside class="panel stack"><h2>Medical profile</h2>
  <x-patient-chips :$patient />
  <dl class="kv"><dt>Vitals</dt><dd>{{ $patient::describeVitals($patient->vitals) }}</dd>
    <dt>Conditions</dt><dd>{{ implode(', ', $patient->conditions ?? []) ?: '—' }}</dd>
    <dt>Medicines</dt><dd>{{ $patient->current_medicines ?? '—' }}</dd>
    <dt>Sensitivity</dt><dd>{{ implode(', ', array_filter([...$patient->sensitivities ?? [], $patient->sensitivity_note])) ?: '—' }}</dd>
    <dt>Allergies</dt><dd>{{ implode(', ', array_filter([...$patient->allergies ?? [], $patient->allergy_note])) ?: '—' }}</dd>
    <dt>Registered</dt><dd>{{ $patient->created_at?->format('j M Y') ?? '—' }}</dd></dl>
  <div class="sect">Appointments</div><div class="list">
    @forelse ($appointments as $appointment)
      <div class="li"><div class="grow small"><b>{{ $appointment->starts_at->format('j M Y') }}</b> · {{ $appointment->starts_at->format('g:i A') }}
        <div class="muted">{{ collect([$appointment->treatment, $appointment->reason])->filter()->implode(' · ') }}</div></div>
        <span class="tag {{ $appointment->statusTag() }}">{{ $appointment->statusLabel() }}</span>
        <a class="btn sm ghost" href="{{ route('appointments.edit', $appointment) }}">Open</a></div>
    @empty
      <div class="empty">No appointments.</div>
    @endforelse
  </div>
  <div class="sect">Danger zone</div>
  <form method="post" action="{{ route('patients.destroy', $patient) }}" onsubmit="return confirm('Delete this patient? Upcoming appointments will be cancelled.')">
    @csrf @method('delete')
    <button class="btn danger-solid">Delete this patient</button></form></aside>
<section class="panel"><div class="panel-h"><h2>Visit & treatment history</h2><span class="tag">{{ $visits->count() }} {{ Str::plural('visit', $visits->count()) }}</span></div>
  @forelse ($visits as $visit)
    @php($mode = $visit->payments->pluck('mode')->unique()->implode(', '))
    <details class="visit" @if ($loop->first) open @endif><summary><span class="mono small d">{{ $visit->visited_on->format('j M Y') }}</span> <b style="flex:1;min-width:0">{{ Str::limit($visit->diagnosis, 80) }}</b> <span class="tag">{{ $visit->billNumber() }}</span></summary><div class="vbody">
      @foreach ([
        'Time' => $visit->visit_time ? $visit->timeLabel() : null, 'Complaint' => $visit->complaint, 'Teeth' => implode(', ', $visit->teeth ?? []), 'Findings' => $visit->findings,
        'Diagnosis' => $visit->diagnosis, 'Treatment' => $visit->treatment_done, 'Plan' => $visit->plan,
        'Prescription' => $visit->prescriptionItems->map(fn ($item) => collect([$item->medicine, $item->dose, $item->frequency, $item->duration, $item->timing])->filter()->implode(', '))->implode('; '),
        'Instructions' => implode('; ', $visit->instructions ?? []), 'Note' => $visit->precautions, 'Vitals' => $visit->vitals ? $patient::describeVitals($visit->vitals) : null,
        'Items' => $visit->items->map(fn ($item) => $item->description.($item->qty > 1 ? ' ×'.$item->qty : ''))->implode(', '),
      ] as $label => $text)
        @if ($text)<div class="pre"><span class="muted">{{ $label }}:</span> {{ $text }}</div>@endif
      @endforeach
      <div><span class="muted">Bill:</span> @inr($visit->total) · paid @inr($visit->paid())@if ($mode) ({{ $mode }})@endif
        @if ($visit->due() > 0) <span class="tag warn">Due @inr($visit->due())</span>@endif</div>
      <div><span class="muted">Follow-up:</span> @if ($visit->followUp){{ $visit->followUp->starts_at->format('j M Y, g:i A') }} · {{ $visit->followUp->treatment }}@else<a href="{{ route('visits.follow-up', $visit) }}">Book follow-up</a>@endif</div>
      <div class="row"><a class="btn sm" href="{{ route('visits.prescription', $visit) }}">View prescription</a>
        <a class="btn sm" href="{{ route('visits.download', [$visit, 'prescription']) }}">Download prescription</a>
        <a class="btn sm" href="{{ route('visits.bill', $visit) }}">View bill</a>
        <a class="btn sm" href="{{ route('visits.download', [$visit, 'bill']) }}">Download bill</a></div>
      @if ($visit->due() > 0)
        <form class="row" method="post" action="{{ route('visits.payments.store', $visit) }}">@csrf
          <input style="width:120px" type="number" name="amount" aria-label="Payment amount in rupees" min="1" max="{{ $visit->due() }}" value="{{ $visit->due() }}" required>
          <select style="width:150px" name="mode" aria-label="Payment mode">@foreach (App\Models\Payment::MODES as $option)<option>{{ $option }}</option>@endforeach</select>
          <button class="btn sm">Record payment</button></form>
      @endif
    </div></details>
  @empty
    <div class="empty">No visits yet.</div>
  @endforelse
</section></div>
</x-layout>
