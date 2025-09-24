<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Property extends Model
{
    use HasFactory;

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
        'status'
    ];

    protected $casts = [
        'original_images' => 'array',
        'watermarked_images' => 'array',
    ];
}