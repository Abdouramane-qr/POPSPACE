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
        // Create commission_status enum
        DB::statement("CREATE TYPE commission_status AS ENUM ('pending', 'paid', 'cancelled')");

        Schema::create('commissions', function (Blueprint $table) {
            $table->uuid('id')->primary()->default(DB::raw('gen_random_uuid()'));
            $table->uuid('parrainage_id')->comment('Relation de parrainage');
            $table->uuid('payment_id')->comment('Paiement source du filleul');
            $table->integer('filleul_earnings')->comment('Montant gagné par le filleul en FCFA');
            $table->decimal('commission_rate', 5, 2)->comment('Taux de commission appliqué en % (ex: 10.00)');
            $table->integer('commission_amount')->comment('Montant commission du parrain en FCFA');
            $table->timestamp('paid_at')->nullable()->comment('Date de paiement effectif');
            $table->timestamps();

            // Foreign keys
            $table->foreign('parrainage_id')->references('id')->on('parrainages')->onDelete('cascade');
            $table->foreign('payment_id')->references('id')->on('payments')->onDelete('cascade');

            // Indexes
            $table->index('parrainage_id');
            $table->index('payment_id');
            $table->index('created_at');
        });

        // Add enum column with proper type and default
        DB::statement("ALTER TABLE commissions ADD COLUMN status commission_status NOT NULL DEFAULT 'pending'");

        // Add indexes on enum columns and composite
        DB::statement("CREATE INDEX commissions_status_index ON commissions(status)");
        DB::statement("CREATE INDEX commissions_parrainage_status_index ON commissions(parrainage_id, status)");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('commissions');
        DB::statement('DROP TYPE IF EXISTS commission_status');
    }
};
