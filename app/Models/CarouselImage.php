<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CarouselImage extends Model
{
    protected $fillable = [
        'title',
        'image_url',
        'alt_text',
        'is_active',
        'order'
    ];
}
