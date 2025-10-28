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
        Schema::table('manage_home_page_contents', function (Blueprint $table) {
            $table->integer('quality_percentage_unit')->nullable()->change();
            $table->integer('sustainable_percentage_unit')->nullable()->change();
            $table->integer('design_percentage_unit')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('manage_home_page_contents', function (Blueprint $table) {
            $table->integer('quality_percentage_unit')->nullable(false)->change();
            $table->integer('sustainable_percentage_unit')->nullable(false)->change();
            $table->integer('design_percentage_unit')->nullable(false)->change();
        });
    }
};
