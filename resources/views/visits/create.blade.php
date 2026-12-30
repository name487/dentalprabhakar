@php
  $errorKeys = collect($errors->keys())->map(fn ($key) => Str::before($key, '.'));
  $startStep = match (true) {
      $errorKeys->isEmpty() => 1,
      $errorKeys->intersect(['vitals', 'patient_id'])->isNotEmpty() => 1,
      $errorKeys->intersect(['items', 'discount', 'paid', 'mode'])->isNotEmpty() => 2,
      $errorKeys->intersect(['medicines', 'instructions', 'precautions'])->isNotEmpty() => 4,
      default => 3,
  };
@endphp
<x-layout title="New visit" active="visits.create">
<div class="row between"><div><div class="label">Patient visit</div><h1>{{ $patient->name }} <span class="mono muted" style="font-size:.9rem">{{ $patient->code }}</span></h1></div>
  <a class="btn ghost sm" href="{{ route('visits.create') }}">Change patient</a></div>
<x-visit-steps :current="$startStep" interactive />
<div class="split"><aside class="panel stack"><x-patient-summary :$patient /></aside>
<form id="visit-form" method="post" action="{{ route('visits.store') }}" data-start-step="{{ $startStep }}" data-allergies="{{ json_encode($patient->knownAllergies()) }}" data-allergy-medicines="{{ json_encode(config('clinic.allergy_medicines')) }}">
@csrf
<input type="hidden" name="patient_id" value="{{ $patient->id }}">
<input type="hidden" name="appointment_id" value="{{ $appointment?->id }}">

<section class="panel stack step-page" data-step="1"><h2>Today's vitals</h2>
  <p class="small muted">Optional. Anything you enter also updates the patient's profile.</p>
  <x-vitals-fields :hints="$patient->vitals ?? []" />
  <div class="row between"><a class="btn sm ghost" href="{{ route('patients.edit', $patient) }}">Update medical details</a><button type="button" class="btn primary" data-go="2">Continue to billing</button></div></section>

<section class="panel stack step-page" data-step="2"><h2>Payment &amp; billing</h2>
  <div class="tbl-wrap"><table><thead><tr><th>Treatment / item</th><th>Qty</th><th>Rate</th><th>Amount</th><th></th></tr></thead><tbody id="items">
    @foreach (old('items', $defaultItems) as $item)
      @include('visits.item-row', ['index' => $loop->index])
    @endforeach
  </tbody></table></div>
  <datalist id="treatments">@foreach ($treatments as $treatment)<option value="{{ $treatment->name }}" data-price="{{ $treatment->price }}">@endforeach</datalist>
  <div><button type="button" class="btn sm" id="add-item">Add item</button></div>
  <div class="fgrid"><x-field label="Discount (₹)" name="discount" type="number" min="0" value="0" />
    <x-field label="Paid now (blank = full, or none for Pay later)" name="paid" type="number" min="0" />
    <x-select label="Payment mode" name="mode" :options="[...App\Models\Payment::MODES, App\Http\Requests\VisitRequest::PAY_LATER]" /></div>
  <div class="totals"><div><span class="muted">Subtotal</span><span data-total="subtotal"></span></div><div class="grand"><span>Total</span><span data-total="total"></span></div>
    <div><span class="muted">Paid</span><span data-total="paid"></span></div><div><span>Balance due</span><span data-total="due"></span></div></div>
  <div class="row end"><button type="button" class="btn" data-go="1">Back</button><button type="button" class="btn primary" data-go="3">Continue to consultation</button></div></section>

