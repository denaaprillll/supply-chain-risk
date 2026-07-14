<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Hapus foreign key terlebih dahulu
        Schema::table('news', function (Blueprint $table) {
            $table->dropForeign(['country_id']);
        });

        // Ubah menjadi nullable
        DB::statement('ALTER TABLE news MODIFY country_id BIGINT UNSIGNED NULL');

        // Pasang lagi foreign key
        Schema::table('news', function (Blueprint $table) {
            $table->foreign('country_id')
                  ->references('id')
                  ->on('countries')
                  ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('news', function (Blueprint $table) {
            $table->dropForeign(['country_id']);
        });

        DB::statement('ALTER TABLE news MODIFY country_id BIGINT UNSIGNED NOT NULL');

        Schema::table('news', function (Blueprint $table) {
            $table->foreign('country_id')
                  ->references('id')
                  ->on('countries')
                  ->cascadeOnDelete();
        });
    }
};