<x-layout title="Patients" active="patients.index">
<div class="row between"><div><div class="label">Records</div><h1>Patients <span class="muted" style="font-size:.95rem;font-weight:400">{{ $patients->total() }} {{ $search === '' ? 'registered' : 'found' }}</span></h1></div>
  <a class="btn primary" href="{{ route('patients.create') }}">Register new patient</a></div>
<form class="row" method="get" role="search">
  <input style="flex:1;max-width:480px" type="search" name="q" placeholder="Search by patient code, name or mobile" aria-label="Search patients" value="{{ $search }}">
  <button class="btn">Search</button></form>
<section class="panel patients-panel">
  @if ($patients->isEmpty())
    <div class="empty">{{ $search === '' ? 'No patients registered yet.' : 'No patient matches your search.' }}</div>
  @else
    <div class="tbl-wrap"><table class="patients-table"><tr><th>Patient</th><th>Mobile</th><th>Alerts</th><th></th></tr>
      @foreach ($patients as $patient)
        @php($counts = [['bad', count($patient->knownAllergies()), 'allergy'], ['warn', count($patient->conditions ?? []), 'condition'], ['acc', count($patient->knownSensitivities()), 'sensitivity']])
        <tr><td><a class="patient-cell" href="{{ route('patients.show', $patient) }}"><span class="avatar">{{ $patient->initials }}</span><span class="patient-cell-text"><b>{{ $patient->name }}</b><span class="mono muted">{{ $patient->code }}</span></span></a></td>
          <td>{{ $patient->mobile ?? '—' }}</td>
          <td><div class="chips">@foreach ($counts as [$tone, $count, $word])@if ($count)<span class="tag {{ $tone }}">{{ $count }} {{ Str::plural($word, $count) }}</span>@endif @endforeach</div></td>
          <td><a class="btn sm" href="{{ route('patients.show', $patient) }}">Open</a></td></tr>
      @endforeach</table></div>
    <x-pager :items="$patients" />
  @endif
</section>
</x-layout>
