<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $isPgsql = DB::connection()->getDriverName() === 'pgsql';

        // Create enums only for PostgreSQL
        if ($isPgsql) {
            DB::statement("CREATE TYPE campaign_type AS ENUM ('story', 'post', 'video', 'event')");
            DB::statement("CREATE TYPE opportunity_status AS ENUM ('draft', 'active', 'paused', 'completed', 'cancelled')");
        }

        $uuidDefault = $isPgsql ? DB::raw('gen_random_uuid()') : null;

        Schema::create('opportunities', function (Blueprint $table) use ($isPgsql, $uuidDefault) {
            $id = $table->uuid('id')->primary();
            if ($uuidDefault) {
                $id->default($uuidDefault);
            }
            $table->uuid('brand_id');
            $table->string('title');
            $table->text('description');
            $table->string('sector'); // tech, mode, beaute, food, sport, education
            $table->integer('budget_min')->comment('Budget minimum en FCFA');
            $table->integer('budget_max')->comment('Budget maximum en FCFA');
            $table->string('currency')->default('FCFA');
            $table->timestamp('deadline');
            $table->integer('spots_total')->default(1)->comment('Nombre total de places');
            $table->integer('spots_filled')->default(0)->comment('Nombre de places occupées');
            $table->jsonb('requirements')->nullable()->comment('Critères: min_followers, platforms[], engagement_min');
            $table->jsonb('deliverables')->nullable()->comment('Livrables attendus: [{type, description, deadline}]');
            $table->jsonb('target_audience')->nullable()->comment('Cible: {age, gender, location, interests}');
            $table->boolean('is_featured')->default(false);
            $table->timestamp('published_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();
            $table->string('campaign_type')->default('story');
            $table->string('status')->default('active');

            // Foreign keys
            $table->foreign('brand_id')->references('id')->on('users')->onDelete('cascade');

            // Indexes
            $table->index('brand_id');
            $table->index('sector');
            $table->index('deadline');
            $table->index('is_featured');
            $table->index('created_at');
            $table->index('campaign_type');
            $table->index('status');
        });

        if ($isPgsql) {
            // Convert string columns to enums and restore defaults for Postgres
            DB::statement("ALTER TABLE opportunities ALTER COLUMN campaign_type DROP DEFAULT");
            DB::statement("ALTER TABLE opportunities ALTER COLUMN campaign_type TYPE campaign_type USING campaign_type::text::campaign_type");
            DB::statement("ALTER TABLE opportunities ALTER COLUMN campaign_type SET DEFAULT 'story'");

            DB::statement("ALTER TABLE opportunities ALTER COLUMN status DROP DEFAULT");
            DB::statement("ALTER TABLE opportunities ALTER COLUMN status TYPE opportunity_status USING status::text::opportunity_status");
            DB::statement("ALTER TABLE opportunities ALTER COLUMN status SET DEFAULT 'active'");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('opportunities');
        if (DB::connection()->getDriverName() === 'pgsql') {
            DB::statement('DROP TYPE IF EXISTS campaign_type');
            DB::statement('DROP TYPE IF EXISTS opportunity_status');
        }
    }
};
