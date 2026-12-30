<x-paper title="Prescription" :$visit>
  @if ($visit->patient->allergies)<div class="pm"><b>Allergies: {{ $visit->patient->allergies }}</b></div>@endif
  <div class="pm pre">Diagnosis: {{ $visit->diagnosis }}</div>
  @if ($visit->prescriptionItems->isNotEmpty())
    <div class="rxs">℞</div>
    <table><tr><th>Medicine</th><th>Dose</th><th>Frequency</th><th>Duration</th></tr>
      @foreach ($visit->prescriptionItems as $item)
        <tr><td>{{ $item->medicine }}</td><td>{{ $item->dose }}</td><td>{{ $item->frequency }}</td><td>{{ $item->duration }}</td></tr>
      @endforeach</table>
  @endif
  @if ($visit->precautions)<p class="pre"><b>Instructions</b><br>{{ $visit->precautions }}</p>@endif
</x-paper>
