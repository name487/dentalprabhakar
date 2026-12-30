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

#[Fillable(['name', 'age', 'age_recorded_on', 'gender', 'mobile', 'address', 'conditions', 'allergies'])]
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
        return ['age' => 'integer', 'age_recorded_on' => 'date'];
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
