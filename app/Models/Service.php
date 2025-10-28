<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'banner',
        'main_heading',
        'main_content',
        'home_page_image',
        'home_page_image_hover_text'
    ];

    public function subServices()
    {
        return $this->hasMany(SubService::class);
    }

    public function serviceContent()
    {
        return $this->hasOne(ManageServicePageContent::class);
    }
}
