<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    use HasFactory;

    protected $fillable = [
        'page_name',      // Assuming 'page_name' is a column identifying which page the banner belongs to
        'banner_image',   // Assuming 'banner_image' is the column for the image filename
    ];
}
