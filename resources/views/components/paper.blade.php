@props(['title', 'visit'])
<x-layout :title="$title" active="patients.index">
<div class="row no-print">
  @unless ($visit->patient->trashed())<a class="btn sm ghost" href="{{ route('patients.show', $visit->patient) }}">← Back to patient</a>@endunless
  <button type="button" class="btn primary" onclick="window.print()">Print</button></div>
<article class="paper">
  <div class="ph"><div><h2>{{ config('clinic.name') }}</h2><div>{{ config('clinic.doctor') }}</div></div>
    <div><b>{{ $title }}</b><div>{{ $visit->visited_on->format('j M Y') }}</div></div></div>
  <div class="pm"><span><b>{{ $visit->patient->name }}</b></span><span>{{ $visit->patient->code }}</span><span>{{ $visit->patient->current_age }} y · {{ $visit->patient->gender }}</span>@if ($visit->patient->mobile)<span>{{ $visit->patient->mobile }}</span>@endif</div>
  {{ $slot }}
  <div class="sig">{{ config('clinic.doctor') }}</div>
</article>
</x-layout>
