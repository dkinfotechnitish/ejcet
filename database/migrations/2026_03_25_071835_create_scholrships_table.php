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
        Schema::create('scholrships', function (Blueprint $table) {
            $table->id();

            $table->string('rank', 50)->nullable();

            $table->string('benefit_title', 255)->nullable();
            $table->text('benefit_description')->nullable();

            $table->string('amount', 100)->nullable();

            $table->enum('status', ['active', 'inactive'])->default('active');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('scholrships');
    }
};
