<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ManagePercentageUnit extends Model
{
    use HasFactory;

    protected $fillable=[
      'quality_percentage_unit',
      'sustainable_percentage_unit',
      'design_percentage_unit'
    ];
}
