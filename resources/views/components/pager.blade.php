@props(['items'])
@if ($items->hasPages())
  <div class="patients-pager"><span class="small muted">Page <b>{{ $items->currentPage() }}</b> of {{ $items->lastPage() }}</span><div class="row">
    @if ($items->previousPageUrl())<a class="btn sm" href="{{ $items->previousPageUrl() }}">‹ Previous</a>@endif
    @if ($items->nextPageUrl())<a class="btn sm" href="{{ $items->nextPageUrl() }}">Next ›</a>@endif</div></div>
@endif
