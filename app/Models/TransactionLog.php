<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransactionLog extends Model
{
    protected $fillable = ['transaction_id', 'action', 'details'];

    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
    }
}
