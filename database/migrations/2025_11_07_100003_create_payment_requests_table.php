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
            DB::statement("CREATE TYPE payment_request_status AS ENUM ('pending', 'approved', 'rejected', 'paid')");
        }

        $uuidDefault = $isPgsql ? DB::raw('gen_random_uuid()') : null;

        Schema::create('payment_requests', function (Blueprint $table) use ($uuidDefault) {
            $id = $table->uuid('id')->primary();
            if ($uuidDefault) {
                $id->default($uuidDefault);
            }
            $table->uuid('user_id')->comment('Utilisateur demandant le retrait');
            $table->integer('amount_requested')->comment('Montant demandé en FCFA');
            $table->integer('amount_available')->comment('Solde disponible au moment de la demande (audit)');
            $table->string('recipient_phone')->comment('Numéro Mobile Money');
            $table->text('rejection_reason')->nullable();
            $table->uuid('reviewed_by')->nullable()->comment('Admin qui a révisé');
            $table->timestamp('reviewed_at')->nullable();
            $table->uuid('payment_id')->nullable()->comment('Payment créé après validation');
            $table->string('status')->default('pending');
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
            $table->index('status');
        });

        if ($isPgsql) {
            DB::statement("ALTER TABLE payment_requests ALTER COLUMN status DROP DEFAULT");
            DB::statement("ALTER TABLE payment_requests ALTER COLUMN status TYPE payment_request_status USING status::text::payment_request_status");
            DB::statement("ALTER TABLE payment_requests ALTER COLUMN status SET DEFAULT 'pending'");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payment_requests');
        if (DB::connection()->getDriverName() === 'pgsql') {
            DB::statement('DROP TYPE IF EXISTS payment_request_status');
        }
    }
};
