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
        Schema::create('ledger_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('account_type'); // 'wallet', 'contract', etc.
            $table->string('currency', 10)->default('USDT');
            $table->enum('type', ['credit', 'debit']);
            $table->decimal('amount', 20, 8);
            $table->decimal('balance_after', 20, 8); // Balance after this transaction
            $table->string('category'); // 'deposit', 'withdrawal', 'follow_settle', 'referral_bonus', etc.
            $table->string('description')->nullable();
            $table->string('related_type')->nullable(); // Model class name
            $table->unsignedBigInteger('related_id')->nullable(); // Related model ID
            $table->string('idempotency_key')->nullable()->unique(); // For idempotency
            $table->timestamps();
            
            $table->index('user_id');
            $table->index(['related_type', 'related_id']);
            $table->index('category');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ledger_entries');
    }
};

