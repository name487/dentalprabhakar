<?php

namespace App\Http\Requests;

use App\Models\Patient;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PatientRequest extends FormRequest
{
    private const LISTS = ['conditions', 'sensitivities', 'allergies'];

    /**
     * An emptied list sends nothing, so treat a missing list as an empty one.
     */
    protected function prepareForValidation(): void
    {
        foreach (self::LISTS as $list) {
            $this->mergeIfMissing([$list => []]);
        }
    }

    /**
     * @return array<string, array<mixed>>
     */
    public function rules(): array
    {
        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'age' => ['required', 'integer', 'between:0,150'],
            'gender' => ['required', Rule::in(Patient::GENDERS)],
            'mobile' => ['nullable', 'string', 'max:20', 'regex:/^[0-9+\-\s]+$/'],
            'address' => ['nullable', 'string', 'max:255'],
            'current_medicines' => ['nullable', 'string', 'max:255'],
            'sensitivity_note' => ['nullable', 'string', 'max:255'],
            'allergy_note' => ['nullable', 'string', 'max:255'],
            ...self::vitalsRules(),
        ];

        foreach (self::LISTS as $list) {
            $rules[$list] = ['array', 'max:30'];
            $rules[$list.'.*'] = ['required', 'string', 'max:80', 'distinct'];
        }

        return $rules;
    }

    /**
     * @return array<string, array<int, string>>
     */
    public static function vitalsRules(): array
    {
        return [
            'vitals' => ['nullable', 'array:bp,pulse,temp,sugar,weight,height'],
            'vitals.bp' => ['nullable', 'string', 'regex:/^\d{2,3}\s*\/\s*\d{2,3}$/'],
            'vitals.pulse' => ['nullable', 'numeric', 'between:0,400'],
            'vitals.temp' => ['nullable', 'numeric', 'between:50,120'],
            'vitals.sugar' => ['nullable', 'numeric', 'between:0,2000'],
            'vitals.weight' => ['nullable', 'numeric', 'between:0,500'],
            'vitals.height' => ['nullable', 'numeric', 'between:0,300'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function vitalsAttributes(): array
    {
        return [
            'vitals.bp' => 'blood pressure', 'vitals.pulse' => 'pulse', 'vitals.temp' => 'temperature (°F)',
            'vitals.sugar' => 'blood sugar', 'vitals.weight' => 'weight', 'vitals.height' => 'height',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return self::vitalsAttributes();
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return ['vitals.bp.regex' => 'Enter the blood pressure like 120/80.'];
    }
}
