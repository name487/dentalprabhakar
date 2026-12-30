@props(['title', 'visit'])
<x-layout :title="$title.' '.$visit->patient->name" active="patients.index">
<div class="row no-print">
  @unless ($visit->patient->trashed())<a class="btn sm ghost" href="{{ route('patients.show', $visit->patient) }}">← Back to patient</a>@endunless
  <button type="button" class="btn primary" onclick="window.print()">Print or save as PDF</button></div>
<article class="paper">
  <div class="ph"><div><h2>{{ config('clinic.name') }}</h2>
      @foreach (['address', 'phone', 'hours'] as $detail)@if (config("clinic.{$detail}"))<div class="small">{{ $detail === 'phone' ? 'Phone: ' : '' }}{{ config("clinic.{$detail}") }}</div>@endif @endforeach</div>
    <div style="text-align:right"><b>{{ config('clinic.doctor') }}</b>@if (config('clinic.qualification'))<div class="small">{{ config('clinic.qualification') }}</div>@endif
      @if (config('clinic.registration_number'))<div class="small">Reg. No. {{ config('clinic.registration_number') }}</div>@endif</div></div>
  <div class="pm"><span><b>{{ $visit->patient->name }}</b></span><span>Code: <b class="mono">{{ $visit->patient->code }}</b></span><span>{{ $visit->patient->current_age }} y / {{ $visit->patient->gender }}</span><span>Date: {{ $visit->visited_on->format('j M Y') }}</span><span>Bill: {{ $visit->billNumber() }}</span></div>
  {{ $slot }}
  <div class="sig">______________________<br><b>{{ config('clinic.doctor') }}</b></div>
</article>
</x-layout>
