<tr data-medicine>
  @foreach (['medicine' => null, 'dose' => null, 'frequency' => 'frequencies', 'duration' => 'durations', 'timing' => 'timings'] as $column => $list)
    <td><input name="medicines[{{ $index }}][{{ $column }}]" aria-label="{{ ucfirst($column) }}" value="{{ $medicine[$column] ?? '' }}" maxlength="255" autocomplete="off" @if ($list) list="{{ $list }}" @endif @required($column === 'medicine')>
      @if ($column === 'medicine')<span class="tag bad" data-allergy hidden></span>@endif</td>
  @endforeach
  <td><button type="button" class="btn sm ghost danger" aria-label="Remove medicine" data-remove>✕</button></td></tr>
