<?php

use App\Models\Pledge;
use App\Models\ReadingLog;
use App\Models\Sponsor;
use App\Models\Student;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Inertia\Testing\AssertableInertia as Assert;

test('guests are redirected to login', function () {
    $this->get(route('progress'))->assertRedirect(route('login'));
});

test('progress lists the user\'s students by minutes with money raised and totals', function () {
    $user = User::factory()->create();
    $sponsor = Sponsor::factory()->for($user)->create();

    $ada = Student::factory()->for($user)->create(['name' => 'Ada', 'grade' => '4']);
    $bo = Student::factory()->for($user)->create(['name' => 'Bo']);
    Student::factory()->for($user)->create(['name' => 'Cy']); // no reading yet

    ReadingLog::factory()->for($ada)->create(['minutes' => 40]);
    ReadingLog::factory()->for($bo)->create(['minutes' => 100]);

    Pledge::factory()->for($ada)->for($sponsor)->create(['cents_per_minute' => 5]);            // 40 x 5 = $2.00
    Pledge::factory()->for($bo)->for($sponsor)->capped(300)->create(['cents_per_minute' => 5]); // 500 capped at $3.00

    Student::factory()->create(['name' => 'Someone Else']);

    $this->actingAs($user)->get(route('progress'))
        ->assertInertia(fn (Assert $page) => $page
            ->component('Progress')
            ->has('students', 3)
            ->where('students.0.name', 'Bo')
            ->where('students.0.rank', 1)
            ->where('students.0.minutes', 100)
            ->where('students.0.raised_cents', 300)
            ->where('students.1.name', 'Ada')
            ->where('students.1.grade', '4')
            ->where('students.1.raised_cents', 200)
            ->where('students.2.name', 'Cy')
            ->where('students.2.minutes', 0)
            ->where('students.2.raised_cents', 0)
            ->where('totals.minutes', 140)
            ->where('totals.raised_cents', 500));
});

test('students with the same minutes share a rank', function () {
    $user = User::factory()->create();
    foreach (['Ann' => 50, 'Ben' => 50, 'Cal' => 20] as $name => $minutes) {
        ReadingLog::factory()
            ->for(Student::factory()->for($user)->create(['name' => $name]))
            ->create(['minutes' => $minutes]);
    }

    $this->actingAs($user)->get(route('progress'))
        ->assertInertia(fn (Assert $page) => $page
            ->where('students.0.name', 'Ann')->where('students.0.rank', 1)
            ->where('students.1.name', 'Ben')->where('students.1.rank', 1)
            ->where('students.2.name', 'Cal')->where('students.2.rank', 3));
});

test('progress works with no students', function () {
    $this->actingAs(User::factory()->create())->get(route('progress'))
        ->assertInertia(fn (Assert $page) => $page
            ->has('students', 0)
            ->where('totals.minutes', 0)
            ->where('totals.raised_cents', 0));
});

test('progress runs a fixed number of queries however many students there are', function () {
    $user = User::factory()->create();
    $sponsor = Sponsor::factory()->for($user)->create();
    $addStudent = function () use ($user, $sponsor) {
        $student = Student::factory()->for($user)->create();
        ReadingLog::factory()->for($student)->create();
        Pledge::factory()->for($student)->for($sponsor)->create();
    };
    $countQueries = function () use ($user) {
        DB::flushQueryLog();
        DB::enableQueryLog();
        $this->actingAs($user)->get(route('progress'))->assertOk();
        DB::disableQueryLog();

        return count(DB::getQueryLog());
    };

    $addStudent();
    $withOne = $countQueries();
    foreach (range(1, 5) as $i) {
        $addStudent();
    }

    expect($countQueries())->toBe($withOne);
});
