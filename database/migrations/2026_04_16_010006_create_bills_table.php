<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bills', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained()->onDelete('cascade');
            $table->foreignId('guest_id')->nullable()->constrained('guests')->onDelete('cascade');
            $table->decimal('room_charges', 10, 2)->default(0);
            $table->decimal('additional_charges', 10, 2)->default(0);
            // charges: [{ description, amount, category, service_request_id }]
            $table->json('charges')->nullable();
            $table->decimal('tax', 10, 2)->default(0);
            $table->decimal('total_amount', 10, 2);
            $table->decimal('paid_amount', 10, 2)->default(0);
            $table->enum('payment_status', ['unpaid', 'partial', 'paid'])->default('unpaid');
            $table->string('payment_method')->nullable();
            $table->text('notes')->nullable();
            // payments: [{ amount, payment_method, payment_proof, status, notes, uploaded_by, verified_by, verified_at, created_at }]
            $table->json('payments')->nullable();
            // Single payment proof (legacy / simple flow)
            $table->string('payment_proof')->nullable();
            $table->timestamp('payment_proof_uploaded_at')->nullable();
            $table->enum('payment_proof_status', ['pending', 'verified', 'rejected'])->nullable();
            $table->text('payment_proof_notes')->nullable();
            $table->unsignedBigInteger('verified_by')->nullable(); // no FK — decoupled from users
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();

            $table->index(['guest_id', 'payment_status']);
            $table->index(['booking_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bills');
    }
};
