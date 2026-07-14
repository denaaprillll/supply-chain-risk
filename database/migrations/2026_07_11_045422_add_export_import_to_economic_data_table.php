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
        Schema::table('economic_data', function (Blueprint $table) {
            $table->decimal('exports',20,2)
                ->nullable();

            $table->decimal('imports',20,2)
                ->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('economic_data', function (Blueprint $table) {
             $table->dropColumn([
                'exports',
                'imports'
            ]);
        });
    }
};
