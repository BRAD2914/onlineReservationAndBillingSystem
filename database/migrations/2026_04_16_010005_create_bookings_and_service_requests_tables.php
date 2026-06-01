<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('created_by_user_id')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('guest_id')->nullable()->constrained('guests')->onDelete('cascade');
            $table->string('guest_name');
            $table->string('room_number')->nullable();
            $table->string('room_type')->nullable();
            $table->date('check_in');
            $table->time('check_in_time')->default('14:00:00');
            $table->date('check_out');
            $table->time('check_out_time')->default('12:00:00');
            $table->enum('status', ['pending', 'confirmed', 'checked_in', 'checked_out', 'cancelled'])->default('pending');
            $table->decimal('room_rate', 10, 2);
            $table->text('notes')->nullable();
            $table->string('booking_source')->default('walk_in');
            $table->timestamps();

            $table->foreign('room_number')->references('room_number')->on('rooms')->onDelete('restrict');
            $table->index(['guest_id', 'status']);
            $table->index(['room_number', 'check_in', 'check_out']);
        });

        Schema::create('service_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained()->onDelete('cascade');
            $table->unsignedBigInteger('service_id')->nullable(); // decoupled — no FK to services
            $table->unsignedBigInteger('created_by_user_id')->nullable(); // decoupled — no FK
            $table->string('service_type');
            $table->text('description');
            $table->decimal('amount', 10, 2)->default(0);
            $table->enum('status', ['pending', 'approved', 'completed', 'rejected'])->default('pending');
            $table->text('staff_notes')->nullable();
            $table->timestamps();

            $table->index(['booking_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('service_requests');
        Schema::dropIfExists('bookings');
    }
};
