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
            DB::statement("CREATE TYPE parrainage_status AS ENUM ('active', 'inactive', 'suspended')");
        }

        $uuidDefault = $isPgsql ? DB::raw('gen_random_uuid()') : null;

        Schema::create('parrainages', function (Blueprint $table) use ($uuidDefault) {
            $id = $table->uuid('id')->primary();
            if ($uuidDefault) {
                $id->default($uuidDefault);
            }
            $table->uuid('parrain_id')->comment('POP PARRAIN qui a parrainé');
            $table->uuid('filleul_id')->unique()->comment('Influenceur parrainé (un seul parrain par filleul)');
            $table->uuid('invitation_code_id')->comment('Code POPP utilisé');
            $table->decimal('commission_rate', 5, 2)->default(10.00)->comment('Taux de commission en % (ex: 10.00 = 10%)');
            $table->timestamp('parrainee_at')->useCurrent()->comment('Date du parrainage');
            $table->string('status')->default('active');
            $table->timestamps();

            // Foreign keys
            $table->foreign('parrain_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('filleul_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('invitation_code_id')->references('id')->on('invitation_codes')->onDelete('cascade');

            // Indexes
            $table->index('parrain_id');
            $table->index('filleul_id');
            $table->index('invitation_code_id');
            $table->index('parrainee_at');
            $table->index('status');
            $table->index(['parrain_id', 'status']);
        });

        if ($isPgsql) {
            DB::statement("ALTER TABLE parrainages ALTER COLUMN status DROP DEFAULT");
            DB::statement("ALTER TABLE parrainages ALTER COLUMN status TYPE parrainage_status USING status::text::parrainage_status");
            DB::statement("ALTER TABLE parrainages ALTER COLUMN status SET DEFAULT 'active'");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('parrainages');
        if (DB::connection()->getDriverName() === 'pgsql') {
            DB::statement('DROP TYPE IF EXISTS parrainage_status');
        }
    }
};
