<?php

use App\Models\Pledge;
use App\Models\ReadingLog;
use App\Models\Student;
use App\Models\User;

test('pledge factory gives student and sponsor the same owner', function () {
    $pledge = Pledge::factory()->create();

    expect($pledge->sponsor->user_id)->toBe($pledge->student->user_id);
});

test('a student totals their reading minutes', function () {
    $student = Student::factory()->create();
    ReadingLog::factory()->for($student)->create(['minutes' => 30]);
    ReadingLog::factory()->for($student)->create(['minutes' => 45]);

    expect($student->totalMinutes())->toBe(75);
    expect(Student::withSum('readingLogs', 'minutes')->find($student->id)?->totalMinutes())->toBe(75);
});

test('deleting a user removes their students, sponsors, pledges and logs', function () {
    $pledge = Pledge::factory()->create();
    ReadingLog::factory()->for($pledge->student)->create();

    $pledge->student->user->delete();

    expect(Student::count())->toBe(0)
        ->and(Pledge::count())->toBe(0)
        ->and(ReadingLog::count())->toBe(0);
    expect(User::count())->toBe(0);
});
