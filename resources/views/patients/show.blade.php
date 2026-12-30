<x-layout :title="$patient->name" active="patients.index">
<div><a class="btn sm ghost" href="{{ route('patients.index') }}">← All patients</a></div>
<div class="row between"><div><h1>{{ $patient->name }}</h1>
  <div class="muted"><span class="mono">{{ $patient->code }}</span> · {{ $patient->current_age }} y · {{ $patient->gender }}@if ($patient->mobile) · {{ $patient->mobile }}@endif</div></div>
  <div class="row"><a class="btn" href="{{ route('patients.edit', $patient) }}">Edit</a>
    <a class="btn" href="{{ route('appointments.create', ['patient' => $patient->id]) }}">Book appointment</a>
    <a class="btn primary" href="{{ route('visits.create', ['patient' => $patient->id]) }}">Start visit</a></div></div>
@if ($patient->allergies)<div class="alertbar">Allergies: <b>{{ $patient->allergies }}</b></div>@endif
@if ($balanceDue > 0)<div class="alertbar warn">Balance due: <b>@inr($balanceDue)</b></div>@endif
<div class="split"><aside class="panel stack"><h2>Medical profile</h2>
  <dl class="kv"><dt>Conditions</dt><dd>{{ $patient->conditions ?? '—' }}</dd><dt>Allergies</dt><dd>{{ $patient->allergies ?? '—' }}</dd><dt>Address</dt><dd>{{ $patient->address ?? '—' }}</dd></dl>
  <div class="sect">Appointments</div><div class="list">
    @forelse ($appointments as $appointment)
      <x-appointment-row :$appointment />
    @empty
      <div class="empty">No appointments.</div>
    @endforelse
  </div>
  <form method="post" action="{{ route('patients.destroy', $patient) }}" onsubmit="return confirm('Delete this patient? Upcoming appointments will be cancelled.')">
    @csrf @method('delete')
    <button class="btn danger-solid">Delete patient</button></form></aside>
<section class="panel stack"><h2>Visit history</h2>
  @forelse ($visits as $visit)
    <details class="visit" @if ($loop->first) open @endif><summary><span class="mono small">{{ $visit->visited_on->format('j M Y') }}</span> <b>{{ Str::limit($visit->diagnosis, 80) }}</b></summary><div class="vbody">
      <div class="pre"><span class="muted">Diagnosis:</span> {{ $visit->diagnosis }}</div>
      @if ($visit->complaint)<div class="pre"><span class="muted">Complaint:</span> {{ $visit->complaint }}</div>@endif
      @if ($visit->treatment_done)<div class="pre"><span class="muted">Treatment:</span> {{ $visit->treatment_done }}</div>@endif
      @if ($visit->teeth)<div><span class="muted">Teeth:</span> {{ implode(', ', $visit->teeth) }}</div>@endif
      @if ($visit->prescriptionItems->isNotEmpty())<div><span class="muted">Medicines:</span> {{ $visit->prescriptionItems->pluck('medicine')->implode(', ') }}</div>@endif
      <div><span class="muted">Bill:</span> @inr($visit->total) · paid @inr($visit->paid())
        @if ($visit->due() > 0) <span class="tag warn">Due @inr($visit->due())</span>@endif</div>
      <div class="row">
        @if ($visit->prescriptionItems->isNotEmpty() || $visit->precautions)<a class="btn sm" href="{{ route('visits.prescription', $visit) }}">Print prescription</a>@endif
        <a class="btn sm" href="{{ route('visits.bill', $visit) }}">Print bill</a></div>
      @if ($visit->due() > 0)
        <form class="row" method="post" action="{{ route('visits.payments.store', $visit) }}">@csrf
          <input style="width:120px" type="number" name="amount" aria-label="Payment amount in rupees" min="1" max="{{ $visit->due() }}" value="{{ $visit->due() }}" required>
          <select style="width:150px" name="mode" aria-label="Payment mode">@foreach (App\Models\Payment::MODES as $mode)<option>{{ $mode }}</option>@endforeach</select>
          <button class="btn sm">Record payment</button></form>
      @endif
    </div></details>
  @empty
    <div class="empty">No visits yet.</div>
  @endforelse
</section></div>
</x-layout>
