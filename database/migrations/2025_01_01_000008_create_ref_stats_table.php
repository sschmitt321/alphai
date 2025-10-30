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
        Schema::create('ref_stats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('direct_referrals_count')->default(0);
            $table->unsignedInteger('team_size')->default(0);
            $table->decimal('total_team_assets', 20, 8)->default(0);
            $table->enum('level', ['L1', 'L2', 'L3', 'L4', 'L5'])->nullable();
            $table->boolean('level_reward_collected')->default(false);
            $table->timestamps();
            
            $table->unique('user_id');
            $table->index('level');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ref_stats');
    }
};

