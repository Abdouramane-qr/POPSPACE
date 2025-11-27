<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('user_profiles', function (Blueprint $table) {
            // Les colonnes peuvent déjà exister (ajoutées dans une migration précédente)
            if (! Schema::hasColumn('user_profiles', 'daily_views_quota')) {
                $table->integer('daily_views_quota')->default(0)->after('avatar_url');
            }

            if (! Schema::hasColumn('user_profiles', 'platform_views_quota')) {
                $table->json('platform_views_quota')->nullable()->after('daily_views_quota');
            }

            if (! Schema::hasColumn('user_profiles', 'estimated_earning')) {
                $table->integer('estimated_earning')->default(0)->after('platform_views_quota');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('user_profiles', function (Blueprint $table) {
            $columns = collect([
                'daily_views_quota',
                'platform_views_quota',
                'estimated_earning',
            ])->filter(fn (string $column) => Schema::hasColumn('user_profiles', $column))
                ->values()
                ->all();

            if (! empty($columns)) {
                $table->dropColumn($columns);
            }
        });
    }
};
