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
        Schema::create('manage_home_page_contents', function (Blueprint $table) {
            $table->id();
            $table->string('banner_section_heading');
            $table->text('banner_section_content');
            $table->string('banner_side_square_image')->nullable();
            $table->integer('quality_percentage_unit');
            $table->integer('sustainable_percentage_unit');
            $table->integer('design_percentage_unit');
            $table->string('about_us_section_heading');
            $table->text('about_us_section_content');
            $table->string('about_us_section_image')->nullable();
            $table->string('why_us_section_heading');
            $table->text('why_us_section_content');
            $table->string('why_us_section_image')->nullable();
            $table->string('our_service_section_heading');
            $table->text('our_service_section_content');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('manage_home_page_contents');
    }
};
