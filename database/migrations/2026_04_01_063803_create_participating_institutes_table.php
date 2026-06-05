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
        Schema::create('participating_institutes', function (Blueprint $table) {
            $table->id();
            $table->string('institute_code')->nullable();
            $table->string('institute_name');
            $table->string('course_name')->nullable();
            $table->string('address')->nullable();
            $table->string('university')->nullable();
            $table->string('state')->nullable();
            $table->string('district')->nullable();
            $table->string('pincode')->nullable();
            $table->string('institute_type')->nullable();
            $table->string('aggradation_type')->nullable();
            $table->longText('extra')->nullable();
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('participating_institutes');
    }
};
