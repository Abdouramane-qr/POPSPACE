<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Create collaboration_status enum
        DB::statement("CREATE TYPE collaboration_status AS ENUM ('in_progress', 'completed', 'cancelled')");

        // Create collaboration_payment_status enum (renamed to avoid conflict)
        DB::statement("CREATE TYPE collaboration_payment_status AS ENUM ('pending', 'processing', 'paid')");

        Schema::create('collaborations', function (Blueprint $table) {
            $table->uuid('id')->primary()->default(DB::raw('gen_random_uuid()'));
            $table->uuid('application_id')->unique()->comment('Candidature acceptée qui a créé cette collaboration');
            $table->uuid('opportunity_id');
            $table->uuid('user_id')->comment('Influenceur');
            $table->uuid('brand_id')->comment('Marque');
            $table->integer('agreed_budget')->comment('Budget convenu en FCFA');
            $table->jsonb('deliverables_status')->nullable()->comment('Statut des livrables: [{id, type, description, status, submitted_at, proof_url, notes}]');
            $table->timestamp('payment_date')->nullable();
            $table->timestamp('contract_signed_at')->nullable();
            $table->timestamp('started_at')->useCurrent();
            $table->timestamp('completed_at')->nullable();
            $table->integer('rating_by_brand')->nullable()->comment('Note de 1 à 5');
            $table->integer('rating_by_influencer')->nullable()->comment('Note de 1 à 5');
            $table->text('review_by_brand')->nullable();
            $table->text('review_by_influencer')->nullable();
            $table->timestamps();

            // Foreign keys
            $table->foreign('application_id')->references('id')->on('applications')->onDelete('cascade');
            $table->foreign('opportunity_id')->references('id')->on('opportunities')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('brand_id')->references('id')->on('users')->onDelete('cascade');

            // Indexes
            $table->index('application_id');
            $table->index('opportunity_id');
            $table->index('user_id');
            $table->index('brand_id');
            $table->index('started_at');
            $table->index('completed_at');
            $table->index('created_at');
        });

        // Add enum columns with proper type and defaults
        DB::statement("ALTER TABLE collaborations ADD COLUMN status collaboration_status NOT NULL DEFAULT 'in_progress'");
        DB::statement("ALTER TABLE collaborations ADD COLUMN payment_status collaboration_payment_status NOT NULL DEFAULT 'pending'");

        // Add indexes on enum columns
        DB::statement("CREATE INDEX collaborations_status_index ON collaborations(status)");
        DB::statement("CREATE INDEX collaborations_payment_status_index ON collaborations(payment_status)");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('collaborations');
        DB::statement('DROP TYPE IF EXISTS collaboration_status');
        DB::statement('DROP TYPE IF EXISTS collaboration_payment_status');
    }
};
