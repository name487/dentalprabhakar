<x-paper title="Prescription" :$visit :for-pdf="$forPdf ?? false">
  @if ($visit->patient->knownAllergies())<div class="pm" style="color:#B0281F"><b>Allergies: {{ implode(', ', $visit->patient->knownAllergies()) }}</b></div>@endif
  @foreach (['Complaint' => $visit->complaint, 'Teeth' => implode(', ', $visit->teeth ?? []), 'Diagnosis' => $visit->diagnosis, 'Treatment done' => $visit->treatment_done, 'Plan' => $visit->plan] as $label => $text)
    @if ($text)<div class="pre"><b>{{ $label }}:</b> {{ $text }}</div>@endif
  @endforeach
  <div class="rxs">℞</div>
  @if ($visit->prescriptionItems->isEmpty())
    <div>No medicines prescribed.</div>
  @else
    <div class="tbl-wrap"><table><tr><th>#</th><th>Medicine</th><th>Dose</th><th>Frequency</th><th>Duration</th><th>When</th></tr>
      @foreach ($visit->prescriptionItems as $item)
        <tr><td>{{ $loop->iteration }}</td><td><b>{{ $item->medicine }}</b></td><td>{{ $item->dose }}</td><td>{{ $item->frequency }}</td><td>{{ $item->duration }}</td><td>{{ $item->timing }}</td></tr>
      @endforeach</table></div>
  @endif
  @if ($visit->instructions || $visit->precautions)
    <div style="margin-top:14px"><b>Instructions</b><ul>@foreach (array_filter([...$visit->instructions ?? [], $visit->precautions]) as $instruction)<li class="pre">{{ $instruction }}</li>@endforeach</ul></div>
  @endif
  @if ($visit->followUp)<div><b>Next visit:</b> {{ $visit->followUp->starts_at->format('j M Y, g:i A') }} · {{ $visit->followUp->treatment }}</div>@endif
</x-paper>
