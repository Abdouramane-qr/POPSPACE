<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Modifie le système de codes d'invitation pour supporter :
     * - 1 CODE UNIQUE par POP PARRAIN (réutilisable infiniment)
     * - max_uses NULL = infini
     * - expires_at NULL = pas d'expiration
     */
    public function up(): void
    {
        Schema::table('invitation_codes', function (Blueprint $table) {
            // Rendre max_uses nullable (NULL = infini)
            $table->integer('max_uses')->nullable()->change();

            // Rendre expires_at nullable (NULL = pas d'expiration)
            $table->timestamp('expires_at')->nullable()->change();

            // Ajouter flag pour identifier le code master du parrain
            $table->boolean('is_master_code')->default(false)->after('parrain_id')
                ->comment('Code unique du parrain (1 seul par parrain, réutilisable infiniment)');
        });

        // Créer un index unique partiel pour garantir 1 seul code master par parrain
        DB::statement('CREATE UNIQUE INDEX invitation_codes_parrain_master_unique
                      ON invitation_codes(parrain_id)
                      WHERE is_master_code = true AND parrain_id IS NOT NULL');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement('DROP INDEX IF EXISTS invitation_codes_parrain_master_unique');

        Schema::table('invitation_codes', function (Blueprint $table) {
            $table->dropColumn('is_master_code');

            // Restaurer les valeurs NOT NULL
            $table->integer('max_uses')->default(1)->nullable(false)->change();
            $table->timestamp('expires_at')->nullable(false)->change();
        });
    }
};
