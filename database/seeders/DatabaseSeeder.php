<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->command->info('🌱 Starting database seeding...');

        $this->call([
            UserSeeder::class,
            InvitationCodeSeeder::class,
            OpportunitySeeder::class,
            ApplicationSeeder::class,
            CollaborationSeeder::class,
            PaymentSeeder::class,
        ]);

        $this->command->info('✅ Database seeded successfully!');
    }
}
