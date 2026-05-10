<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Cart;
use App\Models\ProductVariant;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id',
        'variant_id',
        'product_name_snapshot',
        'sku_snapshot',
        'price',
        'quantity',
        'discount',
        'tax',
        'total',
    ];
    protected $casts = [
        'price' => 'float',
        'total' => 'float',
    ];
    public function order(){
        return $this->belongsTo(Cart::class);
    }
    public function variant(){
        return $this->belongsTo(ProductVariant::class);
    }
}
