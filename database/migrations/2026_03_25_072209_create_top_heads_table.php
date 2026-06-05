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
        Schema::create('top_heads', function (Blueprint $table) {
            $table->id();
             $table->string('logo')->nullable();

            $table->string('head_btn')->nullable();
            $table->string('head_btn_link')->nullable();
            $table->string('navbar')->nullable();
            $table->integer('navbar_order')->default(0);

            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('top_heads');
    }
};
