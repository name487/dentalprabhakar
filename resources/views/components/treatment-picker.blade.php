@props(['treatments', 'value' => null])
@php($selected = old('treatment', $value))
<div class="treatment-select">
  <label class="field"><span>Treatment *</span><select name="treatment">
    <option value="">Choose treatment…</option>
    @if ($selected && ! $treatments->contains('name', $selected))<option value="{{ $selected }}" selected>{{ $selected }}</option>@endif
    @foreach ($treatments as $treatment)
      <option value="{{ $treatment->name }}" @selected($selected === $treatment->name)>{{ $treatment->name }}@if ($treatment->price !== null) — @inr($treatment->price)@endif</option>
    @endforeach
  </select></label>
  <details @if (old('new_treatment')) open @endif><summary class="btn sm ghost">+ Add new treatment</summary>
    <div class="add-treatment-inline"><p class="small muted">This is added to the catalog and used instead of the choice above.</p>
      <div class="fgrid"><x-field label="Treatment name" name="new_treatment" maxlength="255" />
        <x-field label="Default price (₹)" name="new_treatment_price" type="number" min="0" max="1000000" /></div></div></details>
</div>
