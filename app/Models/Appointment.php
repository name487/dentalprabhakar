<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['patient_id', 'starts_at', 'treatment', 'reason', 'status', 'type', 'visit_id'])]
class Appointment extends Model
{
    public const SCHEDULED = 'Scheduled';

    public const COMPLETED = 'Completed';

    public const CANCELLED = 'Cancelled';

    public const BOOKING = 'booking';

    public const FOLLOW_UP = 'followup';

    /** Values double as CSS class suffixes in styles.css. */
    public const STATUSES = [self::SCHEDULED, self::COMPLETED, self::CANCELLED, 'No_show'];

    /** @var array<string, mixed> */
    protected $attributes = ['status' => self::SCHEDULED, 'type' => self::BOOKING];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['starts_at' => 'datetime'];
    }

    /** @return BelongsTo<Patient, $this> */
    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class)->withTrashed();
    }

    public function isFollowUp(): bool
    {
        return $this->type === self::FOLLOW_UP;
    }

    public function statusLabel(): string
    {
        return str_replace('_', '-', $this->status);
    }

    public function statusTag(): string
    {
        return match ($this->status) {
            self::SCHEDULED => 'acc',
            self::COMPLETED => 'good',
            self::CANCELLED => 'idle',
            default => 'bad',
        };
    }
}
