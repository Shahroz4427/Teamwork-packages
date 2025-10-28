<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ManageAboutPageContent extends Model
{
    use HasFactory;

    protected $fillable = [
        'our_story_section_heading',
        'our_story_section_content',
        'our_story_section_square_image',
        'our_story_section_rectangular_image',
        'what_we_do_section_heading',
        'what_we_do_section_content',
        'what_we_do_section_image',
        'what_we_do_section_quality_percentage',
        'what_we_do_section_sustainable_percentage',
        'what_we_do_section_design_percentage',
        'why_us_section_heading',
        'why_us_section_content',
        'why_us_section_image',
    ];
    
}
