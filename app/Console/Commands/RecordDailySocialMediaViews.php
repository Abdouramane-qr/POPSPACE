<?php

namespace App\Console\Commands;

use App\Models\SocialAccount;
use App\Models\SocialMediaView;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class RecordDailySocialMediaViews extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'popspace:record-daily-views {--date= : Date au format YYYY-MM-DD (défaut: aujourd\'hui)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Agrège les vues par plateforme (SocialAccount.story_views_count) et enregistre dans social_media_views pour la date donnée.';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $date = $this->option('date')
            ? Carbon::parse($this->option('date'))->toDateString()
            : now()->toDateString();

        $this->info("Aggregation des vues pour le {$date}...");

        $viewsByPlatform = SocialAccount::select('platform', DB::raw('SUM(story_views_count) as total_views'))
            ->where('is_active', true)
            ->groupBy('platform')
            ->pluck('total_views', 'platform')
            ->toArray();

        if (empty($viewsByPlatform)) {
            $this->warn('Aucune donnée SocialAccount trouvée.');
            return self::SUCCESS;
        }

        foreach ($viewsByPlatform as $platform => $views) {
            SocialMediaView::updateOrCreate(
                [
                    'platform' => $platform,
                    'viewed_on' => $date,
                ],
                [
                    'views' => (int) $views,
                ]
            );
        }

        $this->info('Données enregistrées :');
        foreach ($viewsByPlatform as $platform => $views) {
            $this->line("- {$platform}: {$views} vues");
        }

        return self::SUCCESS;
    }
}
