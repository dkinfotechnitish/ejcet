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
        Schema::table('notices', function (Blueprint $table) {
            $table->longText('modal_content')->after('extra')->nullable();
            $table->string('btn_txt')->nullable();
            $table->text('btn_link')->nullable();
            $table->boolean('is_modal')->default(false);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('notices', function (Blueprint $table) {
                $table->dropColumn('modal_content');
                $table->dropColumn('btn_txt');
                $table->dropColumn('btn_link');
                $table->dropColumn('is_modal');
        });
    }
};
