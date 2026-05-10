<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Cart;
use App\Models\ProductVariant;

class CartItem extends Model
{
    protected $fillable = [
        'cart_id',
        'variant_id',
        'quantity',
        'price_snapshot'
    ];

    public function cart(){
        return $this->belongTo(Cart::class);
    }
    public function variant(){
        return $this->belongsTo(ProductVariant::class);
    }
}
