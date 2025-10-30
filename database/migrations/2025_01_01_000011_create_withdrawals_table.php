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
        Schema::create('withdrawals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('code')->unique();
            $table->string('currency', 10)->default('USDT');
            $table->decimal('amount', 20, 8); // Requested amount
            $table->decimal('fee', 20, 8)->default(0); // Withdrawal fee
            $table->decimal('deduction', 20, 8)->default(0); // Deduction for newbies
            $table->decimal('final_amount', 20, 8); // Amount after fee and deduction
            $table->string('address'); // Withdrawal address
            $table->enum('status', ['pending', 'processing', 'approved', 'rejected', 'completed', 'cancelled'])->default('pending');
            $table->text('rejection_reason')->nullable();
            $table->timestamp('processed_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->foreignId('processed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('tx_hash')->nullable(); // Transaction hash
            $table->timestamps();
            
            $table->index('user_id');
            $table->index('code');
            $table->index('status');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('withdrawals');
    }
};