<section class="panel stack step-page" data-step="3"><h2>Consultation</h2>
  <x-textarea label="Chief complaint" name="complaint" placeholder="e.g. Pain in lower right back tooth for 3 days" />
  <div class="teeth-wrap"><div class="jaw">Upper · patient's right ← → left</div>
    @foreach ([App\Models\Visit::UPPER_TEETH, App\Models\Visit::LOWER_TEETH] as $jaw)
      <div class="teeth">
        @foreach ($jaw as $tooth)
          @if ($loop->index === 8)<span class="gap"></span>@endif
          @php($selected = in_array((string) $tooth, old('teeth', []), false))
          <button type="button" @class(['tooth', 'lo' => ! $loop->parent->first, 'on' => $selected]) aria-pressed="{{ $selected ? 'true' : 'false' }}" data-tooth="{{ $tooth }}">{{ $tooth }}</button>
        @endforeach
      </div>
    @endforeach
    <div class="jaw">Lower · FDI numbering</div></div>
  <div id="teeth-inputs"></div>
  <x-textarea label="Clinical findings" name="findings" placeholder="e.g. Deep caries 46, tender on percussion" />
  <div class="grid2"><x-textarea label="Diagnosis *" name="diagnosis" placeholder="e.g. Irreversible pulpitis 46" required />
    <x-textarea label="Treatment done today" name="treatment_done" /></div>
  <x-textarea label="Treatment plan / next steps" name="plan" placeholder="e.g. Complete RCT in 2 sittings, then crown" />
  <div class="row end"><button type="button" class="btn" data-go="2">Back</button><button type="button" class="btn primary" data-go="4">Continue to prescription</button></div></section>

<section class="panel stack step-page" data-step="4"><h2>Prescription</h2>
  <div class="row"><label class="field" style="flex:1"><span>Add a medicine from the catalog</span><select id="add-medicine"><option value="">Choose…</option>
    @foreach ($medicines as $medicine)<option value="{{ $medicine->id }}" data-medicine="{{ $medicine->name }}" data-dose="{{ $medicine->dose }}" data-frequency="{{ $medicine->frequency }}" data-duration="{{ $medicine->duration }}" data-timing="{{ $medicine->timing }}">{{ $medicine->name }}</option>@endforeach</select></label>
    <button type="button" class="btn" id="add-blank-medicine">Type another medicine</button></div>
  <div class="alertbar" role="alert" data-allergy-summary hidden></div>
  <div class="tbl-wrap"><table style="min-width:640px"><thead><tr><th>Medicine</th><th>Dose</th><th>Frequency</th><th>Duration</th><th>When</th><th></th></tr></thead><tbody id="medicines">
    @foreach (old('medicines', []) as $medicine)
      @include('visits.medicine-row', ['index' => $loop->index])
    @endforeach
  </tbody></table></div>
  <x-medicine-lists />
  <div class="sect">Precautions & instructions</div>
  <div class="chips">@foreach (config('clinic.instructions') as $instruction)<label class="chip"><input type="checkbox" name="instructions[]" value="{{ $instruction }}" @checked(in_array($instruction, old('instructions', []), true))>{{ $instruction }}</label>@endforeach</div>
  <x-textarea label="Additional instructions" name="precautions" />
  <div class="row end"><button type="button" class="btn" data-go="3">Back</button><button type="button" class="btn primary" data-go="5">Review & save</button></div></section>

<section class="panel stack step-page" data-step="5"><h2>Review and save the visit</h2>
  <div class="alertbar" role="alert" data-allergy-summary hidden></div>
  <dl class="kv">@foreach (['diagnosis' => 'Diagnosis', 'treatment' => 'Treatment', 'teeth' => 'Teeth', 'medicines' => 'Medicines', 'instructions' => 'Instructions', 'bill' => 'Bill'] as $key => $label)<dt>{{ $label }}</dt><dd data-review="{{ $key }}"></dd>@endforeach</dl>
  <div class="row end"><button type="button" class="btn" data-go="4">Back</button><button class="btn primary" id="save-visit">Save visit</button></div></section>
</form></div>
<template id="item-template">@include('visits.item-row', ['index' => '__INDEX__', 'item' => []])</template>
<template id="medicine-template">@include('visits.medicine-row', ['index' => '__INDEX__', 'medicine' => []])</template>
<script src="{{ asset('assets/visit.js') }}?v={{ filemtime(public_path('assets/visit.js')) }}"></script>
</x-layout>
