<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ManageContactPageContent extends Model
{
    use HasFactory;

    protected $fillable=[
        'contact_us_section_heading',
        'contact_us_section_content',
        'contact_form_heading',
        'contact_form_content'
    ];
}
