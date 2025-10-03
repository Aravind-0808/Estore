<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Address extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'email',
        'country_code',
        'phone',
        'door_no',
        'street',
        'city',
        'state',
        'country',
        'zip_code'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
