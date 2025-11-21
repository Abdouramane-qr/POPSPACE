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
        Schema::create('invitation_codes', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('code')->unique();
            $table->string('status')->default('unused');
            $table->uuid('generated_by')->nullable();
            $table->uuid('used_by')->nullable();
            $table->timestamp('expires_at');
            $table->integer('max_uses')->default(1);
            $table->integer('current_uses')->default(0);
            $table->timestamps();

            $table->foreign('used_by')->references('id')->on('users')->onDelete('set null');
            $table->index('code');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invitation_codes');
    }
};
