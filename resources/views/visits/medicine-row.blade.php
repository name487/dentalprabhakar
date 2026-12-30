<tr data-medicine>
  @foreach (['medicine', 'dose', 'frequency', 'duration'] as $column)
    <td><input name="medicines[{{ $index }}][{{ $column }}]" aria-label="{{ ucfirst($column) }}" value="{{ $medicine[$column] ?? '' }}" maxlength="255" @required($column === 'medicine')></td>
  @endforeach
  <td><button type="button" class="btn sm ghost danger" aria-label="Remove medicine" data-remove>✕</button></td></tr>
