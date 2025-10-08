<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name',
        'primary_img_url',
        'secondary_img_url_json',
        'short_description',
        'long_description',
        'category_id',
        'brand_id',
        'original_price',
        'discount_percentage',
        'discounted_price'
    ];

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Product variants (size/color combinations)
     */
    public function variants()
    {
        return $this->hasMany(ProductVariant::class);
    }
}
