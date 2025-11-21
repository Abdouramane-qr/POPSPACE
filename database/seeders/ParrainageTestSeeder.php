<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\UserRole;
use App\Models\UserProfile;
use App\Models\UserBalance;
use App\Models\InvitationCode;
use App\Models\Parrainage;
use App\Models\Payment;
use App\Events\PaymentCompleted;

class ParrainageTestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('🚀 Starting Parrainage System Test...');

        // ==========================================
        // STEP 1: Create Admin
        // ==========================================
        $this->command->info('');
        $this->command->info('📝 STEP 1: Creating Admin user...');

        $admin = User::firstOrCreate(
            ['email' => 'admin@popspace.test'],
            [
                'pseudonyme' => 'AdminTest',
                'password' => Hash::make('password123'),
                'status' => 'active',
                'email_verified' => true,
                'profile_completed' => true,
            ]
        );

        UserRole::firstOrCreate([
            'user_id' => $admin->id,
            'role' => 'admin',
        ]);

        UserProfile::firstOrCreate(
            ['user_id' => $admin->id],
            [
                'nom' => 'Test',
                'prenoms' => 'Admin',
                'annee_naissance' => 1990,
                'pays' => 'BF',
                'ville' => 'Ouagadougou',
                'quartier' => 'Centre',
                'profession' => 'Administrateur',
            ]
        );

        $this->command->info("✅ Admin created: {$admin->email}");

        // ==========================================
        // STEP 2: Create Future Parrain
        // ==========================================
        $this->command->info('');
        $this->command->info('📝 STEP 2: Creating future parrain user...');

        $futureParrain = User::firstOrCreate(
            ['email' => 'parrain@popspace.test'],
            [
                'pseudonyme' => 'SuperParrain',
                'password' => Hash::make('password123'),
                'status' => 'active',
                'email_verified' => true,
                'profile_completed' => true,
            ]
        );

        UserRole::firstOrCreate([
            'user_id' => $futureParrain->id,
            'role' => 'user',
        ]);

        UserProfile::firstOrCreate(
            ['user_id' => $futureParrain->id],
            [
                'nom' => 'Parrain',
                'prenoms' => 'Super',
                'annee_naissance' => 1988,
                'pays' => 'BF',
                'ville' => 'Ouagadougou',
                'quartier' => 'Centre',
                'profession' => 'Gestionnaire',
            ]
        );

        UserBalance::firstOrCreate(
            ['user_id' => $futureParrain->id],
            [
                'available_balance' => 0,
                'pending_balance' => 0,
                'total_earned' => 0,
                'total_withdrawn' => 0,
            ]
        );

        $this->command->info("✅ Future parrain created: {$futureParrain->email}");

        // ==========================================
        // STEP 3: Promote to Parrain
        // ==========================================
        $this->command->info('');
        $this->command->info('📝 STEP 3: Promoting user to POP PARRAIN...');

        UserRole::create([
            'user_id' => $futureParrain->id,
            'role' => 'parrain',
        ]);

        $futureParrain->refresh();
        $isParrain = $futureParrain->isParrain() ? 'YES' : 'NO';
        $this->command->info("✅ User promoted to parrain: {$isParrain}");

        // ==========================================
        // STEP 4: Generate POPP Code
        // ==========================================
        $this->command->info('');
        $this->command->info('📝 STEP 4: Generating POPP invitation code...');

        $code = InvitationCode::firstOrCreate(
            ['code' => 'POPP2025-TEST01'],
            [
                'status' => 'unused',
                'parrain_id' => $futureParrain->id,
                'generated_by' => $futureParrain->id,
                'expires_at' => now()->addDays(30),
                'max_uses' => 5,
                'current_uses' => 0,
            ]
        );

        $this->command->info("✅ Code generated: {$code->code}");

        // ==========================================
        // STEP 5: Create Filleul with Code
        // ==========================================
        $this->command->info('');
        $this->command->info('📝 STEP 5: Creating filleul with POPP code...');

        $filleul = User::firstOrCreate(
            ['email' => 'filleul@popspace.test'],
            [
                'pseudonyme' => 'FilleulTest',
                'password' => Hash::make('password123'),
                'status' => 'active',
                'email_verified' => true,
                'profile_completed' => true,
                'invitation_code' => $code->code,
            ]
        );

        UserRole::firstOrCreate([
            'user_id' => $filleul->id,
            'role' => 'user',
        ]);

        UserProfile::firstOrCreate(
            ['user_id' => $filleul->id],
            [
                'nom' => 'Test',
                'prenoms' => 'Filleul',
                'annee_naissance' => 1995,
                'pays' => 'BF',
                'ville' => 'Ouagadougou',
                'quartier' => 'Gounghin',
                'profession' => 'Influenceur',
            ]
        );

        UserBalance::firstOrCreate(
            ['user_id' => $filleul->id],
            [
                'available_balance' => 0,
                'pending_balance' => 0,
                'total_earned' => 0,
                'total_withdrawn' => 0,
            ]
        );

        $this->command->info("✅ Filleul created: {$filleul->email}");

        // Update code usage
        $code->update([
            'status' => 'used',
            'used_by' => $filleul->id,
            'current_uses' => 1,
        ]);

        // ==========================================
        // STEP 6: Create Parrainage
        // ==========================================
        $this->command->info('');
        $this->command->info('📝 STEP 6: Creating parrainage relationship...');

        $parrainage = Parrainage::firstOrCreate(
            ['filleul_id' => $filleul->id],
            [
                'parrain_id' => $futureParrain->id,
                'invitation_code_id' => $code->id,
                'commission_rate' => 10.00,
                'status' => 'active',
                'parrainee_at' => now(),
            ]
        );

        $this->command->info("✅ Parrainage created:");
        $this->command->info("   - Parrain: {$parrainage->parrain->pseudonyme}");
        $this->command->info("   - Filleul: {$parrainage->filleul->pseudonyme}");
        $this->command->info("   - Commission Rate: {$parrainage->commission_rate}%");

        // ==========================================
        // STEP 7: Create Earning Payment for Filleul
        // ==========================================
        $this->command->info('');
        $this->command->info('📝 STEP 7: Creating earning payment for filleul...');

        // Check if payment already exists for this test
        $payment = Payment::where('user_id', $filleul->id)
            ->where('type', 'earning')
            ->where('amount', 50000)
            ->first();

        if (!$payment) {
            $payment = Payment::create([
                'user_id' => $filleul->id,
                'type' => 'earning',
                'amount' => 50000, // 50,000 FCFA
                'currency' => 'FCFA',
                'status' => 'completed',
                'processed_by' => $admin->id,
                'processed_at' => now(),
                'completed_at' => now(),
            ]);
        }

        // Update filleul balance
        $filleul->balance->update([
            'available_balance' => 50000,
            'total_earned' => 50000,
        ]);

        $this->command->info("✅ Payment created: {$payment->amount} FCFA");

        // ==========================================
        // STEP 8: Trigger Commission Creation
        // ==========================================
        $this->command->info('');
        $this->command->info('📝 STEP 8: Triggering commission creation...');

        // Manually create commission (simulate job execution)
        $parrainageService = app(\App\Services\ParrainageService::class);
        $commission = $parrainageService->createCommission($payment);

        if ($commission) {
            $this->command->info("✅ Commission created:");
            $this->command->info("   - Filleul Earnings: {$commission->filleul_earnings} FCFA");
            $this->command->info("   - Commission Rate: {$commission->commission_rate}%");
            $this->command->info("   - Commission Amount: {$commission->commission_amount} FCFA");
            $this->command->info("   - Status: {$commission->status}");
        } else {
            $this->command->error("❌ Commission NOT created!");
        }

        // ==========================================
        // STEP 9: Pay Commission
        // ==========================================
        $this->command->info('');
        $this->command->info('📝 STEP 9: Paying commission to parrain...');

        if ($commission) {
            $results = $parrainageService->payCommissions(
                [$commission->id],
                $admin->id
            );

            $this->command->info("✅ Commission payment results:");
            foreach ($results as $result) {
                $this->command->info("   - Commission ID: {$result['commission_id']}");
                $this->command->info("   - Status: {$result['status']}");
                if (isset($result['amount'])) {
                    $this->command->info("   - Amount: {$result['amount']} FCFA");
                }
            }

            // Check parrain balance
            $futureParrain->refresh();
            $parrainBalance = $futureParrain->balance;
            $this->command->info("✅ Parrain balance updated:");
            $this->command->info("   - Available: {$parrainBalance->available_balance} FCFA");
            $this->command->info("   - Total Earned: {$parrainBalance->total_earned} FCFA");
        }

        // ==========================================
        // STEP 10: Test Stats
        // ==========================================
        $this->command->info('');
        $this->command->info('📝 STEP 10: Testing parrain stats...');

        $stats = $futureParrain->getParrainStats();
        $this->command->info("✅ Parrain Stats:");
        $this->command->info("   - Total Filleuls: {$stats['total_filleuls']}");
        $this->command->info("   - Filleuls Actifs: {$stats['filleuls_actifs']}");
        $this->command->info("   - Total Commissions: {$stats['commissions']['total']} FCFA");
        $this->command->info("   - Commissions Pending: {$stats['commissions']['pending']} FCFA");
        $this->command->info("   - Commissions Paid: {$stats['commissions']['paid']} FCFA");

        // ==========================================
        // SUMMARY
        // ==========================================
        $this->command->info('');
        $this->command->info('═══════════════════════════════════════════');
        $this->command->info('🎉 PARRAINAGE SYSTEM TEST COMPLETED!');
        $this->command->info('═══════════════════════════════════════════');
        $this->command->info('');
        $this->command->info('📊 Test Summary:');
        $this->command->info("   ✅ Admin created: {$admin->email}");
        $this->command->info("   ✅ Parrain created: {$futureParrain->email}");
        $this->command->info("   ✅ Code POPP generated: {$code->code}");
        $this->command->info("   ✅ Filleul registered: {$filleul->email}");
        $this->command->info("   ✅ Parrainage created successfully");
        $this->command->info("   ✅ Payment created: {$payment->amount} FCFA");
        if ($commission) {
            $this->command->info("   ✅ Commission created: {$commission->commission_amount} FCFA");
            $this->command->info("   ✅ Commission paid to parrain");
        }
        $this->command->info('');
        $this->command->info('🔐 Login Credentials:');
        $this->command->info("   Admin:   {$admin->email} / password123");
        $this->command->info("   Parrain: {$futureParrain->email} / password123");
        $this->command->info("   Filleul: {$filleul->email} / password123");
        $this->command->info('');
    }
}
