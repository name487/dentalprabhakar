<x-layout title="Catalog" active="catalog.index">
<div><div class="label">Setup</div><h1>Catalog</h1><p class="muted small">Default medicines and treatments offered at this clinic.</p></div>
<div><div class="seg">@foreach (['medicines', 'treatments'] as $option)<a @class(['on' => $type === $option]) href="{{ route('catalog.index', $option) }}">{{ ucfirst($option) }}</a>@endforeach</div></div>
<section class="panel catalog-panel"><div class="catalog-head"><div><h2>{{ ucfirst($type) }}</h2>
    <p class="small muted">{{ $type === 'medicines' ? 'Default dose, frequency and duration filled in when prescribing.' : 'Procedures offered in appointment booking and billing.' }}</p></div>
  <a class="btn primary" href="{{ route('catalog.create', $type) }}">Add {{ Str::singular($type) }}</a></div>
  @if ($items->isEmpty())
    <div class="catalog-empty">No {{ $type }} yet.</div>
  @else
    <div class="tbl-wrap"><table class="catalog-table">
      <tr>@foreach ($type === 'medicines' ? ['Medicine', 'Dose', 'Frequency', 'Duration', 'Timing'] : ['#', 'Treatment', 'Price', 'Status'] as $column)<th>{{ $column }}</th>@endforeach<th></th></tr>
      @foreach ($items as $item)
        <tr>
          @if ($type === 'medicines')
            <td><b>{{ $item->name }}</b></td><td>{{ $item->dose ?? '—' }}</td><td>{{ $item->frequency ?? '—' }}</td><td>{{ $item->duration ?? '—' }}</td><td>{{ $item->timing ?? '—' }}</td>
          @else
            <td class="mono small muted">{{ $item->sort_order ?? '—' }}</td><td><b>{{ $item->name }}</b></td><td class="price-cell">@if ($item->price === null)—@else @inr($item->price)@endif</td>
            <td><form method="post" action="{{ route('catalog.treatments.toggle', $item) }}">@csrf @method('patch')
              <button class="tag {{ $item->is_active ? 'good' : 'idle' }}" title="{{ $item->is_active ? 'Click to deactivate' : 'Click to activate' }}">{{ $item->is_active ? 'Active' : 'Inactive' }}</button></form></td>
          @endif
          <td><form class="row end" style="flex-wrap:nowrap" method="post" action="{{ route('catalog.destroy', [$type, $item->id]) }}" onsubmit="return confirm('Delete this item from the catalog?')">
            @csrf @method('delete')
            <a class="btn sm" href="{{ route('catalog.edit', [$type, $item->id]) }}">Edit</a> <button class="btn sm ghost danger">Delete</button></form></td></tr>
      @endforeach
    </table></div>
    <x-pager :$items />
  @endif
</section>
</x-layout>
