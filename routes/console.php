<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use App\Console\Commands\PromoteSuperAdmin;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('user:promote-super-admin {email}', function (string $email) {
    $this->call(PromoteSuperAdmin::class, ['email' => $email]);
})->purpose('Attribuer le rôle super_admin à un utilisateur par email');
