<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\ProductVariant;

class Inventory extends Model
{
    protected $fillable = [
        'variant_id', 'stock', 'reserved_stock', 'low_stock_alert'
    ];

    public function variant(){
        return $this->belongsTo(ProductVariant::class, 'variant_id');
    }


}
