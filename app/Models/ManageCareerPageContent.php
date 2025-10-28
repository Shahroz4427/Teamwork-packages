<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ManageCareerPageContent extends Model
{
    use HasFactory;

    protected $fillable = [
        'career_section_heading',
        'career_section_content',
        'work_with_us_heading',
        'work_with_us_content',
        'work_with_us_image',
        'work_with_us_environment_percentage',
        'work_with_us_activities_percentage',
        'work_with_us_facilities_percentage',
    ];
    
}
