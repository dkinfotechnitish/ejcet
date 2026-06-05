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
        Schema::table('scholrships', function (Blueprint $table) {
            $table->string('heading')->nullable()->after('id');
            $table->string('sub_heading')->nullable()->after('heading');
            $table->string('title')->nullable()->after('sub_heading');
            $table->string('subtitle')->nullable()->after('title');
            $table->longText('description')->nullable()->after('subtitle');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('scholrships', function (Blueprint $table) {
            //
        });
    }
};
