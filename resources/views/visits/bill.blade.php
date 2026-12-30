<x-paper title="Bill" :$visit :for-pdf="$forPdf ?? false">
  <div class="tbl-wrap"><table><tr><th>Item</th><th>Qty</th><th>Rate</th><th>Amount</th></tr>
    @foreach ($visit->items as $item)
      <tr><td>{{ $item->description }}</td><td>{{ $item->qty }}</td><td>@inr($item->rate)</td><td>@inr($item->qty * $item->rate)</td></tr>
    @endforeach</table></div>
  <div class="totals" style="max-width:260px;margin-top:12px"><div><span>Subtotal</span><span>@inr($visit->subtotal)</span></div>
    @if ($visit->discount > 0)<div><span>Discount</span><span>−@inr($visit->discount)</span></div>@endif
    <div class="grand"><span>Total</span><span>@inr($visit->total)</span></div>
    @foreach ($visit->payments as $payment)<div><span>{{ $payment->mode }}, {{ $payment->paid_on->format('j M Y') }}</span><span>@inr($payment->amount)</span></div>@endforeach
    <div><span>Balance due</span><span>@inr($visit->due())</span></div></div>
</x-paper>
