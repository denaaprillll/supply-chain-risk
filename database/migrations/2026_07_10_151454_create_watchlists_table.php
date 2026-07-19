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
        Schema::create('watchlists', function (Blueprint $table) {
            $table->id();

            // User yang memiliki watchlist
            $table->foreignId('user_id')
                  ->constrained()
                  ->cascadeOnDelete();

            // Negara yang disimpan
            $table->foreignId('country_id')
                  ->constrained()
                  ->cascadeOnDelete();

            $table->timestamps();

            // Mencegah user menyimpan negara yang sama dua kali
            $table->unique(['user_id', 'country_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('watchlists');
    }
};