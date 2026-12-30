<?php

namespace App\Models;

use Database\Factories\PatientFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['name', 'age', 'age_recorded_on', 'gender', 'mobile', 'address', 'conditions', 'current_medicines', 'vitals', 'sensitivities', 'sensitivity_note', 'allergies', 'allergy_note'])]
class Patient extends Model
{
    /** @use HasFactory<PatientFactory> */
    use HasFactory, SoftDeletes;

    public const GENDERS = ['Female', 'Male', 'Other'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'age' => 'integer',
            'age_recorded_on' => 'date',
            'conditions' => 'array',
            'vitals' => 'array',
            'sensitivities' => 'array',
            'allergies' => 'array',
        ];
    }

    /** @return HasMany<Appointment, $this> */
    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }

    /** @return HasMany<Visit, $this> */
    public function visits(): HasMany
    {
        return $this->hasMany(Visit::class);
    }

    /** @return Attribute<string, never> */
    protected function code(): Attribute
    {
        return Attribute::get(fn (): string => 'PAT-P'.str_pad((string) $this->id, 3, '0', STR_PAD_LEFT));
    }

    /**
     * The recorded age, moved forward by the years since it was recorded.
     *
     * @return Attribute<int, never>
     */
    protected function currentAge(): Attribute
    {
        return Attribute::get(fn (): int => $this->age + (int) $this->age_recorded_on->diffInYears(today()));
    }

    /** @return Attribute<string, never> */
    protected function initials(): Attribute
    {
        return Attribute::get(fn (): string => collect(explode(' ', $this->name))
            ->filter()->take(2)->map(fn (string $word): string => mb_strtoupper(mb_substr($word, 0, 1)))->implode(''));
    }

    /**
     * @return list<string>
     */
    public function knownAllergies(): array
    {
        return array_values(array_filter(
            [...array_diff($this->allergies ?? [], ['None known']), $this->allergy_note],
        ));
    }

    /**
     * @return list<string>
     */
    public function knownSensitivities(): array
    {
        return array_values(array_diff($this->sensitivities ?? [], ['None']));
    }

    /**
     * @param  array<string, string|int|float|null>|null  $vitals
     */
    public static function describeVitals(?array $vitals): string
    {
        $formats = ['bp' => 'BP %s', 'pulse' => 'Pulse %s', 'temp' => '%s°F', 'sugar' => 'Sugar %s', 'weight' => '%s kg', 'height' => 'Height %s cm'];

        return collect($formats)
            ->filter(fn (string $format, string $key): bool => filled($vitals[$key] ?? null))
            ->map(fn (string $format, string $key): string => sprintf($format, $vitals[$key]))
            ->implode(' · ') ?: '—';
    }

    /**
     * @param  Builder<Patient>  $query
     */
    public function scopeSearch(Builder $query, string $term): void
    {
        $like = '%'.addcslashes($term, '%_\\').'%';

        $query->where(function (Builder $query) use ($term, $like): void {
            $query->where('name', 'like', $like)->orWhere('mobile', 'like', $like);

            if (preg_match('/^PAT-?P?0*(\d+)$/i', $term, $match)) {
                $query->orWhere('id', $match[1]);
            }
        });
    }
}
