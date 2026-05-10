<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Address;;
use App\Models\OrderItem;
use App\Models\Paymet;;
class Order extends Model
{
    protected $fillable = [
        'order_number',
        'user_id',
        'address_id',
        'status',
        'payment_status',
        'subtotal',
        'discount_total',
        'shipping_cost',
        'grand_total',
        'notes',
    ];
    protected $casts = [
        'subtotal' => 'float',
        'grand_total' => 'float',
    ];

    public function user(){
        return $this->belongsTo(User::class);
    }
    public function address(){
        return $this->belongsTo(Address::class);
    }
    public function items(){
        return $this->hasMany(OrderItem::class);
    }
    public function payments(){
        return $this->hasMany(Payment::class, 'order_id');
    }
}
