<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'price', 'is_active', 'sort_order'])]
class Treatment extends Model
{
    /** @var array<string, mixed> */
    protected $attributes = ['is_active' => true];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['price' => 'integer', 'is_active' => 'boolean', 'sort_order' => 'integer'];
    }

    /**
     * @param  Builder<Treatment>  $query
     */
    public function scopeInOrder(Builder $query): void
    {
        $query->orderByRaw('sort_order is null')->orderBy('sort_order')->orderBy('name');
    }

    /**
     * Validation rules for the treatment picker, which can also add a new treatment.
     *
     * @return array<string, array<int, string>>
     */
    public static function pickerRules(): array
    {
        return [
            'treatment' => ['nullable', 'required_without:new_treatment', 'string', 'max:255'],
            'new_treatment' => ['nullable', 'string', 'max:255'],
            'new_treatment_price' => ['nullable', 'integer', 'between:0,1000000'],
        ];
    }

    /**
     * The picked treatment name, adding a new treatment to the catalog when one was typed.
     *
     * @param  array<string, mixed>  $data
     */
    public static function pickedName(array $data): string
    {
        if (blank($data['new_treatment'] ?? null)) {
            return $data['treatment'];
        }

        return self::firstOrCreate(['name' => $data['new_treatment']], ['price' => $data['new_treatment_price'] ?? null])->name;
    }
}
