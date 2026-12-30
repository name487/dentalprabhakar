@props(['vitals' => [], 'hints' => []])
<div class="fgrid">
  @foreach (['bp' => ['Blood pressure', '120/80'], 'pulse' => ['Pulse (bpm)', '72'], 'temp' => ['Temp (°F)', '98.6'], 'sugar' => ['Blood sugar (mg/dL)', 'Random'], 'weight' => ['Weight (kg)', ''], 'height' => ['Height (cm)', '']] as $key => [$label, $placeholder])
    @if ($key === 'bp')
      <x-field :$label name="vitals[bp]" :value="$vitals['bp'] ?? null" :placeholder="$hints['bp'] ?? $placeholder" pattern="\d{2,3}\s*/\s*\d{2,3}" title="Like 120/80" />
    @else
      <x-field :$label name="vitals[{{ $key }}]" :value="$vitals[$key] ?? null" :placeholder="$hints[$key] ?? $placeholder" type="number" step="any" min="0" />
    @endif
  @endforeach
</div>
