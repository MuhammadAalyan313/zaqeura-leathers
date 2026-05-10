<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use App\Models\Product;

class Category extends Model
{
    protected $fillable = [
        'name', 'slug', 'image', 'status'
    ];

    protected $casts = [
        'status' => 'string'
    ];

    protected static function booted(){
        static::creating(function($cat){
            if(!$cat->slug){
                $cat->slug = Str::slug($cat->name);
            }
        });

        static::updating(function($cat){
            if($cat->isDirty('name')){
                $cat->slug = Str::slug($cat->name);
            }
        });
    }


    public function products(){
        return $this->hasMany(Product::class, 'categories_id');
    }
}
