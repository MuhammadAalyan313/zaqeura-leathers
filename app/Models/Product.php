<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use App\Models\ProductImage;
use App\Models\Category;
use App\Models\ProductVariant;

class Product extends Model
{
    protected $fillable = [
        'categories_id' , 'name', 'slug', 'description', 'status'
    ];
    protected $casts = [
        'status' => 'string'
    ];

    public static function booted(){
        static::creating(function($product){
            if(!$product->slug){
                $product->slug = Str::slug($product->name);
            }
        });
    }

    public function category(){
        return $this->belongsTo(Category::class, 'categories_id');
    }
    public function productVariants(){
        return $this->hasMany(ProductVariant::class);
    }
    public function images(){
    return $this->hasMany(ProductImage::class);
    }
    
}
