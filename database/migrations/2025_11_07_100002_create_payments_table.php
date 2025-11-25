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
            DB::statement("CREATE TYPE payment_type AS ENUM ('earning', 'withdrawal')");
            DB::statement("CREATE TYPE payment_transaction_status AS ENUM ('pending', 'processing', 'completed', 'failed', 'cancelled')");
            DB::statement("CREATE TYPE mobile_money_method AS ENUM ('orange_money', 'moov_money', 'coris_money', 'wave')");
        }

        $uuidDefault = $isPgsql ? DB::raw('gen_random_uuid()') : null;

        Schema::create('payments', function (Blueprint $table) use ($uuidDefault) {
            $id = $table->uuid('id')->primary();
            if ($uuidDefault) {
                $id->default($uuidDefault);
            }
            $table->uuid('collaboration_id')->nullable()->comment('Collaboration source (null si withdrawal)');
            $table->uuid('user_id')->comment('Utilisateur concerné');
            $table->integer('amount')->comment('Montant en FCFA');
            $table->string('currency')->default('FCFA');
            $table->string('recipient_phone')->nullable()->comment('Numéro Mobile Money pour retraits');
            $table->string('transaction_id')->nullable()->comment('ID transaction externe API Mobile Money');
            $table->text('failure_reason')->nullable();
            $table->uuid('processed_by')->nullable()->comment('Admin qui a traité');
            $table->timestamp('processed_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->string('type')->default('earning');
            $table->string('status')->default('pending');
            $table->string('method')->nullable();
            $table->timestamps();

            // Foreign keys
            $table->foreign('collaboration_id')->references('id')->on('collaborations')->onDelete('set null');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('processed_by')->references('id')->on('users')->onDelete('set null');

            // Indexes
            $table->index('collaboration_id');
            $table->index('user_id');
            $table->index('processed_by');
            $table->index('created_at');
            $table->index('type');
            $table->index('status');
            $table->index('method');
        });

        if ($isPgsql) {
            DB::statement("ALTER TABLE payments ALTER COLUMN type DROP DEFAULT");
            DB::statement("ALTER TABLE payments ALTER COLUMN type TYPE payment_type USING type::text::payment_type");
            DB::statement("ALTER TABLE payments ALTER COLUMN type SET DEFAULT 'earning'");

            DB::statement("ALTER TABLE payments ALTER COLUMN status DROP DEFAULT");
            DB::statement("ALTER TABLE payments ALTER COLUMN status TYPE payment_transaction_status USING status::text::payment_transaction_status");
            DB::statement("ALTER TABLE payments ALTER COLUMN status SET DEFAULT 'pending'");

            DB::statement("ALTER TABLE payments ALTER COLUMN method TYPE mobile_money_method USING method::text::mobile_money_method");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
        if (DB::connection()->getDriverName() === 'pgsql') {
            DB::statement('DROP TYPE IF EXISTS payment_type');
            DB::statement('DROP TYPE IF EXISTS payment_transaction_status');
            DB::statement('DROP TYPE IF EXISTS mobile_money_method');
        }
    }
};
