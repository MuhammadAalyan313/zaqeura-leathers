<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Order;

class Payment extends Model
{
    protected $fillable = [
        'order_id',
        'method',
        'provider',
        'transaction_id',
        'amount',
        'status',
        'response_payload',
        'paid_at',
    ];

    protected $casts = [
        'response_payload' => 'array',
        'paid_at' => 'datetime'
    ];

    public function order(){
        return $this->belongsTo(Order::class, 'order_id');
    }
}
