<?php

use App\Models\Pledge;
use App\Models\ReadingLog;
use App\Models\User;
use Illuminate\Support\Facades\Gate;

test('owners can manage their own records', function () {
    $pledge = Pledge::factory()->create();
    $log = ReadingLog::factory()->for($pledge->student)->create();
    $owner = $pledge->student->user;

    foreach ([$pledge->student, $pledge->sponsor] as $model) {
        expect(Gate::forUser($owner)->allows('view', $model))->toBeTrue();
    }

    foreach ([$pledge->student, $pledge->sponsor, $pledge, $log] as $model) {
        expect(Gate::forUser($owner)->allows('update', $model))->toBeTrue()
            ->and(Gate::forUser($owner)->allows('delete', $model))->toBeTrue();
    }
});

test('other users cannot touch someone else\'s records', function () {
    $pledge = Pledge::factory()->create();
    $log = ReadingLog::factory()->for($pledge->student)->create();
    $other = User::factory()->create();

    foreach ([$pledge->student, $pledge->sponsor] as $model) {
        expect(Gate::forUser($other)->allows('view', $model))->toBeFalse();
    }

    foreach ([$pledge->student, $pledge->sponsor, $pledge, $log] as $model) {
        expect(Gate::forUser($other)->allows('update', $model))->toBeFalse()
            ->and(Gate::forUser($other)->allows('delete', $model))->toBeFalse();
    }
});
