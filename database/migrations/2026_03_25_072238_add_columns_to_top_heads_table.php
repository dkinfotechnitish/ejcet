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
        Schema::table('top_heads', function (Blueprint $table) {
            $table->json('hero_images')->nullable()->after('logo');
            $table->string('hero_title')->nullable()->after('hero_images');
            $table->string('hero_description')->nullable()->after('hero_title');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('top_heads', function (Blueprint $table) {
            //
        });
    }
};
