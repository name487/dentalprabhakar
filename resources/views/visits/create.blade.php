<x-layout title="New visit" active="visits.create">
<h1>New visit</h1>
<form class="stack" id="visit-form" method="post" action="{{ route('visits.store') }}">
@csrf
<input type="hidden" name="appointment_id" value="{{ old('appointment_id', $appointment?->id) }}">
<section class="panel stack"><h2>Choose the patient</h2>
  <x-patient-select :$patients :selected="$selectedPatientId" />
  <div class="alertbar" id="allergies" hidden></div>
  <div class="alertbar warn" id="conditions" hidden></div>
  <div><a class="btn sm" href="{{ route('patients.create') }}">+ Register new patient</a></div></section>

<section class="panel stack"><h2>Payment &amp; billing</h2>
  <div class="tbl-wrap"><table><thead><tr><th>Item</th><th>Qty</th><th>Rate</th><th></th></tr></thead><tbody id="items">
    @foreach (old('items', $defaultItems) as $item)
      @include('visits.item-row', ['index' => $loop->index])
    @endforeach
  </tbody></table></div>
  <datalist id="treatments">@foreach ($treatments as $treatment)<option value="{{ $treatment->name }}" data-price="{{ $treatment->price }}">@endforeach</datalist>
  <div><button type="button" class="btn sm" id="add-item">Add item</button></div>
  <div class="fgrid"><x-field label="Discount (₹)" name="discount" type="number" min="0" value="0" />
    <x-field label="Paid now (blank = full, or none for Pay later)" name="paid" type="number" min="0" />
    <x-select label="Mode" name="mode" :options="[...App\Models\Payment::MODES, App\Http\Requests\VisitRequest::PAY_LATER]" /></div>
  <div class="totals"><div><span class="muted">Subtotal</span><span data-total="subtotal"></span></div><div class="grand"><span>Total</span><span data-total="total"></span></div>
    <div><span class="muted">Paid</span><span data-total="paid"></span></div><div><span>Balance due</span><span data-total="due"></span></div></div></section>

<section class="panel stack"><h2>Consultation</h2>
  <x-textarea label="Chief complaint" name="complaint" />
  <div class="teeth-wrap">
    @foreach ([App\Models\Visit::UPPER_TEETH, App\Models\Visit::LOWER_TEETH] as $jaw)
      <div class="teeth">
        @foreach ($jaw as $tooth)
          @if ($loop->index === 8)<span class="gap"></span>@endif
          @php($selected = in_array((string) $tooth, old('teeth', []), false))
          <button type="button" @class(['tooth', 'lo' => ! $loop->parent->first, 'on' => $selected]) aria-pressed="{{ $selected ? 'true' : 'false' }}" data-tooth="{{ $tooth }}">{{ $tooth }}</button>
        @endforeach
      </div>
    @endforeach
    <div class="jaw">FDI numbering</div></div>
  <div id="teeth-inputs"></div>
  <x-textarea label="Diagnosis *" name="diagnosis" required />
  <x-textarea label="Treatment done today" name="treatment_done" /></section>

<section class="panel stack"><h2>Prescription</h2>
  <label class="field"><span>Add a medicine from the catalog</span><select id="add-medicine"><option value="">Choose…</option>
    @foreach ($medicines as $medicine)<option value="{{ $medicine->id }}" data-medicine="{{ $medicine->name }}" data-dose="{{ $medicine->dose }}" data-frequency="{{ $medicine->frequency }}" data-duration="{{ $medicine->duration }}">{{ $medicine->name }}</option>@endforeach</select></label>
  <div class="tbl-wrap"><table><thead><tr><th>Medicine</th><th>Dose</th><th>Frequency</th><th>Duration</th><th></th></tr></thead><tbody id="medicines">
    @foreach (old('medicines', []) as $medicine)
      @include('visits.medicine-row', ['index' => $loop->index])
    @endforeach
  </tbody></table></div>
  <x-textarea label="Precautions & instructions" name="precautions" /></section>

<section class="panel stack"><h2>Follow-up needed?</h2>
  <p class="small muted">Leave blank if no follow-up is needed.</p>
  <div class="fgrid"><x-field label="Date" name="follow_up_date" type="date" min="{{ today()->toDateString() }}" />
    <x-field label="Time" name="follow_up_time" type="time" /></div></section>

<section class="panel stack"><h2>Review and save</h2>
  <dl class="kv"><dt>Patient</dt><dd data-review="patient"></dd><dt>Diagnosis</dt><dd data-review="diagnosis"></dd>
    <dt>Medicines</dt><dd data-review="medicines"></dd><dt>Bill</dt><dd data-review="bill"></dd></dl>
  <div class="row end"><a class="btn" href="{{ route('dashboard') }}">Cancel</a><button class="btn primary" id="save-visit">Save visit</button></div></section>
</form>
<template id="item-template">@include('visits.item-row', ['index' => '__INDEX__', 'item' => []])</template>
<template id="medicine-template">@include('visits.medicine-row', ['index' => '__INDEX__', 'medicine' => []])</template>
<script src="{{ asset('assets/visit.js') }}?v={{ filemtime(public_path('assets/visit.js')) }}"></script>
</x-layout>
