@php($heading = ($item->exists ? 'Edit ' : 'Add ').Str::singular($type))
<x-layout :title="$heading" active="catalog.index">
<form class="panel stack" method="post" action="{{ $item->exists ? route('catalog.update', [$type, $item->id]) : route('catalog.store', $type) }}">
  @csrf
  @if ($item->exists) @method('put') @endif
  <h2>{{ $heading }}</h2>
  <x-field label="Name *" name="name" :value="$item->name" required />
  @if ($type === 'medicines')
    <div class="fgrid"><x-field label="Dose" name="dose" :value="$item->dose" placeholder="1 tab" />
      <x-field label="Frequency" name="frequency" :value="$item->frequency" placeholder="1-0-1" />
      <x-field label="Duration" name="duration" :value="$item->duration" placeholder="3 days" /></div>
  @else
    <x-field label="Price (₹) *" name="price" :value="$item->price" type="number" min="0" max="1000000" required />
  @endif
  <div class="row end"><a class="btn" href="{{ route('catalog.index') }}">Cancel</a><button class="btn primary">Save</button></div>
</form>
</x-layout>
