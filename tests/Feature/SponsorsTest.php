<?php

use App\Models\Pledge;
use App\Models\Sponsor;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

test('guests are redirected to login', function () {
    $this->get(route('sponsors.index'))->assertRedirect(route('login'));
});

test('index lists only the user\'s sponsors with pledge counts', function () {
    $pledge = Pledge::factory()->create();
    Sponsor::factory()->create(['name' => 'Someone Else']);

    $this->actingAs($pledge->sponsor->user)
        ->get(route('sponsors.index'))
        ->assertInertia(fn (Assert $page) => $page
            ->component('sponsors/Index')
            ->has('sponsors', 1)
            ->where('sponsors.0.id', $pledge->sponsor_id)
            ->where('sponsors.0.pledges_count', 1));
});

test('create, show and edit pages render', function () {
    $sponsor = Sponsor::factory()->create();

    $this->actingAs($sponsor->user)->get(route('sponsors.create'))
        ->assertInertia(fn (Assert $page) => $page->component('sponsors/Create'));
    $this->actingAs($sponsor->user)->get(route('sponsors.show', $sponsor))
        ->assertInertia(fn (Assert $page) => $page->component('sponsors/Show')->where('sponsor.id', $sponsor->id));
    $this->actingAs($sponsor->user)->get(route('sponsors.edit', $sponsor))
        ->assertInertia(fn (Assert $page) => $page->component('sponsors/Edit'));
});

test('a sponsor can be added', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post(route('sponsors.store'), [
        'name' => 'Grandma Jo',
        'email' => 'jo@example.com',
        'phone' => '555-0100',
    ]);

    $sponsor = $user->sponsors()->sole();
    $response->assertSessionHasNoErrors()->assertRedirect(route('sponsors.show', $sponsor));
    expect($sponsor->email)->toBe('jo@example.com');
});

test('a sponsor needs a name and a valid email', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('sponsors.store'), ['name' => '', 'email' => 'not-an-email'])
        ->assertSessionHasErrors(['name', 'email']);

    expect(Sponsor::count())->toBe(0);
});

test('a sponsor can be updated and deleted', function () {
    $sponsor = Sponsor::factory()->create();

    $this->actingAs($sponsor->user)
        ->put(route('sponsors.update', $sponsor), ['name' => 'Uncle Ray'])
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('sponsors.show', $sponsor));
    expect($sponsor->refresh()->name)->toBe('Uncle Ray');

    $this->actingAs($sponsor->user)
        ->delete(route('sponsors.destroy', $sponsor))
        ->assertRedirect(route('sponsors.index'));
    expect(Sponsor::count())->toBe(0);
});

test('other users cannot see or change a sponsor', function () {
    $sponsor = Sponsor::factory()->create();
    $other = User::factory()->create();

    $this->actingAs($other)->get(route('sponsors.show', $sponsor))->assertForbidden();
    $this->actingAs($other)->get(route('sponsors.edit', $sponsor))->assertForbidden();
    $this->actingAs($other)->put(route('sponsors.update', $sponsor), ['name' => 'Hacked'])->assertForbidden();
    $this->actingAs($other)->delete(route('sponsors.destroy', $sponsor))->assertForbidden();

    expect($sponsor->refresh()->name)->not->toBe('Hacked');
});
