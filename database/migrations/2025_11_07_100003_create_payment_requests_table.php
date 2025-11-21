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
        // Create payment_request_status enum
        DB::statement("CREATE TYPE payment_request_status AS ENUM ('pending', 'approved', 'rejected', 'paid')");

        Schema::create('payment_requests', function (Blueprint $table) {
            $table->uuid('id')->primary()->default(DB::raw('gen_random_uuid()'));
            $table->uuid('user_id')->comment('Utilisateur demandant le retrait');
            $table->integer('amount_requested')->comment('Montant demandé en FCFA');
            $table->integer('amount_available')->comment('Solde disponible au moment de la demande (audit)');
            $table->string('recipient_phone')->comment('Numéro Mobile Money');
            $table->text('rejection_reason')->nullable();
            $table->uuid('reviewed_by')->nullable()->comment('Admin qui a révisé');
            $table->timestamp('reviewed_at')->nullable();
            $table->uuid('payment_id')->nullable()->comment('Payment créé après validation');
            $table->timestamps();

            // Foreign keys
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('reviewed_by')->references('id')->on('users')->onDelete('set null');
            $table->foreign('payment_id')->references('id')->on('payments')->onDelete('set null');

            // Indexes
            $table->index('user_id');
            $table->index('reviewed_by');
            $table->index('payment_id');
            $table->index('created_at');
        });

        // Add enum column with proper type and default
        DB::statement("ALTER TABLE payment_requests ADD COLUMN status payment_request_status NOT NULL DEFAULT 'pending'");

        // Add index on enum column
        DB::statement("CREATE INDEX payment_requests_status_index ON payment_requests(status)");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payment_requests');
        DB::statement('DROP TYPE IF EXISTS payment_request_status');
    }
};
