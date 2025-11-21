<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\UserProfile;
use App\Models\SocialAccount;
use App\Models\UserRole;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('👥 Creating users...');

        // 1. Create ADMIN user
        $admin = User::create([
            'email' => 'admin@popspace.bf',
            'pseudonyme' => 'Admin POPSPACE',
            'password' => Hash::make('password'),
            'status' => 'active',
            'email_verified' => true,
            'profile_completed' => true,
        ]);

        UserProfile::create([
            'user_id' => $admin->id,
            'nom' => 'OUEDRAOGO',
            'prenoms' => 'Amidou',
            'annee_naissance' => 1990,
            'pays' => 'BF',
            'ville' => 'Ouagadougou',
            'quartier' => 'Ouaga 2000',
            'profession' => 'fonctionnaire',
        ]);

        UserRole::create(['user_id' => $admin->id, 'role' => 'admin']);
        $this->command->info('✓ Admin created: admin@popspace.bf');

        // 2. Create BRANDS
        $brands = [
            [
                'email' => 'brand1@example.bf',
                'pseudonyme' => 'TechStore BF',
                'nom' => 'KONE',
                'prenoms' => 'Mariama',
                'ville' => 'Ouagadougou',
            ],
            [
                'email' => 'brand2@example.bf',
                'pseudonyme' => 'NaturaBF',
                'nom' => 'TRAORE',
                'prenoms' => 'Ibrahim',
                'ville' => 'Bobo-Dioulasso',
            ],
            [
                'email' => 'brand3@example.bf',
                'pseudonyme' => 'Fashion Ouaga',
                'nom' => 'SAWADOGO',
                'prenoms' => 'Fatou',
                'ville' => 'Ouagadougou',
            ],
        ];

        foreach ($brands as $brandData) {
            $brand = User::create([
                'email' => $brandData['email'],
                'pseudonyme' => $brandData['pseudonyme'],
                'password' => Hash::make('password'),
                'status' => 'active',
                'email_verified' => true,
                'profile_completed' => true,
            ]);

            UserProfile::create([
                'user_id' => $brand->id,
                'nom' => $brandData['nom'],
                'prenoms' => $brandData['prenoms'],
                'pays' => 'BF',
                'ville' => $brandData['ville'],
                'profession' => 'entrepreneur',
            ]);

            $this->command->info('✓ Brand created: ' . $brandData['email']);
        }

        // 3. Create INFLUENCERS
        $influencers = [
            [
                'email' => 'influencer1@example.bf',
                'pseudonyme' => 'Aïcha_Style',
                'nom' => 'ZONGO',
                'prenoms' => 'Aïcha',
                'ville' => 'Ouagadougou',
                'followers' => 15000,
                'engagement' => 8.5,
                'platforms' => ['instagram', 'snapchat'],
            ],
            [
                'email' => 'influencer2@example.bf',
                'pseudonyme' => 'Karim_Tech',
                'nom' => 'BARRY',
                'prenoms' => 'Karim',
                'ville' => 'Bobo-Dioulasso',
                'followers' => 22000,
                'engagement' => 9.2,
                'platforms' => ['instagram', 'facebook'],
            ],
            [
                'email' => 'influencer3@example.bf',
                'pseudonyme' => 'Fanta_Beauty',
                'nom' => 'COMPAORE',
                'prenoms' => 'Fanta',
                'ville' => 'Ouagadougou',
                'followers' => 8500,
                'engagement' => 7.8,
                'platforms' => ['instagram', 'snapchat', 'whatsapp'],
            ],
            [
                'email' => 'influencer4@example.bf',
                'pseudonyme' => 'Moussa_Sport',
                'nom' => 'DIALLO',
                'prenoms' => 'Moussa',
                'ville' => 'Koudougou',
                'followers' => 18000,
                'engagement' => 8.9,
                'platforms' => ['instagram', 'facebook', 'snapchat'],
            ],
            [
                'email' => 'influencer5@example.bf',
                'pseudonyme' => 'Salimata_Food',
                'nom' => 'KABORE',
                'prenoms' => 'Salimata',
                'ville' => 'Ouagadougou',
                'followers' => 12000,
                'engagement' => 9.5,
                'platforms' => ['instagram', 'whatsapp'],
            ],
        ];

        foreach ($influencers as $influencerData) {
            $influencer = User::create([
                'email' => $influencerData['email'],
                'pseudonyme' => $influencerData['pseudonyme'],
                'password' => Hash::make('password'),
                'status' => 'active',
                'email_verified' => true,
                'profile_completed' => true,
            ]);

            UserProfile::create([
                'user_id' => $influencer->id,
                'nom' => $influencerData['nom'],
                'prenoms' => $influencerData['prenoms'],
                'annee_naissance' => rand(1995, 2003),
                'pays' => 'BF',
                'ville' => $influencerData['ville'],
                'profession' => rand(0, 1) ? 'eleve' : 'entrepreneur',
                'total_followers' => $influencerData['followers'],
                'engagement_score' => $influencerData['engagement'],
            ]);

            // Create social accounts
            foreach ($influencerData['platforms'] as $platform) {
                $followers = match($platform) {
                    'instagram' => (int)($influencerData['followers'] * 0.6),
                    'snapchat' => (int)($influencerData['followers'] * 0.25),
                    'facebook' => (int)($influencerData['followers'] * 0.1),
                    'whatsapp' => (int)($influencerData['followers'] * 0.05),
                    default => 0,
                };

                SocialAccount::create([
                    'user_id' => $influencer->id,
                    'platform' => $platform,
                    'platform_username' => $influencerData['pseudonyme'],
                    'followers_count' => $followers,
                    'is_verified' => rand(0, 1) == 1,
                ]);
            }

            $this->command->info('✓ Influencer created: ' . $influencerData['email'] . ' (' . number_format($influencerData['followers']) . ' followers)');
        }

        $this->command->info('✅ Users seeded: 1 admin, 3 brands, 5 influencers');
    }
}
