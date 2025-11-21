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
        // Create application_status enum
        DB::statement("CREATE TYPE application_status AS ENUM ('pending', 'accepted', 'rejected', 'withdrawn')");

        Schema::create('applications', function (Blueprint $table) {
            $table->uuid('id')->primary()->default(DB::raw('gen_random_uuid()'));
            $table->uuid('opportunity_id');
            $table->uuid('user_id')->comment('Influenceur qui candidate');
            $table->text('pitch')->nullable()->comment('Message de motivation de l\'influenceur');
            $table->integer('proposed_budget')->nullable()->comment('Budget proposé par l\'influenceur en FCFA');
            $table->jsonb('proposal_details')->nullable()->comment('Détails supplémentaires de la proposition');
            $table->text('admin_notes')->nullable()->comment('Notes de l\'admin lors de la révision');
            $table->uuid('reviewed_by')->nullable()->comment('Admin qui a révisé la candidature');
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();

            // Foreign keys
            $table->foreign('opportunity_id')->references('id')->on('opportunities')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('reviewed_by')->references('id')->on('users')->onDelete('set null');

            // Indexes
            $table->index('opportunity_id');
            $table->index('user_id');
            $table->index('reviewed_by');
            $table->index('created_at');

            // Unique constraint: un user ne peut candidater qu'une fois par opportunité
            $table->unique(['opportunity_id', 'user_id']);
        });

        // Add enum column with proper type and default
        DB::statement("ALTER TABLE applications ADD COLUMN status application_status NOT NULL DEFAULT 'pending'");

        // Add index on enum column
        DB::statement("CREATE INDEX applications_status_index ON applications(status)");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('applications');
        DB::statement('DROP TYPE IF EXISTS application_status');
    }
};
