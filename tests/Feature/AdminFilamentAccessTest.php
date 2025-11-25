<?php

use App\Models\User;

test('admin can access filament dashboard', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->get('/admin')
        ->assertOk();
});

test('non-admin authenticated user is forbidden from filament', function () {
    $user = User::factory()->create();
    $user->roles()->create(['role' => 'user']);

    $this->actingAs($user)
        ->get('/admin')
        ->assertForbidden();
});

test('guest is redirected to admin login', function () {
    $this->get('/admin')
        ->assertRedirect('/admin/login');
});
