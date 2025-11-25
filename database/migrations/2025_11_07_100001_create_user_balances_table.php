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
        $uuidDefault = $isPgsql ? DB::raw('gen_random_uuid()') : null;

        Schema::create('user_balances', function (Blueprint $table) use ($uuidDefault) {
            $id = $table->uuid('id')->primary();
            if ($uuidDefault) {
                $id->default($uuidDefault);
            }
            $table->uuid('user_id')->unique()->comment('Utilisateur propriétaire du solde');
            $table->integer('available_balance')->default(0)->comment('Solde disponible en FCFA');
            $table->integer('pending_balance')->default(0)->comment('Gains en attente de validation en FCFA');
            $table->integer('total_earned')->default(0)->comment('Total gagné historique en FCFA');
            $table->integer('total_withdrawn')->default(0)->comment('Total retiré historique en FCFA');
            $table->timestamp('last_transaction_at')->nullable();
            $table->timestamps();

            // Foreign key
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');

            // Indexes
            $table->index('user_id');
            $table->index('last_transaction_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_balances');
    }
};
