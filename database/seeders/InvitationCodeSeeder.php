<?php

namespace Database\Seeders;

use App\Models\InvitationCode;
use Illuminate\Database\Seeder;

class InvitationCodeSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('🎫 Creating invitation codes...');

        $codes = [
            ['code' => 'POPSPACE2025', 'max_uses' => 100, 'status' => 'unused'],
            ['code' => 'INFLUENCER', 'max_uses' => 50, 'status' => 'unused'],
            ['code' => 'WELCOME', 'max_uses' => 20, 'current_uses' => 5, 'status' => 'unused'],
            ['code' => 'EXPIRED123', 'max_uses' => 10, 'status' => 'expired', 'expires_at' => now()->subDays(10)],
        ];

        foreach ($codes as $codeData) {
            InvitationCode::create(array_merge([
                'expires_at' => now()->addMonths(3),
                'current_uses' => 0,
            ], $codeData));

            $this->command->info('✓ Code created: ' . $codeData['code']);
        }

        $this->command->info('✅ Invitation codes seeded');
    }
}
