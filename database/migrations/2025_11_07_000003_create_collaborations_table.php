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

        if ($isPgsql) {
            DB::statement("CREATE TYPE collaboration_status AS ENUM ('in_progress', 'completed', 'cancelled')");
            DB::statement("CREATE TYPE collaboration_payment_status AS ENUM ('pending', 'processing', 'paid')");
        }

        $uuidDefault = $isPgsql ? DB::raw('gen_random_uuid()') : null;

        Schema::create('collaborations', function (Blueprint $table) use ($uuidDefault) {
            $id = $table->uuid('id')->primary();
            if ($uuidDefault) {
                $id->default($uuidDefault);
            }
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
            $table->string('status')->default('in_progress');
            $table->string('payment_status')->default('pending');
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
            $table->index('status');
            $table->index('payment_status');
        });

        if ($isPgsql) {
            DB::statement("ALTER TABLE collaborations ALTER COLUMN status DROP DEFAULT");
            DB::statement("ALTER TABLE collaborations ALTER COLUMN status TYPE collaboration_status USING status::text::collaboration_status");
            DB::statement("ALTER TABLE collaborations ALTER COLUMN status SET DEFAULT 'in_progress'");

            DB::statement("ALTER TABLE collaborations ALTER COLUMN payment_status DROP DEFAULT");
            DB::statement("ALTER TABLE collaborations ALTER COLUMN payment_status TYPE collaboration_payment_status USING payment_status::text::collaboration_payment_status");
            DB::statement("ALTER TABLE collaborations ALTER COLUMN payment_status SET DEFAULT 'pending'");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('collaborations');
        if (DB::connection()->getDriverName() === 'pgsql') {
            DB::statement('DROP TYPE IF EXISTS collaboration_status');
            DB::statement('DROP TYPE IF EXISTS collaboration_payment_status');
        }
    }
};
