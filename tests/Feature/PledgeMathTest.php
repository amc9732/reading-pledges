<?php

use App\Models\Pledge;
use App\Models\ReadingLog;
use App\Models\Sponsor;
use App\Models\Student;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

/*
 * Amount owed for an uncapped pledge = cents per minute × total minutes logged.
 * Each case logs the minutes across several reading logs, then checks that the
 * model and every page that shows money agree with the hand-calculated amount.
 */

test('an uncapped pledge owes rate × total minutes everywhere it is shown', function (int $rate, array $logs, int $expectedCents) {
    $user = User::factory()->create();
    $student = Student::factory()->for($user)->create();
    $sponsor = Sponsor::factory()->for($user)->create();
    $pledge = Pledge::factory()->for($student)->for($sponsor)->create(['cents_per_minute' => $rate]);

    foreach ($logs as $minutes) {
        ReadingLog::factory()->for($student)->create(['minutes' => $minutes]);
    }

    $totalMinutes = array_sum($logs);
    expect($expectedCents)->toBe($rate * $totalMinutes); // the case itself is consistent

    // Model
    expect($pledge->refresh()->owedCents())->toBe($expectedCents)
        ->and($student->totalOwedCents())->toBe($expectedCents)
        ->and($sponsor->totalOwedCents())->toBe($expectedCents);

    // Pages
    $this->actingAs($user);

    $this->get(route('students.show', $student))->assertInertia(fn (Assert $page) => $page
        ->where('student.minutes', $totalMinutes)
        ->where('student.owed_cents', $expectedCents)
        ->where('pledges.0.owed_cents', $expectedCents));

    $this->get(route('students.index'))->assertInertia(fn (Assert $page) => $page
        ->where('students.0.owed_cents', $expectedCents));

    $this->get(route('sponsors.show', $sponsor))->assertInertia(fn (Assert $page) => $page
        ->where('sponsor.owed_cents', $expectedCents)
        ->where('pledges.0.owed_cents', $expectedCents));

    $this->get(route('sponsors.index'))->assertInertia(fn (Assert $page) => $page
        ->where('sponsors.0.owed_cents', $expectedCents));

    $this->get(route('progress'))->assertInertia(fn (Assert $page) => $page
        ->where('students.0.raised_cents', $expectedCents)
        ->where('totals.raised_cents', $expectedCents));

    $this->get(route('dashboard'))->assertInertia(fn (Assert $page) => $page
        ->where('stats.owed_cents', $expectedCents));
})->with([
    '1¢ × 1 min' => [1, [1], 1],
    '5¢ × 30 min' => [5, [30], 150],
    '5¢ × (20 + 25 + 15) min' => [5, [20, 25, 15], 300],
    '10¢ × (45 + 60) min' => [10, [45, 60], 1050],
    '3¢ × (7 + 11 + 13) min' => [3, [7, 11, 13], 93],
    '25¢ × (90 + 120 + 30) min' => [25, [90, 120, 30], 6000],
    'big: 100¢ × 5 days of 1440 min' => [100, [1440, 1440, 1440, 1440, 1440], 720000],
    'no reading yet' => [7, [], 0],
]);

test('a student\'s total is the sum of rate × minutes over all their pledges', function () {
    $user = User::factory()->create();
    $student = Student::factory()->for($user)->create();
    ReadingLog::factory()->for($student)->create(['minutes' => 40]);
    ReadingLog::factory()->for($student)->create(['minutes' => 35]); // 75 minutes

    foreach ([2, 5, 10] as $rate) { // 150 + 375 + 750 = 1275
        Pledge::factory()->for($student)->for(Sponsor::factory()->for($user))->create(['cents_per_minute' => $rate]);
    }

    expect($student->totalOwedCents())->toBe((2 + 5 + 10) * 75)->toBe(1275);

    $this->actingAs($user)->get(route('students.show', $student))
        ->assertInertia(fn (Assert $page) => $page->where('student.owed_cents', 1275));
});

test('a sponsor\'s total uses each student\'s own minutes', function () {
    $user = User::factory()->create();
    $sponsor = Sponsor::factory()->for($user)->create();
    $ada = Student::factory()->for($user)->create();
    $bo = Student::factory()->for($user)->create();
    ReadingLog::factory()->for($ada)->create(['minutes' => 30]);
    ReadingLog::factory()->for($bo)->create(['minutes' => 80]);

    Pledge::factory()->for($ada)->for($sponsor)->create(['cents_per_minute' => 4]); // 4 × 30 = 120
    Pledge::factory()->for($bo)->for($sponsor)->create(['cents_per_minute' => 3]);  // 3 × 80 = 240

    expect($sponsor->totalOwedCents())->toBe(4 * 30 + 3 * 80)->toBe(360);

    $this->actingAs($user)->get(route('sponsors.show', $sponsor))
        ->assertInertia(fn (Assert $page) => $page->where('sponsor.owed_cents', 360));
});

test('minutes logged for one student never count toward another student\'s pledge', function () {
    $user = User::factory()->create();
    $sponsor = Sponsor::factory()->for($user)->create();
    $reader = Student::factory()->for($user)->create();
    $other = Student::factory()->for($user)->create();
    ReadingLog::factory()->for($reader)->create(['minutes' => 500]);

    $pledge = Pledge::factory()->for($other)->for($sponsor)->create(['cents_per_minute' => 10]);

    expect($pledge->owedCents())->toBe(0);
});
