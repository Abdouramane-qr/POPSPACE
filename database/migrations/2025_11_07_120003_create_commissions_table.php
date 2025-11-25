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
            DB::statement("CREATE TYPE commission_status AS ENUM ('pending', 'paid', 'cancelled')");
        }

        $uuidDefault = $isPgsql ? DB::raw('gen_random_uuid()') : null;

        Schema::create('commissions', function (Blueprint $table) use ($uuidDefault) {
            $id = $table->uuid('id')->primary();
            if ($uuidDefault) {
                $id->default($uuidDefault);
            }
            $table->uuid('parrainage_id')->comment('Relation de parrainage');
            $table->uuid('payment_id')->comment('Paiement source du filleul');
            $table->integer('filleul_earnings')->comment('Montant gagné par le filleul en FCFA');
            $table->decimal('commission_rate', 5, 2)->comment('Taux de commission appliqué en % (ex: 10.00)');
            $table->integer('commission_amount')->comment('Montant commission du parrain en FCFA');
            $table->timestamp('paid_at')->nullable()->comment('Date de paiement effectif');
            $table->string('status')->default('pending');
            $table->timestamps();

            // Foreign keys
            $table->foreign('parrainage_id')->references('id')->on('parrainages')->onDelete('cascade');
            $table->foreign('payment_id')->references('id')->on('payments')->onDelete('cascade');

            // Indexes
            $table->index('parrainage_id');
            $table->index('payment_id');
            $table->index('created_at');
            $table->index('status');
            $table->index(['parrainage_id', 'status']);
        });

        if ($isPgsql) {
            DB::statement("ALTER TABLE commissions ALTER COLUMN status DROP DEFAULT");
            DB::statement("ALTER TABLE commissions ALTER COLUMN status TYPE commission_status USING status::text::commission_status");
            DB::statement("ALTER TABLE commissions ALTER COLUMN status SET DEFAULT 'pending'");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('commissions');
        if (DB::connection()->getDriverName() === 'pgsql') {
            DB::statement('DROP TYPE IF EXISTS commission_status');
        }
    }
};
