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
            DB::statement("CREATE TYPE application_status AS ENUM ('pending', 'accepted', 'rejected', 'withdrawn')");
        }

        $uuidDefault = $isPgsql ? DB::raw('gen_random_uuid()') : null;

        Schema::create('applications', function (Blueprint $table) use ($uuidDefault) {
            $id = $table->uuid('id')->primary();
            if ($uuidDefault) {
                $id->default($uuidDefault);
            }
            $table->uuid('opportunity_id');
            $table->uuid('user_id')->comment('Influenceur qui candidate');
            $table->text('pitch')->nullable()->comment('Message de motivation de l\'influenceur');
            $table->integer('proposed_budget')->nullable()->comment('Budget proposé par l\'influenceur en FCFA');
            $table->jsonb('proposal_details')->nullable()->comment('Détails supplémentaires de la proposition');
            $table->text('admin_notes')->nullable()->comment('Notes de l\'admin lors de la révision');
            $table->uuid('reviewed_by')->nullable()->comment('Admin qui a révisé la candidature');
            $table->timestamp('reviewed_at')->nullable();
            $table->string('status')->default('pending');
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
            $table->index('status');

            // Unique constraint: un user ne peut candidater qu'une fois par opportunité
            $table->unique(['opportunity_id', 'user_id']);
        });

        if ($isPgsql) {
            DB::statement("ALTER TABLE applications ALTER COLUMN status DROP DEFAULT");
            DB::statement("ALTER TABLE applications ALTER COLUMN status TYPE application_status USING status::text::application_status");
            DB::statement("ALTER TABLE applications ALTER COLUMN status SET DEFAULT 'pending'");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('applications');
        if (DB::connection()->getDriverName() === 'pgsql') {
            DB::statement('DROP TYPE IF EXISTS application_status');
        }
    }
};
