<tr data-item>
  <td><input name="items[{{ $index }}][description]" aria-label="Item" list="treatments" autocomplete="off" value="{{ $item['description'] ?? '' }}" maxlength="255" required></td>
  <td><input name="items[{{ $index }}][qty]" aria-label="Quantity" type="number" min="1" max="100" value="{{ $item['qty'] ?? 1 }}" required data-qty></td>
  <td><input name="items[{{ $index }}][rate]" aria-label="Rate in rupees" type="number" min="0" max="1000000" value="{{ $item['rate'] ?? 0 }}" required data-rate></td>
  <td data-amount></td>
  <td><button type="button" class="btn sm ghost danger" aria-label="Remove item" data-remove>✕</button></td></tr>
