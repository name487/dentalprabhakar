<x-layout title="Patients" active="patients.index">
<div class="row between"><h1>Patients</h1><a class="btn primary" href="{{ route('patients.create') }}">Register new patient</a></div>
<form class="row" method="get" role="search">
  <input style="flex:1" type="search" name="q" placeholder="Search by name, code or mobile" aria-label="Search patients" value="{{ $search }}">
  <button class="btn">Search</button></form>
<section class="panel"><div class="list">
  @forelse ($patients as $patient)
    <div class="li"><div class="avatar">{{ $patient->initials }}</div><div class="grow"><b>{{ $patient->name }}</b>
      <div class="small muted"><span class="mono">{{ $patient->code }}</span>@if ($patient->mobile) · {{ $patient->mobile }}@endif</div></div>
      @if ($patient->allergies)<span class="tag bad">Allergy: {{ $patient->allergies }}</span>@endif
      <a class="btn sm" href="{{ route('patients.show', $patient) }}">Open</a></div>
  @empty
    <div class="empty">{{ $search === '' ? 'No patients yet.' : 'No patients match your search.' }}</div>
  @endforelse
</div></section>
@if ($patients->hasPages())
  <div class="row between">
    @if ($patients->previousPageUrl())<a class="btn sm" href="{{ $patients->previousPageUrl() }}">← Previous</a>@else<span></span>@endif
    <span class="small muted">Page {{ $patients->currentPage() }} of {{ $patients->lastPage() }}</span>
    @if ($patients->nextPageUrl())<a class="btn sm" href="{{ $patients->nextPageUrl() }}">Next →</a>@else<span></span>@endif
  </div>
@endif
</x-layout>
