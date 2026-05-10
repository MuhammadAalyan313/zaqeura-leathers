<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Pivot;

class RoleUser extends Pivot
{
    protected $table = "role_users";
    public $incrementing = true;

    protected $fillable = [
        'user_id',
        'role_id',
    ];

    protected $casts = [
        'user_id',
        'role_id'
    ];

}
