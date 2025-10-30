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
        Schema::create('follow_orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('window_id')->constrained('follow_windows')->cascadeOnDelete();
            $table->string('code')->unique(); // Order code
            $table->decimal('amount', 20, 8); // Order amount (1% of total assets)
            $table->decimal('reward_rate', 5, 4); // Reward rate from window
            $table->decimal('profit', 20, 8)->default(0); // Calculated profit
            $table->enum('status', ['pending', 'settled', 'cancelled'])->default('pending');
            $table->timestamp('settled_at')->nullable();
            $table->timestamps();
            
            $table->index('user_id');
            $table->index('window_id');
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
        Schema::dropIfExists('follow_orders');
    }
};

