<?php

use App\Models\Opportunity;
use App\Models\User;

it('creates an opportunity via /api/my-opportunities with dashboard payload', function () {
    $user = User::factory()->withoutTwoFactor()->create([
        'status' => 'active',
    ]);

    $payload = [
        'title' => 'Test campaign',
        'description' => 'Description courte',
        'campaign_type' => 'post',
        'sector' => 'tech',
        'budget_min' => 5000,
        'budget_max' => 5000,
        'currency' => 'FCFA',
        'deadline' => now()->addDays(5)->toDateString(),
        'spots_total' => 1,
        'requirements' => [
            'start_date' => now()->addDays(1)->toDateString(),
            'total_budget' => 5000,
            'selection_criteria' => [
                'min_story_views' => false,
                'has_instagram' => false,
                'location_ouaga' => false,
                'active_posters' => false,
            ],
            'objective' => 'product',
            'initial_status' => 'draft',
        ],
        'deliverables' => [
            ['type' => 'instructions', 'description' => 'Hashtags, mentions, format attendu'],
        ],
    ];

    $response = $this->actingAs($user)->postJson('/api/my-opportunities', $payload);

    $response->assertCreated();
    $this->assertDatabaseHas('opportunities', [
        'title' => 'Test campaign',
        'created_by' => $user->id,
    ]);
});

it('updates a draft opportunity via /api/my-opportunities/{id}', function () {
    $user = User::factory()->withoutTwoFactor()->create([
        'status' => 'active',
    ]);

    $opportunity = Opportunity::create([
        'brand_id' => $user->id,
        'created_by' => $user->id,
        'title' => 'Old title',
        'description' => 'Old description',
        'campaign_type' => 'post',
        'sector' => 'tech',
        'budget_min' => 3000,
        'budget_max' => 3000,
        'currency' => 'FCFA',
        'deadline' => now()->addDays(7),
        'spots_total' => 1,
        'requirements' => [
            'start_date' => now()->addDays(1)->toDateString(),
            'total_budget' => 3000,
        ],
        'status' => 'draft',
        'approval_status' => 'pending_admin',
    ]);

    $payload = [
        'title' => 'Titre mis à jour',
        'description' => 'Nouvelle description',
        'campaign_type' => 'post',
        'sector' => 'mode',
        'budget_min' => 6000,
        'budget_max' => 6000,
        'currency' => 'FCFA',
        'deadline' => now()->addDays(10)->toDateString(),
        'spots_total' => 2,
        'requirements' => [
            'start_date' => now()->addDays(2)->toDateString(),
            'total_budget' => 12000,
            'selection_criteria' => [
                'has_instagram' => true,
            ],
        ],
    ];

    $response = $this->actingAs($user)->putJson('/api/my-opportunities/'.$opportunity->id, $payload);

    $response->assertOk()->assertJsonFragment([
        'message' => 'Campagne mise à jour',
    ]);

    $this->assertDatabaseHas('opportunities', [
        'id' => $opportunity->id,
        'title' => 'Titre mis à jour',
        'sector' => 'mode',
        'spots_total' => 2,
        'approval_status' => 'pending_admin',
    ]);
});

it('deletes a draft opportunity via /api/my-opportunities/{id}', function () {
    $user = User::factory()->withoutTwoFactor()->create([
        'status' => 'active',
    ]);

    $opportunity = Opportunity::create([
        'brand_id' => $user->id,
        'created_by' => $user->id,
        'title' => 'Campagne à supprimer',
        'description' => 'Suppression test',
        'campaign_type' => 'post',
        'sector' => 'tech',
        'budget_min' => 2000,
        'budget_max' => 2000,
        'currency' => 'FCFA',
        'deadline' => now()->addDays(5),
        'spots_total' => 1,
        'requirements' => [
            'start_date' => now()->addDays(1)->toDateString(),
            'total_budget' => 2000,
        ],
        'status' => 'draft',
        'approval_status' => 'pending_admin',
    ]);

    $response = $this->actingAs($user)->deleteJson('/api/my-opportunities/'.$opportunity->id);

    $response->assertOk()->assertJsonFragment([
        'message' => 'Campagne supprimée',
    ]);

    $this->assertDatabaseMissing('opportunities', [
        'id' => $opportunity->id,
    ]);
});
