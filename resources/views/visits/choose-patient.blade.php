<x-layout title="New visit" active="visits.create">
<div><div class="label">Patient visit</div><h1>New visit</h1></div>
<x-visit-steps :current="1" />
<section class="panel stack"><div><h2>Is this an existing patient?</h2><p class="muted small">Returning patients keep their code and all past records.</p></div>
  <div class="decision"><a class="on" href="{{ route('visits.create') }}"><b>Yes, existing patient</b><span class="small muted">Find by code, name or mobile</span></a>
    <a href="{{ route('patients.create', ['visit' => 1]) }}"><b>No, new patient</b><span class="small muted">Register and get a code</span></a></div>
  <form class="row" method="get" role="search">
    <input style="flex:1" type="search" name="q" value="{{ $search }}" placeholder="PAT-…, name or mobile" aria-label="Search patients" autofocus><button class="btn">Search</button></form>
  <div class="results">
    @forelse ($patients as $patient)
      <a class="res" href="{{ route('visits.create', ['patient' => $patient->id]) }}"><span class="avatar">{{ $patient->initials }}</span><span class="grow"><b>{{ $patient->name }}</b><br><span class="small muted"><span class="mono">{{ $patient->code }}</span>@if ($patient->mobile) · {{ $patient->mobile }}@endif</span></span></a>
    @empty
      <div class="empty">No patient matches your search.</div>
    @endforelse
  </div></section>
</x-layout>
