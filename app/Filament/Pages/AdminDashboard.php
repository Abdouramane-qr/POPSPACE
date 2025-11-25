<?php

namespace App\Filament\Pages;

use App\Filament\Widgets\AdminStatsWidget;
use App\Filament\Widgets\PendingActionsWidget;
use App\Filament\Widgets\SocialMediaViewsWidget;
use Filament\Pages\Dashboard as BaseDashboard;
use BackedEnum;

class AdminDashboard extends BaseDashboard
{
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-home';

    protected static ?string $title = 'Dashboard Admin';

    protected static ?string $navigationLabel = 'Dashboard';

    protected static ?string $slug = 'dashboard';

    protected function getHeaderWidgets(): array
    {
        return [
            AdminStatsWidget::class,
            PendingActionsWidget::class,
            SocialMediaViewsWidget::class,
        ];
    }
}
