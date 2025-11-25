<?php

use App\Models\InvitationCode;
use App\Models\User;

test('registration screen can be rendered', function () {
    $response = $this->get(route('register'));

    $response->assertStatus(200);
});

test('new users can register', function () {
    $parrain = User::factory()->create([
        'pseudonyme' => 'parrain_test',
        'email' => 'parrain@example.com',
    ]);

    $parrain->roles()->create(['role' => 'parrain']);

    $invitation = InvitationCode::create([
        'code' => 'POPP-TEST-UNIT',
        'parrain_id' => $parrain->id,
        'is_master_code' => true,
        'status' => 'active',
        'max_uses' => 10,
        'current_uses' => 0,
    ]);

    $response = $this->post(route('register.store'), [
        'invitation_code' => $invitation->code,
        'nom' => 'Test',
        'prenoms' => 'User',
        'email' => 'test@example.com',
        'telephone' => '+226 70 11 22 33',
        'pays' => 'BF',
        'ville' => 'Ouagadougou',
        'quartier' => 'Test',
        'annee_naissance' => 1995,
        'residence' => 'Test residence',
        'pseudonyme' => 'test_user_' . time(),
        'password' => 'Password123!',
        'password_confirmation' => 'Password123!',
        'statut_professionnel' => 'entrepreneur',
        'domaine' => 'tech',
        'has_snapchat' => false,
        'has_whatsapp' => false,
        'has_instagram' => false,
        'has_facebook' => false,
        'numero_mobile_money' => '+22670112233',
        'accept_terms' => true,
        'newsletter' => false,
    ]);

    $this->assertAuthenticated();
    $response->assertRedirect(route('dashboard', absolute: false));
});
