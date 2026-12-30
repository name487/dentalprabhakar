<x-layout title="Catalog" active="catalog.index">
<h1>Catalog</h1>
@foreach (['medicines' => $medicines, 'treatments' => $treatments] as $type => $items)
  <div class="row between"><h2>{{ ucfirst($type) }}</h2><a class="btn primary" href="{{ route('catalog.create', $type) }}">Add {{ Str::singular($type) }}</a></div>
  <section class="panel"><div class="tbl-wrap"><table>
    <tr><th>Name</th>@if ($type === 'medicines')<th>Dose</th><th>Frequency</th><th>Duration</th>@else<th>Price</th>@endif<th></th></tr>
    @forelse ($items as $item)
      <tr><td>{{ $item->name }}</td>
        @if ($type === 'medicines')<td>{{ $item->dose }}</td><td>{{ $item->frequency }}</td><td>{{ $item->duration }}</td>@else<td>@inr($item->price)</td>@endif
        <td><form class="row end" method="post" action="{{ route('catalog.destroy', [$type, $item->id]) }}" onsubmit="return confirm('Delete this item from the catalog?')">
          @csrf @method('delete')
          <a class="btn sm" href="{{ route('catalog.edit', [$type, $item->id]) }}">Edit</a> <button class="btn sm ghost danger">Delete</button></form></td></tr>
    @empty
      <tr><td colspan="5" class="muted">Nothing here yet.</td></tr>
    @endforelse
  </table></div></section>
@endforeach
</x-layout>
