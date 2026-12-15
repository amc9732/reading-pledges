<?php

namespace Database\Factories;

use App\Models\ReadingLog;
use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ReadingLog>
 */
class ReadingLogFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'student_id' => Student::factory(),
            'read_on' => fake()->dateTimeBetween('-30 days', 'today')->format('Y-m-d'),
            'minutes' => fake()->numberBetween(10, 60),
            'note' => null,
        ];
    }
}
