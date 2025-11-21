<?php

namespace App\Filament\Widgets;

use App\Models\User;
use App\Models\Collaboration;
use App\Models\Opportunity;
use App\Models\Payment;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class AdminStatsWidget extends BaseWidget
{
    protected static ?int $sort = 0;

    protected function getStats(): array
    {
        // Total Utilisateurs
        $totalUsers = User::count();

        // Posteurs Actifs (influenceurs avec status='active')
        $activePosters = User::whereDoesntHave('roles', function ($query) {
            $query->where('role', 'parrain')
                  ->orWhere('role', 'admin');
        })
        ->where('status', 'active')
        ->count();

        // Publications (collaborations complétées)
        $totalPublications = Collaboration::where('status', 'completed')->count();

        // Revenus FCFA (total des paiements de type 'earning' avec status 'completed')
        $totalRevenue = Payment::where('type', 'earning')
            ->where('status', 'completed')
            ->sum('amount');

        // Campagnes (total des opportunités)
        $totalCampaigns = Opportunity::count();

        return [
            Stat::make('Utilisateurs Total', number_format($totalUsers, 0, ',', ' '))
                ->description('Tous les utilisateurs inscrits')
                ->descriptionIcon('heroicon-m-users')
                ->color('primary')
                ->chart([120, 145, 167, 189, 203, 218, $totalUsers]),

            Stat::make('Posteurs Actifs', number_format($activePosters, 0, ',', ' '))
                ->description('Influenceurs actifs')
                ->descriptionIcon('heroicon-m-user-group')
                ->color('success')
                ->chart([30, 42, 56, 68, 82, 95, $activePosters]),

            Stat::make('Publications', number_format($totalPublications, 0, ',', ' '))
                ->description('Collaborations complétées')
                ->descriptionIcon('heroicon-m-document-text')
                ->color('info')
                ->chart([45, 58, 72, 89, 105, 120, $totalPublications]),

            Stat::make('Revenus FCFA', number_format($totalRevenue, 0, ',', ' '))
                ->description('Total des gains plateforme')
                ->descriptionIcon('heroicon-m-currency-dollar')
                ->color('warning')
                ->chart([50000, 68000, 82000, 95000, 108000, 125000, $totalRevenue]),

            Stat::make('Campagnes', number_format($totalCampaigns, 0, ',', ' '))
                ->description('Total des opportunités')
                ->descriptionIcon('heroicon-m-megaphone')
                ->color('primary')
                ->chart([8, 12, 18, 25, 32, 40, $totalCampaigns]),
        ];
    }
}
