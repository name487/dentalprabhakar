@props(['current', 'interactive' => false])
<div class="stepper">
  @foreach ([['Registration', 'New or existing'], ['Payment & billing', 'Fee and receipt'], ['Consultation', 'Diagnosis, treatment'], ['Prescription', 'Medicines, precautions'], ['Review & save', 'Check everything'], ['Follow-up', 'Book next visit']] as [$heading, $hint])
    <button type="button" @class(['step', 'on' => $loop->iteration === $current, 'done' => $loop->iteration < $current]) @if ($interactive && $loop->iteration < 6) data-go="{{ $loop->iteration }}" @else disabled @endif>
      <span class="n">{{ $loop->iteration < $current ? '✓' : $loop->iteration }}</span><span><b>{{ $heading }}</b><small>{{ $hint }}</small></span></button>
  @endforeach
</div>
