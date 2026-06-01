<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_methods', function (Blueprint $table) {
            $table->id();
            $table->string('payment_method');
            $table->string('account_name');
            $table->string('account_number')->nullable();
            $table->string('bank_name')->nullable();
            $table->string('mobile_number')->nullable();
            $table->string('qr_code')->nullable();
            $table->boolean('is_active')->default(true);
            $table->integer('display_order')->default(0);
            $table->timestamps();
        });

        Schema::create('email_logs', function (Blueprint $table) {
            $table->id();
            $table->string('to_email');
            $table->string('from_email')->nullable();
            $table->string('subject');
            $table->text('content')->nullable();
            $table->string('provider')->nullable();
            $table->enum('status', ['success', 'failed', 'pending', 'retry'])->default('pending');
            $table->string('message_id')->nullable();
            $table->text('error_message')->nullable();
            $table->integer('retry_count')->default(0);
            $table->timestamp('sent_at')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();

            $table->index(['to_email', 'sent_at']);
            $table->index(['status', 'sent_at']);
        });

        Schema::create('system_alerts', function (Blueprint $table) {
            $table->id();
            $table->string('alert_id')->unique();
            $table->enum('type', ['performance', 'database', 'email', 'application', 'security', 'storage', 'system']);
            $table->enum('severity', ['low', 'medium', 'high', 'critical']);
            $table->string('title');
            $table->text('message');
            $table->json('metadata')->nullable();
            $table->enum('status', ['active', 'acknowledged', 'resolved', 'suppressed'])->default('active');
            $table->timestamp('first_occurred_at')->nullable();
            $table->timestamp('last_occurred_at')->nullable();
            $table->integer('occurrence_count')->default(1);
            $table->timestamp('acknowledged_at')->nullable();
            $table->unsignedBigInteger('acknowledged_by')->nullable(); // decoupled — no FK
            $table->timestamp('resolved_at')->nullable();
            $table->unsignedBigInteger('resolved_by')->nullable();     // decoupled — no FK
            $table->text('resolution_notes')->nullable();
            $table->timestamps();

            $table->index(['type', 'severity', 'status']);
            $table->index(['status', 'first_occurred_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('system_alerts');
        Schema::dropIfExists('email_logs');
        Schema::dropIfExists('payment_methods');
    }
};
