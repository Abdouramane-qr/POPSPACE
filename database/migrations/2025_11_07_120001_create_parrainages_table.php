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
        // Create parrainage_status enum
        DB::statement("CREATE TYPE parrainage_status AS ENUM ('active', 'inactive', 'suspended')");

        Schema::create('parrainages', function (Blueprint $table) {
            $table->uuid('id')->primary()->default(DB::raw('gen_random_uuid()'));
            $table->uuid('parrain_id')->comment('POP PARRAIN qui a parrainé');
            $table->uuid('filleul_id')->unique()->comment('Influenceur parrainé (un seul parrain par filleul)');
            $table->uuid('invitation_code_id')->comment('Code POPP utilisé');
            $table->decimal('commission_rate', 5, 2)->default(10.00)->comment('Taux de commission en % (ex: 10.00 = 10%)');
            $table->timestamp('parrainee_at')->useCurrent()->comment('Date du parrainage');
            $table->timestamps();

            // Foreign keys
            $table->foreign('parrain_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('filleul_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('invitation_code_id')->references('id')->on('invitation_codes')->onDelete('cascade');

            // Indexes
            $table->index('parrain_id');
            $table->index('filleul_id');
            $table->index('invitation_code_id');
            $table->index('parrainee_at');
        });

        // Add enum column with proper type and default
        DB::statement("ALTER TABLE parrainages ADD COLUMN status parrainage_status NOT NULL DEFAULT 'active'");

        // Add index on status
        DB::statement("CREATE INDEX parrainages_status_index ON parrainages(status)");
        DB::statement("CREATE INDEX parrainages_parrain_status_index ON parrainages(parrain_id, status)");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('parrainages');
        DB::statement('DROP TYPE IF EXISTS parrainage_status');
    }
};
