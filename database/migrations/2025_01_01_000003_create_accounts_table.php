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
        Schema::create('accounts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('type'); // 'wallet', 'contract', etc.
            $table->string('currency', 10)->default('USDT');
            $table->decimal('balance', 20, 8)->default(0);
            $table->decimal('frozen', 20, 8)->default(0); // Frozen balance for pending withdrawals
            $table->timestamps();
            
            $table->unique(['user_id', 'type', 'currency']);
            $table->index('user_id');
            $table->index(['type', 'currency']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('accounts');
    }
};

