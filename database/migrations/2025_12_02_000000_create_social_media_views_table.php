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
        Schema::create('social_media_views', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('platform');
            $table->bigInteger('views')->default(0);
            $table->date('viewed_on');
            $table->timestamps();

            $table->index(['platform', 'viewed_on']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('social_media_views');
    }
};
