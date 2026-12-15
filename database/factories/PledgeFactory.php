<?php

namespace Database\Factories;

use App\Models\Pledge;
use App\Models\Sponsor;
use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Pledge>
 */
class PledgeFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'student_id' => Student::factory(),
            'sponsor_id' => fn (array $attributes) => Sponsor::factory()->create([
                'user_id' => Student::query()->whereKey($attributes['student_id'])->value('user_id'),
            ])->id,
            'cents_per_minute' => fake()->numberBetween(1, 25),
            'max_cents' => null,
        ];
    }

    /**
     * Cap the pledge at the given number of cents.
     */
    public function capped(int $maxCents): static
    {
        return $this->state(fn () => ['max_cents' => $maxCents]);
    }
}
