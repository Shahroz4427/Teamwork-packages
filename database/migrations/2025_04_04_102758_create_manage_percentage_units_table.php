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
        Schema::create('manage_percentage_units', function (Blueprint $table) {
            $table->id();
            $table->integer('quality_percentage_unit');
            $table->integer('sustainable_percentage_unit');
            $table->integer('design_percentage_unit');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('manage_percentage_units');
    }
};
