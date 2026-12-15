<?php

use App\Models\ReadingLog;
use App\Models\Student;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

test('guests are redirected to login', function () {
    $this->get(route('students.index'))->assertRedirect(route('login'));
});

test('index lists only the user\'s students with their minutes', function () {
    $user = User::factory()->create();
    $mine = Student::factory()->for($user)->create(['name' => 'Ada']);
    ReadingLog::factory()->for($mine)->create(['minutes' => 40]);
    Student::factory()->create(['name' => 'Someone Else']);

    $this->actingAs($user)
        ->get(route('students.index'))
        ->assertInertia(fn (Assert $page) => $page
            ->component('students/Index')
            ->has('students', 1)
            ->where('students.0.name', 'Ada')
            ->where('students.0.minutes', 40));
});

test('create, show and edit pages render', function () {
    $student = Student::factory()->create();

    $this->actingAs($student->user)->get(route('students.create'))
        ->assertInertia(fn (Assert $page) => $page->component('students/Create'));
    $this->actingAs($student->user)->get(route('students.show', $student))
        ->assertInertia(fn (Assert $page) => $page->component('students/Show')->where('student.id', $student->id));
    $this->actingAs($student->user)->get(route('students.edit', $student))
        ->assertInertia(fn (Assert $page) => $page->component('students/Edit'));
});

test('a student can be added', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post(route('students.store'), [
        'name' => 'Grace Hopper',
        'grade' => '4',
    ]);

    $student = $user->students()->sole();
    $response->assertSessionHasNoErrors()->assertRedirect(route('students.show', $student));
    expect($student->name)->toBe('Grace Hopper')->and($student->grade)->toBe('4');
});

test('a student needs a name', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('students.store'), ['name' => ''])
        ->assertSessionHasErrors('name');

    expect(Student::count())->toBe(0);
});

test('a student can be updated', function () {
    $student = Student::factory()->create();

    $this->actingAs($student->user)
        ->put(route('students.update', $student), ['name' => 'New Name', 'grade' => null])
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('students.show', $student));

    expect($student->refresh()->name)->toBe('New Name')->and($student->grade)->toBeNull();
});

test('a student can be deleted', function () {
    $student = Student::factory()->create();

    $this->actingAs($student->user)
        ->delete(route('students.destroy', $student))
        ->assertRedirect(route('students.index'));

    expect(Student::count())->toBe(0);
});

test('other users cannot see or change a student', function () {
    $student = Student::factory()->create();
    $other = User::factory()->create();

    $this->actingAs($other)->get(route('students.show', $student))->assertForbidden();
    $this->actingAs($other)->get(route('students.edit', $student))->assertForbidden();
    $this->actingAs($other)->put(route('students.update', $student), ['name' => 'Hacked'])->assertForbidden();
    $this->actingAs($other)->delete(route('students.destroy', $student))->assertForbidden();

    expect($student->refresh()->name)->not->toBe('Hacked');
});
