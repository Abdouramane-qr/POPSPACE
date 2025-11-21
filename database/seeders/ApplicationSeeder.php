<?php

namespace Database\Seeders;

use App\Models\Application;
use App\Models\Opportunity;
use App\Models\User;
use Illuminate\Database\Seeder;

class ApplicationSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('📝 Creating applications...');

        $influencers = User::whereHas('profile', function($q) {
            $q->where('total_followers', '>', 0);
        })->get();

        $opportunities = Opportunity::all();

        $pitches = [
            "Bonjour ! Je suis très enthousiaste à l'idée de collaborer avec vous. Ma communauté est très engagée et je crée du contenu authentique qui génère de l'interaction. J'ai déjà travaillé avec plusieurs marques locales avec d'excellents résultats.",
            "Salut ! J'adore votre marque et vos valeurs. Mon contenu se concentre sur la qualité et l'authenticité, ce qui correspond parfaitement à votre image. Je serais ravi(e) de présenter vos produits à ma communauté active.",
            "Hello ! Je suis spécialisé(e) dans ce domaine depuis plusieurs années. Ma communauté me fait confiance pour mes recommandations honnêtes. Je peux créer du contenu créatif et impactant pour votre campagne.",
            "Bonjour ! Très intéressé(e) par cette collaboration. J'ai une audience fidèle et engagée qui correspond à votre cible. Mon taux d'engagement est excellent et je m'engage à livrer du contenu de qualité.",
            "Salut ! Cette opportunité m'intéresse beaucoup. Je crée du contenu original et tendance qui résonne avec ma communauté. J'ai de l'expérience dans ce type de campagne et je suis motivé(e) pour ce projet.",
        ];

        $applicationsCreated = 0;

        // Create 2-3 applications per opportunity
        foreach ($opportunities as $opp) {
            $numApplications = rand(2, min(3, $influencers->count()));
            $selectedInfluencers = $influencers->random($numApplications);

            foreach ($selectedInfluencers as $influencer) {
                // Check if influencer is eligible
                if (!$opp->isEligible($influencer)) {
                    continue;
                }

                $status = match(rand(0, 3)) {
                    0 => 'pending',    // 25%
                    1 => 'accepted',   // 25%
                    2 => 'pending',    // 25%
                    3 => 'pending',    // 25%
                };

                Application::create([
                    'opportunity_id' => $opp->id,
                    'user_id' => $influencer->id,
                    'pitch' => $pitches[array_rand($pitches)],
                    'proposed_budget' => rand((int)($opp->budget_min * 0.9), $opp->budget_max),
                    'status' => $status,
                    'reviewed_at' => $status !== 'pending' ? now()->subDays(rand(1, 5)) : null,
                ]);

                $applicationsCreated++;
            }
        }

        $this->command->info('✅ Applications seeded: ' . $applicationsCreated . ' applications');
    }
}
