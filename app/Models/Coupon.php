<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    protected $fillable = [
        'code',
        'type_id',
        'value',
        'expiry_date',
        'is_active'
    ];

    public function type()
    {
        return $this->belongsTo(coupons_type::class, 'type_id');
    }
}
