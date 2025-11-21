<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Create payment_type enum
        DB::statement("CREATE TYPE payment_type AS ENUM ('earning', 'withdrawal')");

        // Create payment_status enum (different from collaboration_payment_status)
        DB::statement("CREATE TYPE payment_transaction_status AS ENUM ('pending', 'processing', 'completed', 'failed', 'cancelled')");

        // Create mobile_money_method enum
        DB::statement("CREATE TYPE mobile_money_method AS ENUM ('orange_money', 'moov_money', 'coris_money', 'wave')");

        Schema::create('payments', function (Blueprint $table) {
            $table->uuid('id')->primary()->default(DB::raw('gen_random_uuid()'));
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
        });

        // Add enum columns with proper type and defaults
        DB::statement("ALTER TABLE payments ADD COLUMN type payment_type NOT NULL");
        DB::statement("ALTER TABLE payments ADD COLUMN status payment_transaction_status NOT NULL DEFAULT 'pending'");
        DB::statement("ALTER TABLE payments ADD COLUMN method mobile_money_method");

        // Add indexes on enum columns
        DB::statement("CREATE INDEX payments_type_index ON payments(type)");
        DB::statement("CREATE INDEX payments_status_index ON payments(status)");
        DB::statement("CREATE INDEX payments_method_index ON payments(method)");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
        DB::statement('DROP TYPE IF EXISTS payment_type');
        DB::statement('DROP TYPE IF EXISTS payment_transaction_status');
        DB::statement('DROP TYPE IF EXISTS mobile_money_method');
    }
};
