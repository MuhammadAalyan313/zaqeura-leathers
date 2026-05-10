<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Address extends Model
{
    protected $fillable = [
        'user_id', 'full_name', 'phone', 'address_line', 'city', 'country', 'state', 'postal_code', 'is_default'
    ];
    protected $casts = [
        'is_default' => 'boolean',
    ];
    public function users(){
        return $this->belongsTo(User::class);
    }
}
