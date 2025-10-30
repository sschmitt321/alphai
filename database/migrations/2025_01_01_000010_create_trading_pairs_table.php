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
        Schema::create('trading_pairs', function (Blueprint $table) {
            $table->id();
            $table->string('symbol')->unique(); // e.g., 'BTC/USDT'
            $table->string('base_currency', 10); // e.g., 'BTC'
            $table->string('quote_currency', 10)->default('USDT'); // e.g., 'USDT'
            $table->decimal('price', 20, 8)->default(0);
            $table->decimal('change_24h', 10, 4)->default(0); // 24h change percentage
            $table->decimal('volume_24h', 20, 8)->default(0);
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
            
            $table->index('symbol');
            $table->index('is_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trading_pairs');
    }
};

