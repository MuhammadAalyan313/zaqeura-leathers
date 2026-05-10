<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Inventory;

class ProductVariant extends Model
{
    protected $fillable = [
    'product_id','sku','price','compare_price','status'
    ];

    protected $casts = [
        'price' => 'float',
        'compare_price' => 'float',
        'status' => 'string'
    ];

    public function product(){
        return $this->belongsTo(Product::class);
    }
    public function inventory(){
        return $this->hasOne(Inventory::class, 'variant_id'); 
    }
    public function images(){
        return $this->hasMany(ProductImage::class, 'variant_id');
    }

}
