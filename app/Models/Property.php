<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Property extends Model
{
    protected $guarded = false;

    protected $casts = [
        'images' => 'array',    
        'watermarked_images' => 'array', 
    ];

    protected $fillable = [
        'property_type',
        'deal_type',
        'price',
        'currency',
        'area',
        'address',
        'latitude',
        'longitude',
        'original_images',   
        'watermarked_images',
        'watermark_path',    
        'watermark_position',
        'status',
    ];
}
