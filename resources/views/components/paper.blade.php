@props(['title', 'visit', 'forPdf' => false])
@if ($forPdf)
<x-pdf-layout :title="$title.' '.$visit->patient->name"><x-paper-content :$visit>{{ $slot }}</x-paper-content></x-pdf-layout>
@else
<x-layout :title="$title.' '.$visit->patient->name" active="patients.index">
<div class="row no-print">
  @unless ($visit->patient->trashed())<a class="btn sm ghost" href="{{ route('patients.show', $visit->patient) }}">← Back to patient</a>@endunless
  <a class="btn primary" href="{{ route('visits.download', [$visit, Str::lower($title)]) }}">Download PDF</a>
  <button type="button" class="btn" onclick="window.print()">Print</button></div>
<x-paper-content :$visit>{{ $slot }}</x-paper-content>
</x-layout>
@endif
