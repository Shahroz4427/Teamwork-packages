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
        Schema::create('manage_service_page_contents', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('service_id');
            $table->string('our_service_section_heading');
            $table->text('our_service_section_content');
            $table->string('parallax_section_heading');
            $table->text('parallax_section_content');
            $table->string('faq_section_heading');
            $table->text('faq_section_content');
            $table->string('faq_section_image');
            $table->timestamps();
            $table->foreign('service_id')->references('id')->on('services')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('manage_service_page_contents');
    }
};
