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
        Schema::table('manage_about_page_contents', function (Blueprint $table) {
            $table->integer('what_we_do_section_quality_percentage')->nullable()->change();
            $table->integer('what_we_do_section_sustainable_percentage')->nullable()->change();
            $table->integer('what_we_do_section_design_percentage')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('manage_about_page_contents', function (Blueprint $table) {
            $table->integer('what_we_do_section_quality_percentage')->nullable(false)->change();
            $table->integer('what_we_do_section_sustainable_percentage')->nullable(false)->change();
            $table->integer('what_we_do_section_design_percentage')->nullable(false)->change();
        });
    }
};
