<?php

namespace App\Http\Requests;

use App\Models\Payment;
use App\Models\Visit;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class VisitRequest extends FormRequest
{
    public const PAY_LATER = 'Pay later';

    /**
     * @return array<string, array<mixed>>
     */
    public function rules(): array
    {
        return [
            'patient_id' => ['required', 'integer', Rule::exists('patients', 'id')->withoutTrashed()],
            'appointment_id' => ['nullable', 'integer'],
            'items' => ['required', 'array', 'between:1,50'],
            'items.*.description' => ['required', 'string', 'max:255'],
            'items.*.qty' => ['required', 'integer', 'between:1,100'],
            'items.*.rate' => ['required', 'integer', 'between:0,1000000'],
            'discount' => ['nullable', 'integer', 'min:0'],
            'paid' => ['nullable', 'integer', 'min:0'],
            'mode' => ['required', Rule::in([...Payment::MODES, self::PAY_LATER])],
            ...PatientRequest::vitalsRules(),
            'complaint' => ['nullable', 'string', 'max:5000'],
            'findings' => ['nullable', 'string', 'max:5000'],
            'plan' => ['nullable', 'string', 'max:5000'],
            'teeth' => ['nullable', 'array'],
            'teeth.*' => ['integer', 'distinct', Rule::in([...Visit::UPPER_TEETH, ...Visit::LOWER_TEETH])],
            'diagnosis' => ['required', 'string', 'max:5000'],
            'treatment_done' => ['nullable', 'string', 'max:5000'],
            'medicines' => ['nullable', 'array', 'max:50'],
            'medicines.*.medicine' => ['required', 'string', 'max:255'],
            'medicines.*.dose' => ['nullable', 'string', 'max:255'],
            'medicines.*.frequency' => ['nullable', 'string', 'max:255'],
            'medicines.*.duration' => ['nullable', 'string', 'max:255'],
            'medicines.*.timing' => ['nullable', 'string', 'max:255'],
            'instructions' => ['nullable', 'array', 'max:30'],
            'instructions.*' => ['required', 'string', 'max:255', 'distinct'],
            'precautions' => ['nullable', 'string', 'max:5000'],
        ];
    }

    /**
     * @return array<int, Closure>
     */
    public function after(): array
    {
        return [function (Validator $validator): void {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            if ($this->discount() > $this->subtotal()) {
                $validator->errors()->add('discount', 'The discount cannot be more than the subtotal.');
            } elseif ($this->paid() > $this->total()) {
                $validator->errors()->add('paid', 'The amount paid cannot be more than the total.');
            } elseif ($this->input('mode') === self::PAY_LATER && $this->integer('paid') > 0) {
                $validator->errors()->add('mode', 'Choose how the amount was paid, or leave it blank to pay later.');
            }
        }];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'patient_id' => 'patient',
            'items.*.description' => 'item name',
            'items.*.qty' => 'item quantity',
            'items.*.rate' => 'item rate',
            'medicines.*.medicine' => 'medicine name',
            'paid' => 'amount paid',
            ...PatientRequest::vitalsAttributes(),
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return ['vitals.bp.regex' => 'Enter the blood pressure like 120/80.'];
    }

    public function subtotal(): int
    {
        return (int) collect($this->input('items'))->sum(fn (array $item): int => (int) $item['qty'] * (int) $item['rate']);
    }

    public function discount(): int
    {
        return $this->integer('discount');
    }

    public function total(): int
    {
        return $this->subtotal() - $this->discount();
    }

    /**
     * A blank amount means the bill was paid in full, unless it is to be paid later.
     */
    public function paid(): int
    {
        if ($this->filled('paid')) {
            return $this->integer('paid');
        }

        return $this->input('mode') === self::PAY_LATER ? 0 : $this->total();
    }
}
