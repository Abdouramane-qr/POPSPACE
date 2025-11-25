<?php

use App\Models\User;
use Illuminate\Support\Facades\RateLimiter;
use Laravel\Fortify\Features;

test('login screen can be rendered', function () {
    $response = $this->get(route('login'));

    $response->assertStatus(200);
});

test('users can authenticate using the login screen', function () {
    $user = User::factory()->withoutTwoFactor()->create();

    $response = $this->post(route('login.store'), [
        'telephone' => $user->telephone,
        'password' => 'password',
    ]);

    $this->assertAuthenticated();
    $response->assertRedirect(route('dashboard', absolute: false));
});

test('users can authenticate using alternate phone field names', function () {
    $user = User::factory()->withoutTwoFactor()->create();

    $response = $this->post(route('login.store'), [
        'phone' => $user->telephone,
        'password' => 'password',
    ]);

    $this->assertAuthenticated();
    $response->assertRedirect(route('dashboard', absolute: false));
});

test('users can authenticate with country code and local number only', function () {
    $user = User::factory()->withoutTwoFactor()->create([
        'telephone' => '+22664970992',
    ]);

    $response = $this->post(route('login.store'), [
        'countryCode' => '226',
        'localNumber' => '64970992',
        'password' => 'password',
    ]);

    $this->assertAuthenticatedAs($user);
    $response->assertRedirect(route('dashboard', absolute: false));
});

test('parrains are redirected to the parrain dashboard after login', function () {
    $parrain = User::factory()->withoutTwoFactor()->parrain()->create();

    $response = $this->post(route('login.store'), [
        'telephone' => $parrain->telephone,
        'password' => 'password',
    ]);

    $this->assertAuthenticatedAs($parrain);
    $response->assertRedirect(route('parrain.dashboard'));
});

test('admins are redirected to the admin panel after login', function () {
    $admin = User::factory()->withoutTwoFactor()->admin()->create([
        'email' => 'admin@test.com',
    ]);

    $response = $this->post(route('login.store'), [
        'email' => $admin->email,
        'password' => 'password',
    ]);

    $this->assertAuthenticatedAs($admin);
    $response->assertRedirect(route('filament.admin.pages.dashboard'));
});

test('users with two factor enabled are redirected to two factor challenge', function () {
    if (! Features::canManageTwoFactorAuthentication()) {
        $this->markTestSkipped('Two-factor authentication is not enabled.');
    }

    Features::twoFactorAuthentication([
        'confirm' => true,
        'confirmPassword' => true,
    ]);

    $user = User::factory()->create();

    $user->forceFill([
        'two_factor_secret' => encrypt('test-secret'),
        'two_factor_recovery_codes' => encrypt(json_encode(['code1', 'code2'])),
        'two_factor_confirmed_at' => now(),
    ])->save();

    $response = $this->post(route('login.store'), [
        'telephone' => $user->telephone,
        'password' => 'password',
    ]);

    $response->assertRedirect(route('two-factor.login'));
    $response->assertSessionHas('login.id', $user->id);
    $this->assertGuest();
});

test('users can not authenticate with invalid password', function () {
    $user = User::factory()->create();

    $this->post(route('login.store'), [
        'telephone' => $user->telephone,
        'password' => 'wrong-password',
    ]);

    $this->assertGuest();
});

test('users can logout', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post(route('logout'));

    $this->assertGuest();
    $response->assertRedirect(route('home'));
});

test('users are rate limited', function () {
    $user = User::factory()->create();

    $normalizedTelephone = preg_replace('/\D+/', '', $user->telephone);
    $throttleKey = md5('login'.implode('|', [$normalizedTelephone, '127.0.0.1']));

    RateLimiter::increment($throttleKey, amount: 5);

    $response = $this->post(route('login.store'), [
        'telephone' => $user->telephone,
        'password' => 'wrong-password',
    ]);

    $response->assertTooManyRequests();
});
