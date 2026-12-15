<?php

namespace App\Models;

use Database\Factories\StudentFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $user_id
 * @property string $name
 * @property string|null $grade
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property int|string|null $reading_logs_sum_minutes
 */
#[Fillable(['name', 'grade'])]
class Student extends Model
{
    /** @use HasFactory<StudentFactory> */
    use HasFactory;

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return HasMany<Pledge, $this>
     */
    public function pledges(): HasMany
    {
        return $this->hasMany(Pledge::class);
    }

    /**
     * @return HasMany<ReadingLog, $this>
     */
    public function readingLogs(): HasMany
    {
        return $this->hasMany(ReadingLog::class);
    }

    /**
     * Preload what totalMinutes() and totalOwedCents() need, so listing
     * many students runs a fixed number of queries.
     *
     * @param  Builder<Student>  $query
     */
    #[Scope]
    protected function withTotals(Builder $query): void
    {
        $query->withSum('readingLogs', 'minutes')->with('pledges');
    }

    /**
     * Total minutes read, using a preloaded withSum value when present.
     */
    public function totalMinutes(): int
    {
        if (array_key_exists('reading_logs_sum_minutes', $this->attributes)) {
            return (int) $this->reading_logs_sum_minutes;
        }

        return (int) $this->readingLogs()->sum('minutes');
    }

    /**
     * Total owed across all of this student's pledges, in cents.
     * Eager load pledges (and withSum minutes) when calling this in a loop.
     */
    public function totalOwedCents(): int
    {
        $minutes = $this->totalMinutes();

        return $this->pledges->sum(fn (Pledge $pledge) => $pledge->amountOwedCents($minutes));
    }
}
