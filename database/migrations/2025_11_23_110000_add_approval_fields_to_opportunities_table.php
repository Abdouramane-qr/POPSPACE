<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('opportunities', function (Blueprint $table) {
            $table->uuid('created_by')->nullable()->after('brand_id');
            $table->string('approval_status')->default('pending_admin')->after('status');
            $table->uuid('approved_by_parrain')->nullable()->after('approval_status');
            $table->uuid('approved_by_admin')->nullable()->after('approved_by_parrain');
            $table->text('review_notes')->nullable()->after('approved_by_admin');

            $table->index('created_by');
            $table->index('approval_status');

            $table->foreign('created_by')->references('id')->on('users')->onDelete('set null');
            $table->foreign('approved_by_parrain')->references('id')->on('users')->onDelete('set null');
            $table->foreign('approved_by_admin')->references('id')->on('users')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('opportunities', function (Blueprint $table) {
            $table->dropForeign(['created_by']);
            $table->dropForeign(['approved_by_parrain']);
            $table->dropForeign(['approved_by_admin']);

            $table->dropColumn([
                'created_by',
                'approval_status',
                'approved_by_parrain',
                'approved_by_admin',
                'review_notes',
            ]);
        });
    }
};
