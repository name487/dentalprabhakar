@php($heading = ($item->exists ? 'Edit ' : 'Add ').Str::singular($type))
<x-layout :title="$heading" active="catalog.index">
<form class="panel stack" method="post" action="{{ $item->exists ? route('catalog.update', [$type, $item->id]) : route('catalog.store', $type) }}">
  @csrf
  @if ($item->exists) @method('put') @endif
  <h2>{{ $heading }}</h2>
  <x-field label="Name *" name="name" :value="$item->name" required />
  @if ($type === 'medicines')
    <div class="fgrid"><x-field label="Default dose" name="dose" :value="$item->dose" placeholder="1 tab" />
      <x-field label="Frequency" name="frequency" :value="$item->frequency" list="frequencies" autocomplete="off" />
      <x-field label="Duration" name="duration" :value="$item->duration" list="durations" autocomplete="off" />
      <x-field label="Timing" name="timing" :value="$item->timing" list="timings" autocomplete="off" /></div>
    <x-medicine-lists />
  @else
    <div class="fgrid"><x-field label="Default price (₹, optional)" name="price" :value="$item->price" type="number" min="0" max="1000000" />
      <x-field label="Position in lists (optional)" name="sort_order" :value="$item->sort_order" type="number" min="0" max="9999" /></div>
    <input type="hidden" name="is_active" value="0">
    <label class="check"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $item->is_active))> Active: offered in booking and billing</label>
  @endif
  <div class="row end"><a class="btn" href="{{ route('catalog.index', $type) }}">Cancel</a><button class="btn primary">Save</button></div>
</form>
</x-layout>
