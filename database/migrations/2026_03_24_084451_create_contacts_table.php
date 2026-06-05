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
        Schema::create('contacts', function (Blueprint $table) {
            $table->id();
            $table->string('heading')->nullable();
            $table->string('sub_heading')->nullable();
            $table->string('title')->nullable();
            $table->longText('description')->nullable();

            $table->json('extra')->nullable();
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->enum('follw', ['fb', 'insta', 'youtube', 'twitter', 'whatsapp', 'other'])->default('other')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contacts');
    }
};
