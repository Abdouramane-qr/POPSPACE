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
        Schema::create('popstars', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('nom');
            $table->string('prenoms');
            $table->string('pseudonyme')->nullable();
            $table->string('photo_url')->nullable();
            $table->string('email')->unique();
            $table->string('pays', 5)->default('BF');
            $table->string('ville')->nullable();
            $table->string('whatsapp_number')->nullable();
            $table->string('payment_account')->nullable();
            $table->integer('fee_visual')->default(0);
            $table->integer('fee_video')->default(0);
            $table->enum('category', [
                'personnalite_publique',
                'personnalite_religieuse',
                'artiste_musicien',
                'artiste_culturel',
                'influenceur_generaliste',
                'influenceur_mode',
            ])->nullable();
            $table->enum('status', ['active', 'inactive', 'suspended'])->default('active');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('popstars');
    }
};
