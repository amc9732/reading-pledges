<?php

namespace Database\Seeders;

use App\Models\Pledge;
use App\Models\ReadingLog;
use App\Models\Sponsor;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database with a demo read-a-thon.
     * Log in as test@example.com / password.
     */
    public function run(): void
    {
        $user = User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        $students = collect([
            ['name' => 'Ada Lovelace', 'grade' => '4'],
            ['name' => 'Benny Ortiz', 'grade' => '3'],
            ['name' => 'Chloe Nguyen', 'grade' => '5'],
            ['name' => 'Dev Patel', 'grade' => '2'],
            ['name' => 'Ella Brooks', 'grade' => '4'],
        ])->map(fn (array $attributes) => Student::factory()->for($user)->create($attributes));

        $sponsors = collect([
            ['name' => 'Grandma Jo', 'email' => 'jo@example.com'],
            ['name' => 'Uncle Ray', 'email' => 'ray@example.com'],
            ['name' => 'Corner Bakery', 'email' => 'hello@example.com'],
            ['name' => 'Ms. Alvarez', 'email' => null],
        ])->map(fn (array $attributes) => Sponsor::factory()->for($user)->create($attributes));

        // [student index, sponsor index, cents per minute, cap in cents or null]
        $pledges = [
            [0, 0, 5, 2000],
            [0, 1, 2, null],
            [1, 0, 5, 2000],
            [1, 2, 10, 1500],
            [2, 2, 10, 1500],
            [2, 3, 3, null],
            [3, 1, 4, null],
            [4, 3, 1, 500],
        ];

        foreach ($pledges as [$student, $sponsor, $rate, $cap]) {
            Pledge::factory()
                ->for($students[$student])
                ->for($sponsors[$sponsor])
                ->create(['cents_per_minute' => $rate, 'max_cents' => $cap]);
        }

        // About 20 logs over the last two weeks; Ella has none yet.
        foreach ($students->take(4) as $student) {
            foreach (range(1, 5) as $daysAgo) {
                ReadingLog::factory()->for($student)->create([
                    'read_on' => today()->subDays($daysAgo * 2)->toDateString(),
                    'minutes' => fake()->numberBetween(15, 60),
                ]);
            }
        }
    }
}
