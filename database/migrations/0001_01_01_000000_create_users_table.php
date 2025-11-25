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

        // Create enum types only for PostgreSQL
        if ($isPgsql) {
            DB::statement("CREATE TYPE user_status AS ENUM ('pending', 'active', 'suspended', 'rejected')");
            DB::statement("CREATE TYPE pays_afrique AS ENUM ('BF', 'CI', 'ML', 'SN', 'NE', 'TG', 'BJ')");
            DB::statement("CREATE TYPE profession_type AS ENUM ('eleve', 'entrepreneur', 'fonctionnaire')");
            DB::statement("CREATE TYPE social_platform AS ENUM ('snapchat', 'whatsapp', 'instagram', 'facebook')");
            DB::statement("CREATE TYPE invitation_status AS ENUM ('unused', 'used', 'expired', 'revoked')");
        }

        Schema::create('users', function (Blueprint $table) use ($isPgsql) {
            $table->uuid('id')->primary();
            $table->string('email')->unique();
            $table->string('telephone')->unique()->nullable();
            $table->string('pseudonyme')->unique();
            $table->string('password');
            $table->string('status')->default('pending');
            $table->boolean('email_verified')->default(false);
            $table->timestamp('email_verified_at')->nullable();
            $table->boolean('profile_completed')->default(false);
            $table->string('invitation_code')->nullable();
            $table->timestamp('last_login_at')->nullable();
            $table->text('two_factor_secret')->nullable();
            $table->text('two_factor_recovery_codes')->nullable();
            $table->timestamp('two_factor_confirmed_at')->nullable();
            $table->rememberToken();
            $table->timestamps();

            $table->index('email');
            $table->index('telephone');
            $table->index('pseudonyme');
            $table->index('status');
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');

        // Drop enum types only for PostgreSQL
        if (DB::connection()->getDriverName() === 'pgsql') {
            DB::statement("DROP TYPE IF EXISTS user_status CASCADE");
            DB::statement("DROP TYPE IF EXISTS pays_afrique CASCADE");
            DB::statement("DROP TYPE IF EXISTS profession_type CASCADE");
            DB::statement("DROP TYPE IF EXISTS social_platform CASCADE");
            DB::statement("DROP TYPE IF EXISTS invitation_status CASCADE");
        }
    }
};
