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
        Schema::table('invitation_codes', function (Blueprint $table) {
            $table->uuid('parrain_id')->nullable()->after('generated_by')->comment('POP PARRAIN qui a généré ce code (null si admin)');

            // Foreign key
            $table->foreign('parrain_id')->references('id')->on('users')->onDelete('set null');

            // Index
            $table->index('parrain_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('invitation_codes', function (Blueprint $table) {
            $table->dropForeign(['parrain_id']);
            $table->dropIndex(['parrain_id']);
            $table->dropColumn('parrain_id');
        });
    }
};
