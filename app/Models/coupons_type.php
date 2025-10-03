<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class coupons_type extends Model
{
    protected $fillable = [
        'type'
    ];

    public function coupons()
    {
        return $this->hasMany(Coupon::class, 'type_id');
    }
}
