<?php

use App\Models\User;

test('parrain is redirected to parrain dashboard when hitting default dashboard route', function () {
    $parrain = User::factory()->create();
    $parrain->roles()->create(['role' => 'parrain']);

    $this->actingAs($parrain)
        ->get(route('dashboard'))
        ->assertRedirect(route('parrain.dashboard'));
});

test('parrain visiting home is redirected to parrain dashboard', function () {
    $parrain = User::factory()->create();
    $parrain->roles()->create(['role' => 'parrain']);

    $this->actingAs($parrain)
        ->get(route('home'))
        ->assertRedirect(route('parrain.dashboard'));
});

test('admin hitting influencer dashboard route is redirected to admin panel', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->get(route('dashboard'))
        ->assertRedirect(route('filament.admin.pages.dashboard'));
});

test('influenceur visiting home is redirected to influenceur dashboard', function () {
    $user = User::factory()->create();
    $user->roles()->create(['role' => 'user']);

    $this->actingAs($user)
        ->get(route('home'))
        ->assertRedirect(route('dashboard'));
});
