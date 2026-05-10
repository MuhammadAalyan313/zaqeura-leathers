<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Product;
use App\Models\ProductVariant;
class ProductImage extends Model
{
    protected $fillable = [
        'product_id', 'variant_id', 'image_url', 'alt_text', 'status', 'is_primary', 'sort_order'
    ];
    protected $casts = [
        'is_primary' => 'boolean',
    ];

    public function product(){
        return $this->belongsTo(Product::class);
    }
    public function variant(){
        return $this->belongTo(ProductVariant::class, 'variant_id');
    }
}
