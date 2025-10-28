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
        Schema::create('manage_contact_page_contents', function (Blueprint $table) {
            $table->id();
            $table->string('contact_us_section_heading');
            $table->text('contact_us_section_content');
            $table->string('contact_form_heading');
            $table->text('contact_form_content');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('manage_contact_page_contents');
    }
};
