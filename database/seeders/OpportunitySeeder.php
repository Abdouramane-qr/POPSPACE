<?php

namespace Database\Seeders;

use App\Models\Opportunity;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class OpportunitySeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('📢 Creating opportunities...');

        $brands = User::whereHas('profile', function($q) {
            $q->where('profession', 'entrepreneur');
        })->get();

        $opportunities = [
            [
                'title' => 'Promotion Smartphone TechStore',
                'description' => 'Nous lançons le nouveau smartphone X Pro et recherchons des influenceurs tech pour promouvoir ses fonctionnalités innovantes. Créez du contenu engageant montrant les performances exceptionnelles de ce smartphone.',
                'campaign_type' => 'post',
                'sector' => 'tech',
                'budget_min' => 15000,
                'budget_max' => 25000,
                'deadline' => now()->addDays(15),
                'spots_total' => 3,
                'requirements' => [
                    'min_followers' => 10000,
                    'platforms' => ['instagram', 'facebook'],
                    'engagement_min' => 7.0,
                ],
                'deliverables' => [
                    ['id' => Str::uuid(), 'type' => 'Post Instagram', 'description' => '1 post avec le produit', 'status' => 'pending'],
                    ['id' => Str::uuid(), 'type' => 'Story', 'description' => '3 stories montrant les features', 'status' => 'pending'],
                ],
                'is_featured' => true,
            ],
            [
                'title' => 'Lancement Produits Bio NaturaBF',
                'description' => 'NaturaBF lance sa nouvelle gamme de produits cosmétiques bio. Nous cherchons des influenceuses beauté pour présenter nos produits naturels à base de beurre de karité burkinabé.',
                'campaign_type' => 'video',
                'sector' => 'beaute',
                'budget_min' => 20000,
                'budget_max' => 35000,
                'deadline' => now()->addDays(20),
                'spots_total' => 2,
                'requirements' => [
                    'min_followers' => 8000,
                    'platforms' => ['instagram', 'snapchat'],
                    'engagement_min' => 8.0,
                ],
                'deliverables' => [
                    ['id' => Str::uuid(), 'type' => 'Vidéo Instagram', 'description' => 'Tutoriel beauté avec les produits', 'status' => 'pending'],
                    ['id' => Str::uuid(), 'type' => 'Reel', 'description' => 'Reel tendance avec les produits', 'status' => 'pending'],
                ],
                'is_featured' => true,
            ],
            [
                'title' => 'Fashion Week Ouaga - Défilé 2025',
                'description' => 'Couverture de la Fashion Week Ouagadougou 2025. Partagez l\'ambiance, les créations des designers locaux et l\'énergie de l\'événement avec votre communauté.',
                'campaign_type' => 'event',
                'sector' => 'mode',
                'budget_min' => 30000,
                'budget_max' => 50000,
                'deadline' => now()->addDays(30),
                'spots_total' => 5,
                'requirements' => [
                    'min_followers' => 12000,
                    'platforms' => ['instagram', 'snapchat'],
                    'engagement_min' => 7.5,
                ],
                'deliverables' => [
                    ['id' => Str::uuid(), 'type' => 'Stories live', 'description' => 'Minimum 10 stories pendant l\'événement', 'status' => 'pending'],
                    ['id' => Str::uuid(), 'type' => 'Post', 'description' => '2 posts avec les meilleurs moments', 'status' => 'pending'],
                ],
                'is_featured' => false,
            ],
            [
                'title' => 'Challenge Fitness 30 Jours',
                'description' => 'Rejoignez notre challenge fitness et motivez votre communauté à adopter un mode de vie sain. Partagez vos séances d\'entraînement et vos conseils nutrition.',
                'campaign_type' => 'story',
                'sector' => 'sport',
                'budget_min' => 10000,
                'budget_max' => 15000,
                'deadline' => now()->addDays(35),
                'spots_total' => 4,
                'requirements' => [
                    'min_followers' => 5000,
                    'platforms' => ['instagram'],
                    'engagement_min' => 8.5,
                ],
                'deliverables' => [
                    ['id' => Str::uuid(), 'type' => 'Stories quotidiennes', 'description' => '1 story par jour pendant 30 jours', 'status' => 'pending'],
                ],
                'is_featured' => false,
            ],
            [
                'title' => 'Restaurant Saveurs d\'Afrique - Nouvelle Carte',
                'description' => 'Découvrez et faites découvrir notre nouvelle carte inspirée de la cuisine traditionnelle burkinabé revisitée. Venez déguster et partager votre expérience culinaire.',
                'campaign_type' => 'post',
                'sector' => 'food',
                'budget_min' => 12000,
                'budget_max' => 18000,
                'deadline' => now()->addDays(10),
                'spots_total' => 3,
                'requirements' => [
                    'min_followers' => 7000,
                    'platforms' => ['instagram', 'whatsapp'],
                    'engagement_min' => 7.0,
                ],
                'deliverables' => [
                    ['id' => Str::uuid(), 'type' => 'Post', 'description' => '2 posts avec les plats', 'status' => 'pending'],
                    ['id' => Str::uuid(), 'type' => 'Story', 'description' => 'Story de l\'expérience au restaurant', 'status' => 'pending'],
                ],
                'is_featured' => false,
            ],
            [
                'title' => 'Formation Entrepreneuriat Jeunes - Inscription',
                'description' => 'Programme de formation gratuit pour jeunes entrepreneurs. Aidez-nous à toucher un maximum de jeunes burkinabé intéressés par l\'entrepreneuriat.',
                'campaign_type' => 'post',
                'sector' => 'education',
                'budget_min' => 8000,
                'budget_max' => 12000,
                'deadline' => now()->addDays(12),
                'spots_total' => 2,
                'requirements' => [
                    'min_followers' => 6000,
                    'platforms' => ['instagram', 'facebook'],
                    'engagement_min' => 6.5,
                ],
                'deliverables' => [
                    ['id' => Str::uuid(), 'type' => 'Post', 'description' => '1 post avec infos inscription', 'status' => 'pending'],
                    ['id' => Str::uuid(), 'type' => 'Story', 'description' => 'Stories avec témoignages', 'status' => 'pending'],
                ],
                'is_featured' => false,
            ],
        ];

        foreach ($opportunities as $index => $oppData) {
            $brand = $brands->skip($index % $brands->count())->first();

            Opportunity::create(array_merge($oppData, [
                'brand_id' => $brand->id,
                'status' => 'active',
                'published_at' => now(),
                'currency' => 'FCFA',
                'spots_filled' => 0,
            ]));

            $this->command->info('✓ Opportunity created: ' . $oppData['title']);
        }

        $this->command->info('✅ Opportunities seeded: 6 campaigns');
    }
}
