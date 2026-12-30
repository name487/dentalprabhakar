<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Visit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class PaymentController extends Controller
{
    public function store(Request $request, Visit $visit): RedirectResponse
    {
        $data = $request->validate([
            'amount' => ['required', 'integer', 'min:1'],
            'mode' => ['required', Rule::in(Payment::MODES)],
        ]);

        DB::transaction(function () use ($visit, $data): void {
            $lockedVisit = Visit::lockForUpdate()->findOrFail($visit->id);

            if ($data['amount'] > $lockedVisit->due()) {
                throw ValidationException::withMessages(['amount' => 'The payment cannot be more than the balance due.']);
            }

            $lockedVisit->payments()->create([...$data, 'paid_on' => today()]);
        });

        return redirect()->route('patients.show', $visit->patient_id)->with('status', 'Payment recorded.');
    }
}
