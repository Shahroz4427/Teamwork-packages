<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ManageServicePageContent extends Model
{
    use HasFactory;

    protected $fillable = [
        'service_id',
        'our_service_section_heading',
        'our_service_section_content',
        'parallax_section_heading',
        'parallax_section_content',
        'faq_section_heading',
        'faq_section_content',
        'faq_section_image',
    ];
}
