<?php

namespace App\Models;

use Database\Factories\PledgeFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $student_id
 * @property int $sponsor_id
 * @property int $cents_per_minute
 * @property int|null $max_cents
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['student_id', 'sponsor_id', 'cents_per_minute', 'max_cents'])]
class Pledge extends Model
{
    /** @use HasFactory<PledgeFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'cents_per_minute' => 'integer',
            'max_cents' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<Student, $this>
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    /**
     * @return BelongsTo<Sponsor, $this>
     */
    public function sponsor(): BelongsTo
    {
        return $this->belongsTo(Sponsor::class);
    }

    /**
     * Amount owed in cents for the given minutes read, capped at max_cents when set.
     */
    public function amountOwedCents(int $minutes): int
    {
        $amount = max(0, $minutes) * $this->cents_per_minute;

        return $this->max_cents === null ? $amount : min($amount, $this->max_cents);
    }

    /**
     * Amount owed in cents for everything the student has read so far.
     */
    public function owedCents(): int
    {
        return $this->amountOwedCents($this->student->totalMinutes());
    }
}
