<?php

use App\Models\ReadingLog;
use App\Models\Student;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

test('guests are redirected to login', function () {
    $this->get(route('reading-logs.create'))->assertRedirect(route('login'));
});

test('create page offers only the user\'s students, prefilled with today', function () {
    $student = Student::factory()->create();
    Student::factory()->create();

    $this->actingAs($student->user)
        ->get(route('reading-logs.create', ['student' => $student->id]))
        ->assertInertia(fn (Assert $page) => $page
            ->component('reading-logs/Create')
            ->has('students', 1)
            ->where('defaults.student_id', $student->id)
            ->where('defaults.read_on', today()->toDateString()));
});

test('reading can be logged', function () {
    $student = Student::factory()->create();

    $this->actingAs($student->user)
        ->post(route('reading-logs.store'), [
            'student_id' => $student->id,
            'read_on' => today()->toDateString(),
            'minutes' => 35,
            'note' => 'Matilda',
        ])
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('students.show', $student));

    $log = ReadingLog::sole();
    expect($log->minutes)->toBe(35)
        ->and($log->read_on->toDateString())->toBe(today()->toDateString())
        ->and($log->note)->toBe('Matilda');
});

test('reading logs are validated', function (array $input, string $field) {
    $student = Student::factory()->create();

    $this->actingAs($student->user)
        ->post(route('reading-logs.store'), [
            'student_id' => $student->id,
            'read_on' => today()->toDateString(),
            'minutes' => 30,
            ...$input,
        ])
        ->assertSessionHasErrors($field);

    expect(ReadingLog::count())->toBe(0);
})->with([
    'zero minutes' => [['minutes' => 0], 'minutes'],
    'more than a day' => [['minutes' => 1441], 'minutes'],
    'fractional minutes' => [['minutes' => 12.5], 'minutes'],
    'future date' => [['read_on' => now()->addDay()->toDateString()], 'read_on'],
    'missing date' => [['read_on' => ''], 'read_on'],
]);

test('reading cannot be logged for another user\'s student', function () {
    $user = User::factory()->create();
    $foreign = Student::factory()->create();

    $this->actingAs($user)
        ->post(route('reading-logs.store'), [
            'student_id' => $foreign->id,
            'read_on' => today()->toDateString(),
            'minutes' => 30,
        ])
        ->assertSessionHasErrors('student_id');

    expect(ReadingLog::count())->toBe(0);
});

test('a reading log can be edited and deleted', function () {
    $log = ReadingLog::factory()->create(['minutes' => 20]);
    $user = $log->student->user;

    $this->actingAs($user)->get(route('reading-logs.edit', $log))
        ->assertInertia(fn (Assert $page) => $page
            ->component('reading-logs/Edit')
            ->where('log.minutes', 20));

    $this->actingAs($user)
        ->put(route('reading-logs.update', $log), [
            'student_id' => $log->student_id,
            'read_on' => $log->read_on->toDateString(),
            'minutes' => 45,
        ])
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('students.show', $log->student_id));
    expect($log->refresh()->minutes)->toBe(45);

    $this->actingAs($user)
        ->delete(route('reading-logs.destroy', $log))
        ->assertRedirect(route('students.show', $log->student_id));
    expect(ReadingLog::count())->toBe(0);
});

test('other users cannot edit or delete a reading log', function () {
    $log = ReadingLog::factory()->create(['minutes' => 20]);
    $other = User::factory()->create();
    $otherStudent = Student::factory()->for($other)->create();

    $this->actingAs($other)->get(route('reading-logs.edit', $log))->assertForbidden();
    $this->actingAs($other)
        ->put(route('reading-logs.update', $log), [
            'student_id' => $otherStudent->id,
            'read_on' => today()->toDateString(),
            'minutes' => 999,
        ])
        ->assertForbidden();
    $this->actingAs($other)->delete(route('reading-logs.destroy', $log))->assertForbidden();

    expect($log->refresh()->minutes)->toBe(20);
});

test('the student page lists reading logs newest first', function () {
    $student = Student::factory()->create();
    ReadingLog::factory()->for($student)->create(['read_on' => '2026-12-01', 'minutes' => 10]);
    ReadingLog::factory()->for($student)->create(['read_on' => '2026-12-10', 'minutes' => 20]);

    $this->actingAs($student->user)->get(route('students.show', $student))
        ->assertInertia(fn (Assert $page) => $page
            ->has('readingLogs', 2)
            ->where('readingLogs.0.read_on', '2026-12-10')
            ->where('student.minutes', 30));
});
