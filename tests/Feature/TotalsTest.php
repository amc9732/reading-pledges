<?php

use App\Models\Pledge;
use App\Models\ReadingLog;
use App\Models\Sponsor;
use App\Models\Student;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Inertia\Testing\AssertableInertia as Assert;

/**
 * One organizer with two students and two sponsors:
 *  - Ada reads 100 minutes; Bo reads 30 minutes.
 *  - Grandma pledges Ada 5¢/min capped at $3 (→ $3.00) and Bo 10¢/min uncapped (→ $3.00).
 *  - Uncle pledges Ada 2¢/min uncapped (→ $2.00).
 *
 * @return array{user: User, ada: Student, bo: Student, grandma: Sponsor, uncle: Sponsor}
 */
function readAThon(): array
{
    $user = User::factory()->create();
    $ada = Student::factory()->for($user)->create(['name' => 'Ada']);
    $bo = Student::factory()->for($user)->create(['name' => 'Bo']);
    $grandma = Sponsor::factory()->for($user)->create(['name' => 'Grandma']);
    $uncle = Sponsor::factory()->for($user)->create(['name' => 'Uncle']);

    ReadingLog::factory()->for($ada)->create(['minutes' => 60]);
    ReadingLog::factory()->for($ada)->create(['minutes' => 40]);
    ReadingLog::factory()->for($bo)->create(['minutes' => 30]);

    Pledge::factory()->for($ada)->for($grandma)->capped(300)->create(['cents_per_minute' => 5]);
    Pledge::factory()->for($bo)->for($grandma)->create(['cents_per_minute' => 10]);
    Pledge::factory()->for($ada)->for($uncle)->create(['cents_per_minute' => 2]);

    return compact('user', 'ada', 'bo', 'grandma', 'uncle');
}

test('students index shows minutes and amount raised per student', function () {
    ['user' => $user] = readAThon();

    $this->actingAs($user)->get(route('students.index'))
        ->assertInertia(fn (Assert $page) => $page
            ->where('students.0.name', 'Ada')
            ->where('students.0.minutes', 100)
            ->where('students.0.owed_cents', 500)
            ->where('students.1.name', 'Bo')
            ->where('students.1.minutes', 30)
            ->where('students.1.owed_cents', 300));
});

test('student page applies the cap per pledge', function () {
    ['user' => $user, 'ada' => $ada] = readAThon();

    $this->actingAs($user)->get(route('students.show', $ada))
        ->assertInertia(fn (Assert $page) => $page
            ->where('student.minutes', 100)
            ->where('student.owed_cents', 500)
            ->where('pledges.0.sponsor.name', 'Grandma')
            ->where('pledges.0.owed_cents', 300)
            ->where('pledges.1.sponsor.name', 'Uncle')
            ->where('pledges.1.owed_cents', 200));
});

test('sponsors index and page total what each sponsor owes', function () {
    ['user' => $user, 'grandma' => $grandma] = readAThon();

    $this->actingAs($user)->get(route('sponsors.index'))
        ->assertInertia(fn (Assert $page) => $page
            ->where('sponsors.0.name', 'Grandma')
            ->where('sponsors.0.pledges_count', 2)
            ->where('sponsors.0.owed_cents', 600)
            ->where('sponsors.1.name', 'Uncle')
            ->where('sponsors.1.owed_cents', 200));

    $this->actingAs($user)->get(route('sponsors.show', $grandma))
        ->assertInertia(fn (Assert $page) => $page
            ->where('sponsor.owed_cents', 600)
            ->where('pledges.0.student.name', 'Ada')
            ->where('pledges.0.minutes', 100)
            ->where('pledges.0.owed_cents', 300)
            ->where('pledges.1.student.name', 'Bo')
            ->where('pledges.1.owed_cents', 300));
});

test('dashboard summarizes the read-a-thon', function () {
    ['user' => $user] = readAThon();
    Pledge::factory()->create(['cents_per_minute' => 50]); // someone else's, must not count

    $this->actingAs($user)->get(route('dashboard'))
        ->assertInertia(fn (Assert $page) => $page
            ->component('Dashboard')
            ->where('stats.students', 2)
            ->where('stats.sponsors', 2)
            ->where('stats.minutes', 130)
            ->where('stats.cents_per_minute', 17)
            ->where('stats.owed_cents', 800)
            ->has('topReaders', 2)
            ->where('topReaders.0.name', 'Ada')
            ->where('topReaders.1.name', 'Bo'));
});

test('dashboard works with no data yet', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->get(route('dashboard'))
        ->assertInertia(fn (Assert $page) => $page
            ->where('stats.students', 0)
            ->where('stats.minutes', 0)
            ->where('stats.owed_cents', 0)
            ->has('topReaders', 0));
});

test('totals pages run a fixed number of queries however many students there are', function (string $route) {
    $user = User::factory()->create();
    $sponsor = Sponsor::factory()->for($user)->create();

    $addStudent = function () use ($user, $sponsor) {
        $student = Student::factory()->for($user)->create();
        ReadingLog::factory()->for($student)->create();
        Pledge::factory()->for($student)->for($sponsor)->create();
    };

    $countQueries = function () use ($user, $route) {
        DB::flushQueryLog();
        DB::enableQueryLog();
        $this->actingAs($user)->get(route($route, $route === 'sponsors.show' ? $user->sponsors()->first() : []))->assertOk();
        DB::disableQueryLog();

        return count(DB::getQueryLog());
    };

    $addStudent();
    $withOne = $countQueries();

    foreach (range(1, 5) as $i) {
        $addStudent();
    }

    expect($countQueries())->toBe($withOne);
})->with(['students.index', 'sponsors.index', 'sponsors.show', 'dashboard']);
