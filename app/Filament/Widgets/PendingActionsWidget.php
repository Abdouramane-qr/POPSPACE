<?php

namespace App\Filament\Widgets;

use App\Models\Opportunity;
use App\Models\PaymentRequest;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class PendingActionsWidget extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $pendingUsers = User::where('status', 'pending')->count();
        $pendingPayments = PaymentRequest::where('status', 'pending')->count();
        $draftOpportunities = Opportunity::where('status', 'draft')->count();

        return [
            Stat::make('Comptes à valider', number_format($pendingUsers, 0, ',', ' '))
                ->description('Utilisateurs en attente')
                ->descriptionIcon('heroicon-m-user-plus')
                ->color($pendingUsers > 0 ? 'warning' : 'success')
                ->chart([$pendingUsers]),

            Stat::make('Retraits en attente', number_format($pendingPayments, 0, ',', ' '))
                ->description('Payment requests pending')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color($pendingPayments > 0 ? 'danger' : 'success')
                ->chart([$pendingPayments]),

            Stat::make('Opportunités brouillon', number_format($draftOpportunities, 0, ',', ' '))
                ->description('Campagnes à publier')
                ->descriptionIcon('heroicon-m-megaphone')
                ->color($draftOpportunities > 0 ? 'primary' : 'success')
                ->chart([$draftOpportunities]),
        ];
    }
}
