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
        Schema::create('follow_windows', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique(); // Window code for users to enter
            $table->date('date');
            $table->time('time'); // Window time (13:00 or 20:00)
            $table->timestamp('opens_at'); // When window opens
            $table->timestamp('closes_at'); // When window closes (opens_at + 30 minutes)
            $table->decimal('reward_rate', 5, 4); // 0.5000 to 0.6000
            $table->enum('status', ['pending', 'open', 'closed', 'settled'])->default('pending');
            $table->timestamps();
            
            $table->index('code');
            $table->index(['date', 'time']);
            $table->index('status');
            $table->index('opens_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('follow_windows');
    }
};

