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
        Schema::table('news', function (Blueprint $table) {
            $table->longText('content')->nullable()->after('description');

            $table->string('author')->nullable()->after('source');

            $table->string('category')->nullable()->after('author');

            $table->enum('sentiment', [
                'Positive',
                'Neutral',
                'Negative'
            ])->default('Neutral')->after('category');

            $table->text('image_url')->nullable()->after('url');
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('news', function (Blueprint $table) {
            $table->dropColumn([
                'content',
                'author',
                'category',
                'sentiment',
                'image_url'
            ]);
        });
    }
};
