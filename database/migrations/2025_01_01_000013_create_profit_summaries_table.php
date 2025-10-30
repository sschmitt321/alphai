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
        Schema::create('profit_summaries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->decimal('total_follow_profit', 20, 8)->default(0); // Total follow trading profit
            $table->decimal('total_bonus', 20, 8)->default(0); // Total bonuses (referral, level, etc.)
            $table->decimal('total_extra_meal_profit', 20, 8)->default(0); // Extra meal profits
            $table->decimal('total_newbie_bonus', 20, 8)->default(0); // Newbie bonuses
            $table->timestamps();
            
            $table->unique('user_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('profit_summaries');
    }
};

