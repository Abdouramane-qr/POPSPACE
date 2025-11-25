<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Event;
use App\Services\Payments\PaymentGateway;
use App\Services\Payments\BceaoPispiGateway;

// PopSpace Events
use App\Events\ParrainCreated;
use App\Events\FilleulRegistered;
use App\Events\PaymentCompleted;
use App\Events\CommissionCreated;
use App\Events\CommissionPaid;

// PopSpace Listeners
use App\Listeners\GenerateMasterCodeForParrain;
use App\Listeners\NotifyParrainNewFilleul;
use App\Listeners\CreateCommissionForParrain;
use App\Listeners\NotifyParrainCommissionEarned;
use App\Listeners\UpdateParrainBalance;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(PaymentGateway::class, BceaoPispiGateway::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // PopSpace Parrainage System Events

        // Quand un parrain est créé → Générer code master + envoyer email
        Event::listen(
            ParrainCreated::class,
            [GenerateMasterCodeForParrain::class, 'handle']
        );

        Event::listen(
            FilleulRegistered::class,
            [NotifyParrainNewFilleul::class, 'handle']
        );

        Event::listen(
            PaymentCompleted::class,
            [CreateCommissionForParrain::class, 'handle']
        );

        Event::listen(
            CommissionCreated::class,
            [NotifyParrainCommissionEarned::class, 'handle']
        );

        Event::listen(
            CommissionPaid::class,
            [UpdateParrainBalance::class, 'handle']
        );
    }
}
