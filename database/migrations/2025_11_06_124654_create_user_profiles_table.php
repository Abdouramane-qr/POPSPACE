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
        Schema::create('user_profiles', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('user_id')->unique();
            $table->string('nom');
            $table->string('prenoms');
            $table->integer('annee_naissance')->nullable();
            $table->string('pays')->default('BF');
            $table->string('ville')->nullable();
            $table->string('quartier')->nullable();
            $table->text('adresse_complete')->nullable();
            $table->string('profession')->nullable();
            $table->string('domaine_specifique')->nullable();
            $table->string('numero_paiement_mobile')->nullable();
            $table->boolean('newsletter_consent')->default(false);
            $table->integer('total_followers')->default(0);
            $table->decimal('engagement_score', 5, 2)->default(0);
            $table->boolean('influence_verified')->default(false);
            $table->string('avatar_url')->nullable();
            $table->integer('daily_views_quota')->default(0);
            $table->json('platform_views_quota')->nullable();
            $table->integer('estimated_earning')->default(0);
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->index('user_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_profiles');
    }
};
