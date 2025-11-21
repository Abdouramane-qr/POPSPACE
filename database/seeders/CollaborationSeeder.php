<?php

namespace Database\Seeders;

use App\Models\Collaboration;
use App\Models\Application;
use Illuminate\Database\Seeder;

class CollaborationSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('🤝 Creating collaborations...');

        $acceptedApplications = Application::where('status', 'accepted')
            ->with(['opportunity', 'user'])
            ->get();

        $collaborationsCreated = 0;

        foreach ($acceptedApplications as $application) {
            $opp = $application->opportunity;

            // Copy deliverables from opportunity
            $deliverables = $opp->deliverables ?? [];

            // Randomly set some deliverables as submitted (for testing)
            $numDeliverables = count($deliverables);
            $numSubmitted = rand(0, $numDeliverables);

            foreach ($deliverables as $index => &$deliverable) {
                if ($index < $numSubmitted) {
                    $deliverable['status'] = 'submitted';
                    $deliverable['submitted_at'] = now()->subDays(rand(1, 10))->toISOString();
                    $deliverable['proof_url'] = 'https://via.placeholder.com/600x400?text=Proof+' . ($index + 1);
                } else {
                    $deliverable['status'] = 'pending';
                }
            }

            // Determine status
            $allSubmitted = $numSubmitted === $numDeliverables;
            $status = match(true) {
                $allSubmitted && rand(0, 1) => 'completed',
                default => 'in_progress',
            };

            $collaboration = Collaboration::create([
                'application_id' => $application->id,
                'opportunity_id' => $opp->id,
                'user_id' => $application->user_id,
                'brand_id' => $opp->brand_id,
                'agreed_budget' => $application->proposed_budget ?? $opp->budget_max,
                'deliverables_status' => $deliverables,
                'status' => $status,
                'payment_status' => 'pending',
                'started_at' => now()->subDays(rand(5, 20)),
                'completed_at' => $status === 'completed' ? now()->subDays(rand(1, 5)) : null,
            ]);

            // Update opportunity spots_filled
            $opp->increment('spots_filled');

            $collaborationsCreated++;

            $this->command->info('✓ Collaboration created for: ' . $opp->title);
        }

        $this->command->info('✅ Collaborations seeded: ' . $collaborationsCreated . ' collaborations');
    }
}
