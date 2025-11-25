<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class PromoteSuperAdmin extends Command
{
    protected $signature = 'user:promote-super-admin {email}';

    protected $description = 'Ajouter le rôle super_admin à un utilisateur par email';

    public function handle(): int
    {
        $email = $this->argument('email');
        $user = User::where('email', $email)->first();

        if (! $user) {
            $this->error("Utilisateur introuvable pour l'email {$email}");
            return static::FAILURE;
        }

        $user->roles()->firstOrCreate(['role' => 'super_admin']);
        $this->info("Rôle super_admin ajouté à {$user->email}");

        return static::SUCCESS;
    }
}
