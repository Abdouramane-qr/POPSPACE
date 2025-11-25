<?php

use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

test('parrain can access parrain dashboard', function () {
    $parrain = User::factory()->parrain()->create();

    $this->actingAs($parrain)
        ->get(route('parrain.dashboard'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->component('parrain/dashboard-simple'));
});

test('influenceur sees influencer dashboard on /dashboard', function () {
    $user = User::factory()->create();
    $user->roles()->create(['role' => 'user']);

    $this->actingAs($user)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->component('dashboard-simple'));
});
