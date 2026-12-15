<?php

use App\Models\Pledge;
use App\Models\Sponsor;
use App\Models\Student;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

/**
 * @return array{0: User, 1: Student, 2: Sponsor}
 */
function organizerWithStudentAndSponsor(): array
{
    $user = User::factory()->create();

    return [
        $user,
        Student::factory()->for($user)->create(),
        Sponsor::factory()->for($user)->create(),
    ];
}

test('guests are redirected to login', function () {
    $this->get(route('pledges.create'))->assertRedirect(route('login'));
});

test('create page offers only the user\'s students and sponsors and prefills from the query', function () {
    [$user, $student, $sponsor] = organizerWithStudentAndSponsor();
    Student::factory()->create();
    Sponsor::factory()->create();

    $this->actingAs($user)
        ->get(route('pledges.create', ['student' => $student->id]))
        ->assertInertia(fn (Assert $page) => $page
            ->component('pledges/Create')
            ->has('students', 1)
            ->has('sponsors', 1)
            ->where('defaults.student_id', $student->id)
            ->where('defaults.sponsor_id', null));
});

test('a pledge can be added with and without a cap', function () {
    [$user, $student, $sponsor] = organizerWithStudentAndSponsor();

    $this->actingAs($user)
        ->post(route('pledges.store'), [
            'student_id' => $student->id,
            'sponsor_id' => $sponsor->id,
            'cents_per_minute' => 5,
            'max_cents' => 5000,
        ])
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('students.show', $student));

    $pledge = Pledge::sole();
    expect($pledge->cents_per_minute)->toBe(5)->and($pledge->max_cents)->toBe(5000);

    $other = Sponsor::factory()->for($user)->create();
    $this->actingAs($user)
        ->post(route('pledges.store'), [
            'student_id' => $student->id,
            'sponsor_id' => $other->id,
            'cents_per_minute' => 2,
            'max_cents' => null,
        ])
        ->assertSessionHasNoErrors();

    expect(Pledge::where('sponsor_id', $other->id)->sole()->max_cents)->toBeNull();
});

test('pledge amounts must be positive whole cents', function (array $input, string $field) {
    [$user, $student, $sponsor] = organizerWithStudentAndSponsor();

    $this->actingAs($user)
        ->post(route('pledges.store'), [
            'student_id' => $student->id,
            'sponsor_id' => $sponsor->id,
            'cents_per_minute' => 5,
            ...$input,
        ])
        ->assertSessionHasErrors($field);

    expect(Pledge::count())->toBe(0);
})->with([
    'zero rate' => [['cents_per_minute' => 0], 'cents_per_minute'],
    'negative rate' => [['cents_per_minute' => -3], 'cents_per_minute'],
    'fractional rate' => [['cents_per_minute' => 2.5], 'cents_per_minute'],
    'zero cap' => [['max_cents' => 0], 'max_cents'],
]);

test('a sponsor can pledge only once per student', function () {
    $pledge = Pledge::factory()->create();

    $this->actingAs($pledge->student->user)
        ->post(route('pledges.store'), [
            'student_id' => $pledge->student_id,
            'sponsor_id' => $pledge->sponsor_id,
            'cents_per_minute' => 9,
        ])
        ->assertSessionHasErrors(['sponsor_id' => 'This sponsor already has a pledge for this student.']);

    expect(Pledge::count())->toBe(1);
});

test('a pledge cannot use another user\'s student or sponsor', function () {
    [$user, $student, $sponsor] = organizerWithStudentAndSponsor();
    $foreignStudent = Student::factory()->create();
    $foreignSponsor = Sponsor::factory()->create();

    $this->actingAs($user)
        ->post(route('pledges.store'), [
            'student_id' => $foreignStudent->id,
            'sponsor_id' => $foreignSponsor->id,
            'cents_per_minute' => 5,
        ])
        ->assertSessionHasErrors(['student_id', 'sponsor_id']);

    expect(Pledge::count())->toBe(0);
});

test('a pledge can be edited, keeping its own student and sponsor pair', function () {
    $pledge = Pledge::factory()->create(['cents_per_minute' => 5]);

    $this->actingAs($pledge->student->user)
        ->get(route('pledges.edit', $pledge))
        ->assertInertia(fn (Assert $page) => $page->component('pledges/Edit')->where('pledge.id', $pledge->id));

    $this->actingAs($pledge->student->user)
        ->put(route('pledges.update', $pledge), [
            'student_id' => $pledge->student_id,
            'sponsor_id' => $pledge->sponsor_id,
            'cents_per_minute' => 10,
            'max_cents' => 2500,
        ])
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('students.show', $pledge->student_id));

    expect($pledge->refresh()->cents_per_minute)->toBe(10)->and($pledge->max_cents)->toBe(2500);
});

test('a pledge can be deleted', function () {
    $pledge = Pledge::factory()->create();

    $this->actingAs($pledge->student->user)
        ->delete(route('pledges.destroy', $pledge))
        ->assertRedirect(route('students.show', $pledge->student_id));

    expect(Pledge::count())->toBe(0);
});

test('other users cannot edit or delete a pledge', function () {
    $pledge = Pledge::factory()->create(['cents_per_minute' => 5]);
    [$other, $otherStudent, $otherSponsor] = organizerWithStudentAndSponsor();

    $this->actingAs($other)->get(route('pledges.edit', $pledge))->assertForbidden();
    $this->actingAs($other)
        ->put(route('pledges.update', $pledge), [
            'student_id' => $otherStudent->id,
            'sponsor_id' => $otherSponsor->id,
            'cents_per_minute' => 99,
        ])
        ->assertForbidden();
    $this->actingAs($other)->delete(route('pledges.destroy', $pledge))->assertForbidden();

    expect($pledge->refresh()->cents_per_minute)->toBe(5);
});

test('student and sponsor pages list their pledges', function () {
    $pledge = Pledge::factory()->capped(1000)->create();
    $user = $pledge->student->user;

    $this->actingAs($user)->get(route('students.show', $pledge->student))
        ->assertInertia(fn (Assert $page) => $page
            ->has('pledges', 1)
            ->where('pledges.0.sponsor.id', $pledge->sponsor_id)
            ->where('pledges.0.max_cents', 1000));

    $this->actingAs($user)->get(route('sponsors.show', $pledge->sponsor))
        ->assertInertia(fn (Assert $page) => $page
            ->has('pledges', 1)
            ->where('pledges.0.student.id', $pledge->student_id));
});
