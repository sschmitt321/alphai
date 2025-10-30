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
        Schema::create('user_profit_summary', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->onDelete('cascade');
            $table->decimal('total_profit', 20, 8)->default(0)->comment('Total follow profit');
            $table->decimal('total_bonus', 20, 8)->default(0)->comment('Total bonus received');
            $table->decimal('total_withdrawn', 20, 8)->default(0)->comment('Total withdrawn amount');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_profit_summary');
    }
};

