@php($patient = $visit->patient)
<x-layout title="Follow-up" active="visits.create">
<div><div class="label">Patient visit</div><h1>{{ $patient->name }} <span class="mono muted" style="font-size:.9rem">{{ $patient->code }}</span></h1></div>
<x-visit-steps :current="$isFinished ? 7 : 6" />
@if ($isFinished)
  <section class="panel stack" style="align-items:flex-start"><div class="done-ill">✓</div><h2>Visit complete for {{ $patient->name }}</h2>
    <dl class="kv"><dt>Bill</dt><dd><span class="mono">{{ $visit->billNumber() }}</span> · @inr($visit->total)@if ($visit->due() > 0) <span class="tag warn">Due @inr($visit->due())</span>@endif</dd>
      <dt>Follow-up</dt><dd>@if ($visit->followUp){{ $visit->followUp->starts_at->format('j M Y, g:i A') }} · {{ $visit->followUp->treatment }}@else Not needed @endif</dd></dl>
    <div class="row"><a class="btn primary" href="{{ route('visits.create') }}">Start next patient</a>
      <a class="btn" href="{{ route('patients.show', $patient) }}">Open patient file</a>
      <a class="btn" href="{{ route('visits.download', [$visit, 'prescription']) }}">Download prescription</a>
      <a class="btn" href="{{ route('visits.download', [$visit, 'bill']) }}">Download bill</a>
      @if ($visit->followUp)<a class="btn" href="{{ route('calendar', ['date' => $visit->followUp->starts_at->toDateString()]) }}">Open in calendar</a>@endif</div></section>
@else
  <section class="panel stack"><div class="row between"><h2>Follow-up needed?</h2><div class="row"><a class="btn sm" href="{{ route('visits.download', [$visit, 'prescription']) }}">Download prescription</a><a class="btn sm" href="{{ route('visits.download', [$visit, 'bill']) }}">Download bill</a></div></div>
    <form class="stack" method="post" action="{{ route('visits.follow-up.store', $visit) }}">@csrf
      <div class="fgrid"><x-field label="Follow-up date" name="date" id="follow-up-date" type="date" min="{{ today()->toDateString() }}" :value="today()->addDays(config('clinic.follow_up_days'))->toDateString()" required />
        <x-field label="Time" name="time" type="time" :value="config('clinic.follow_up_time')" required /></div>
      <div class="small muted" id="booked-count" data-booked="{{ $bookedByDay->toJson(JSON_FORCE_OBJECT) }}"></div>
      <x-treatment-picker :$treatments />
      <x-field label="Reason / notes" name="reason" placeholder="e.g. Review healing after extraction" />
      <div class="row end"><a class="btn" href="{{ route('visits.follow-up', ['visit' => $visit, 'done' => 1]) }}">No, finish visit</a><button class="btn primary">Book follow-up</button></div></form></section>
  <script>
    (() => {
      const date = document.getElementById('follow-up-date');
      const note = document.getElementById('booked-count');
      const booked = JSON.parse(note.dataset.booked);
      const refresh = () => { note.textContent = `Appointments already booked that day: ${booked[date.value] ?? 0}`; };
      date.addEventListener('input', refresh);
      refresh();
    })();
  </script>
@endif
</x-layout>
