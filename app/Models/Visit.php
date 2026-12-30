<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Carbon;

#[Fillable(['patient_id', 'user_id', 'visited_on', 'visit_time', 'vitals', 'complaint', 'findings', 'teeth', 'diagnosis', 'treatment_done', 'plan', 'instructions', 'precautions', 'subtotal', 'discount', 'total'])]
class Visit extends Model
{
    /** FDI tooth numbers, in the order the chart shows them. */
    public const UPPER_TEETH = [18, 17, 16, 15, 14, 13, 12, 11, 21, 22, 23, 24, 25, 26, 27, 28];

    public const LOWER_TEETH = [48, 47, 46, 45, 44, 43, 42, 41, 31, 32, 33, 34, 35, 36, 37, 38];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'visited_on' => 'date',
            'teeth' => 'array',
            'vitals' => 'array',
            'instructions' => 'array',
            'subtotal' => 'integer',
            'discount' => 'integer',
            'total' => 'integer',
        ];
    }

    /** @return BelongsTo<Patient, $this> */
    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class)->withTrashed();
    }

    /** @return HasMany<VisitItem, $this> */
    public function items(): HasMany
    {
        return $this->hasMany(VisitItem::class);
    }

    /** @return HasMany<PrescriptionItem, $this> */
    public function prescriptionItems(): HasMany
    {
        return $this->hasMany(PrescriptionItem::class);
    }

    /** @return HasMany<Payment, $this> */
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    /** @return HasOne<Appointment, $this> */
    public function followUp(): HasOne
    {
        return $this->hasOne(Appointment::class)->where('type', Appointment::FOLLOW_UP);
    }

    public function billNumber(): string
    {
        return 'BILL-'.str_pad((string) $this->id, 5, '0', STR_PAD_LEFT);
    }

    public function timeLabel(): string
    {
        return $this->visit_time === null ? '—' : Carbon::parse($this->visit_time)->format('g:i A');
    }

    public function paid(): int
    {
        return (int) $this->payments->sum('amount');
    }

    public function due(): int
    {
        return $this->total - $this->paid();
    }
}
