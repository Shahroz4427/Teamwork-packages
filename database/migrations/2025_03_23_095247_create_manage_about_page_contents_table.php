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
        Schema::create('manage_about_page_contents', function (Blueprint $table) {
            $table->id();
            $table->string('our_story_section_heading');
            $table->text('our_story_section_content');
            $table->string('our_story_section_square_image')->nullable();
            $table->string('our_story_section_rectangular_image')->nullable();
            $table->string('what_we_do_section_heading');
            $table->text('what_we_do_section_content');
            $table->string('what_we_do_section_image')->nullable();
            $table->integer('what_we_do_section_quality_percentage');
            $table->integer('what_we_do_section_sustainable_percentage');
            $table->integer('what_we_do_section_design_percentage');
            $table->string('why_us_section_heading');
            $table->text('why_us_section_content');
            $table->string('why_us_section_image')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('manage_about_page_contents');
    }
};
