<?php

use App\Models\InvitationCode;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;

uses(RefreshDatabase::class);

test('parrain dashboard loads stats and master code even when account is pending', function () {
    $parrain = User::factory()->parrain()->create([
        'status' => 'pending',
    ]);

    InvitationCode::create([
        'code' => 'POPP-MASTER-TEST',
        'parrain_id' => $parrain->id,
        'is_master_code' => true,
        'status' => 'active',
        'max_uses' => null,
        'current_uses' => 0,
    ]);

    $this->actingAs($parrain)
        ->get(route('parrain.dashboard'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('parrain/dashboard-simple')
            ->where('user_status', 'pending')
            ->has('stats', fn (Assert $stats) => $stats
                ->where('total_filleuls', 0)
                ->where('active_filleuls', 0)
                ->where('total_commissions_earned', 0)
                ->where('pending_commissions', 0)
                ->where('paid_commissions', 0)
                ->where('this_month_commissions', 0)
            )
            ->where('masterCode.code', 'POPP-MASTER-TEST')
        );
});
