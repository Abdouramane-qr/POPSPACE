<?php

namespace App\Filament\Widgets;

use App\Models\SocialAccount;
use App\Models\SocialMediaView;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\DB;

class SocialMediaViewsWidget extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        // Vues du jour (table dédiée). Fallback sur SocialAccount si aucune donnée datée.
        $todayViewsByPlatform = SocialMediaView::select('platform', DB::raw('SUM(views) as total_views'))
            ->whereDate('viewed_on', now()->toDateString())
            ->groupBy('platform')
            ->pluck('total_views', 'platform')
            ->toArray();

        // Fallback si aucune donnée quotidienne n'est présente
        if (empty($todayViewsByPlatform)) {
            $todayViewsByPlatform = SocialAccount::select('platform', DB::raw('SUM(story_views_count) as total_views'))
                ->where('is_active', true)
                ->groupBy('platform')
                ->pluck('total_views', 'platform')
                ->toArray();
        }

        // Plateformes principales (vues du jour)
        $snapchatViews = $todayViewsByPlatform['snapchat'] ?? 0;
        $whatsappViews = $todayViewsByPlatform['whatsapp'] ?? 0;
        $instagramViews = $todayViewsByPlatform['instagram'] ?? 0;
        $facebookViews = $todayViewsByPlatform['facebook'] ?? 0;
        $youtubeViews = $todayViewsByPlatform['youtube'] ?? 0;

        // Totaux
        $totalViewsToday = array_sum($todayViewsByPlatform);
        $totalViewsAllTime = SocialMediaView::sum('views');
        if ($totalViewsAllTime === 0) {
            $totalViewsAllTime = SocialAccount::sum('story_views_count');
        }
        $totalViews = $totalViewsAllTime;

        return [
            Stat::make('Vues du jour', number_format($totalViewsToday, 0, ',', ' '))
                ->description('Toutes plateformes aujourd’hui')
                ->descriptionIcon('heroicon-o-sparkles')
                ->color('primary')
                ->chart([
                    intval($totalViewsToday * 0.6),
                    intval($totalViewsToday * 0.7),
                    intval($totalViewsToday * 0.8),
                    intval($totalViewsToday * 0.9),
                    $totalViewsToday,
                ]),

            Stat::make('Snapchat', number_format($snapchatViews, 0, ',', ' '))
                ->description('Vues totales Snapchat')
                ->descriptionIcon('heroicon-o-camera')
                ->color('warning')
                ->chart([
                    intval($snapchatViews * 0.7),
                    intval($snapchatViews * 0.75),
                    intval($snapchatViews * 0.8),
                    intval($snapchatViews * 0.85),
                    intval($snapchatViews * 0.9),
                    intval($snapchatViews * 0.95),
                    $snapchatViews
                ]),

            Stat::make('WhatsApp', number_format($whatsappViews, 0, ',', ' '))
                ->description('Vues totales WhatsApp')
                ->descriptionIcon('heroicon-o-chat-bubble-left-right')
                ->color('success')
                ->chart([
                    intval($whatsappViews * 0.7),
                    intval($whatsappViews * 0.75),
                    intval($whatsappViews * 0.8),
                    intval($whatsappViews * 0.85),
                    intval($whatsappViews * 0.9),
                    intval($whatsappViews * 0.95),
                    $whatsappViews
                ]),

            Stat::make('Instagram', number_format($instagramViews, 0, ',', ' '))
                ->description('Vues totales Instagram')
                ->descriptionIcon('heroicon-o-photo')
                ->color('danger')
                ->chart([
                    intval($instagramViews * 0.7),
                    intval($instagramViews * 0.75),
                    intval($instagramViews * 0.8),
                    intval($instagramViews * 0.85),
                    intval($instagramViews * 0.9),
                    intval($instagramViews * 0.95),
                    $instagramViews
                ]),

            Stat::make('Facebook', number_format($facebookViews, 0, ',', ' '))
                ->description('Vues totales Facebook')
                ->descriptionIcon('heroicon-o-user-group')
                ->color('primary')
                ->chart([
                    intval($facebookViews * 0.7),
                    intval($facebookViews * 0.75),
                    intval($facebookViews * 0.8),
                    intval($facebookViews * 0.85),
                    intval($facebookViews * 0.9),
                    intval($facebookViews * 0.95),
                    $facebookViews
                ]),

            Stat::make('YouTube', number_format($youtubeViews, 0, ',', ' '))
                ->description('Vues totales YouTube')
                ->descriptionIcon('heroicon-o-play')
                ->color('danger')
                ->chart([
                    intval($youtubeViews * 0.7),
                    intval($youtubeViews * 0.75),
                    intval($youtubeViews * 0.8),
                    intval($youtubeViews * 0.85),
                    intval($youtubeViews * 0.9),
                    intval($youtubeViews * 0.95),
                    $youtubeViews
                ]),

            Stat::make('Total Toutes Plateformes', number_format($totalViews, 0, ',', ' '))
                ->description('Vues cumulées sur tous les réseaux (all time)')
                ->descriptionIcon('heroicon-o-chart-bar')
                ->color('success')
                ->chart([
                    intval($totalViewsAllTime * 0.7),
                    intval($totalViewsAllTime * 0.75),
                    intval($totalViewsAllTime * 0.8),
                    intval($totalViewsAllTime * 0.85),
                    intval($totalViewsAllTime * 0.9),
                    intval($totalViewsAllTime * 0.95),
                    $totalViewsAllTime
                ]),
        ];
    }
}
