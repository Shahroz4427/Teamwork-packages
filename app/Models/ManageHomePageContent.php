<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ManageHomePageContent extends Model
{
    use HasFactory;

    protected $fillable = [
        'banner_section_heading',
        'banner_section_content',
        'banner_side_square_image',
        'quality_percentage_unit',
        'sustainable_percentage_unit',
        'design_percentage_unit',
        'about_us_section_heading',
        'about_us_section_content',
        'about_us_section_image',
        'why_us_section_heading',
        'why_us_section_content',
        'why_us_section_image',
        'our_service_section_heading',
        'our_service_section_content',
    ];
    
}
