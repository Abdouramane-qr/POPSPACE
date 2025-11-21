<?php

namespace Database\Seeders;

use App\Models\UserBalance;
use App\Models\Payment;
use App\Models\PaymentRequest;
use App\Models\Collaboration;
use App\Models\User;
use Illuminate\Database\Seeder;

class PaymentSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('💰 Creating payments and balances...');

        $collaborations = Collaboration::with(['influencer', 'opportunity'])->get();
        $influencers = User::whereHas('profile', function($q) {
            $q->where('total_followers', '>', 0);
        })->get();

        $paymentsCreated = 0;
        $balancesCreated = 0;

        foreach ($influencers as $influencer) {
            // Create user balance
            $balance = UserBalance::create([
                'user_id' => $influencer->id,
                'available_balance' => 0,
                'pending_balance' => 0,
                'total_earned' => 0,
                'total_withdrawn' => 0,
            ]);
            $balancesCreated++;

            // Get this influencer's collaborations
            $influencerCollabs = $collaborations->where('user_id', $influencer->id);

            foreach ($influencerCollabs as $collab) {
                // Create earning payment
                $status = match(true) {
                    $collab->status === 'completed' && rand(0, 1) => 'completed',
                    $collab->status === 'completed' => 'pending',
                    default => 'pending',
                };

                $payment = Payment::create([
                    'collaboration_id' => $collab->id,
                    'user_id' => $influencer->id,
                    'type' => 'earning',
                    'amount' => $collab->agreed_budget,
                    'currency' => 'FCFA',
                    'status' => $status,
                    'completed_at' => $status === 'completed' ? now()->subDays(rand(1, 10)) : null,
                ]);

                // Update balance
                if ($status === 'completed') {
                    $balance->available_balance += $payment->amount;
                    $balance->total_earned += $payment->amount;
                } else {
                    $balance->pending_balance += $payment->amount;
                }

                $paymentsCreated++;
            }

            $balance->save();

            // Create some withdrawal requests if balance > 5000
            if ($balance->available_balance >= 10000 && rand(0, 1)) {
                $withdrawalAmount = rand(5000, (int)($balance->available_balance * 0.7));

                $requestStatus = match(rand(0, 3)) {
                    0 => 'pending',
                    1 => 'approved',
                    2 => 'paid',
                    3 => 'rejected',
                };

                $request = PaymentRequest::create([
                    'user_id' => $influencer->id,
                    'amount_requested' => $withdrawalAmount,
                    'amount_available' => $balance->available_balance,
                    'recipient_phone' => '+22670' . rand(100000, 999999) . rand(10, 99),
                    'status' => $requestStatus,
                    'reviewed_at' => $requestStatus !== 'pending' ? now()->subDays(rand(1, 5)) : null,
                    'rejection_reason' => $requestStatus === 'rejected' ? 'Numéro de téléphone invalide' : null,
                ]);

                // If paid, create withdrawal payment
                if ($requestStatus === 'paid') {
                    $withdrawalPayment = Payment::create([
                        'user_id' => $influencer->id,
                        'type' => 'withdrawal',
                        'amount' => $withdrawalAmount,
                        'currency' => 'FCFA',
                        'method' => 'orange_money',
                        'recipient_phone' => $request->recipient_phone,
                        'status' => 'completed',
                        'transaction_id' => 'MOCK_' . strtoupper(uniqid()),
                        'completed_at' => now()->subDays(rand(1, 3)),
                    ]);

                    $request->payment_id = $withdrawalPayment->id;
                    $request->save();

                    // Update balance
                    $balance->available_balance -= $withdrawalAmount;
                    $balance->total_withdrawn += $withdrawalAmount;
                    $balance->save();

                    $paymentsCreated++;
                }

                $this->command->info('✓ Withdrawal request created: ' . number_format($withdrawalAmount) . ' FCFA (' . $requestStatus . ')');
            }

            $this->command->info('✓ Balance created for ' . $influencer->pseudonyme . ': ' . number_format($balance->total_balance) . ' FCFA');
        }

        $this->command->info('✅ Payments seeded: ' . $balancesCreated . ' balances, ' . $paymentsCreated . ' payments');
    }
}
