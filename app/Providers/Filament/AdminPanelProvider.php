<?php

namespace App\Providers\Filament;

use App\Filament\Pages\Auth\Login;
use Filament\Http\Middleware\Authenticate;
use Filament\Support\Facades\FilamentView;
use Illuminate\Support\Facades\Blade;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use App\Filament\Pages\AdminDashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use App\Filament\Widgets\AdminStatsWidget;
use App\Filament\Widgets\PendingActionsWidget;
use App\Filament\Widgets\SocialMediaViewsWidget;
use App\Filament\Widgets\PaymentsVsWithdrawalsChart;
use App\Filament\Widgets\PendingUsersTable;
use App\Filament\Widgets\PendingPaymentRequestsTable;
use Filament\Widgets\AccountWidget;
use Filament\Widgets\FilamentInfoWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function boot(): void
    {
        FilamentView::registerRenderHook(
            'panels::styles.after',
            fn (): string => Blade::render('<style>' . file_get_contents(resource_path('css/filament/admin-theme.css')) . '</style>'),
        );
    }

    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login(Login::class)
            // Branding POPSPACE
            ->brandName('POPSPACE Admin')
            ->brandLogo(asset('images/logo-popspace.svg'))
            ->brandLogoHeight('2.5rem')
            ->colors([
                'primary' => [
                    50 => '#e8f3ff',
                    100 => '#d1e7ff',
                    200 => '#abd6ff',
                    300 => '#74bdff',
                    400 => '#3d9dff',
                    500 => '#217EFD', // Couleur principale POPSPACE
                    600 => '#1a66d9',
                    700 => '#1350b0',
                    800 => '#0d3d87',
                    900 => '#082a5e',
                    950 => '#041635',
                ],
                'success' => Color::Green,
                'warning' => Color::Orange,
                'danger' => Color::Red,
            ])
            // Couleurs personnalisées supplémentaires
            ->font('Inter')
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                AdminDashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([
                AdminStatsWidget::class,
                PendingActionsWidget::class,
                PendingUsersTable::class,
                PendingPaymentRequestsTable::class,
                SocialMediaViewsWidget::class,
                PaymentsVsWithdrawalsChart::class,
                AccountWidget::class,
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ])
            // Configuration supplémentaire pour le branding
            ->sidebarCollapsibleOnDesktop()
            ->navigationGroups([
                'Utilisateurs',
                'Contenu',
                'Paiements',
                'Parrainage',
                'Marketing',
                'PopStars',
            ])
            ->favicon(asset('images/favicon-popspace.svg'));
    }
}
