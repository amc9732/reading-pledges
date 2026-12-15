<?php

use App\Models\Pledge;

function pledge(int $centsPerMinute, ?int $maxCents = null): Pledge
{
    return new Pledge(['cents_per_minute' => $centsPerMinute, 'max_cents' => $maxCents]);
}

test('amount owed is minutes times rate when uncapped', function () {
    expect(pledge(5)->amountOwedCents(120))->toBe(600);
});

test('amount owed is under the cap', function () {
    expect(pledge(5, 1000)->amountOwedCents(120))->toBe(600);
});

test('amount owed stops at the cap', function () {
    expect(pledge(5, 1000)->amountOwedCents(200))->toBe(1000);
    expect(pledge(5, 1000)->amountOwedCents(500))->toBe(1000);
});

test('amount owed is zero with no minutes', function () {
    expect(pledge(5)->amountOwedCents(0))->toBe(0);
    expect(pledge(5, 1000)->amountOwedCents(0))->toBe(0);
});
