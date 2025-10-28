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
        Schema::create('manage_career_page_contents', function (Blueprint $table) {
            $table->id();
            $table->string('career_section_heading');
            $table->text('career_section_content');
            $table->string('work_with_us_heading');
            $table->text('work_with_us_content');
            $table->string('work_with_us_image')->nullable();
            $table->string('work_with_us_environment_percentage'); 
            $table->string('work_with_us_activities_percentage');
            $table->string('work_with_us_facilities_percentage');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('manage_career_page_contents');
    }
};
