<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;
use Illuminate\Database\Eloquent\Model;

class PermissionRole extends Pivot
{
    protected $table = 'permission_role';

    public $incrementing = true;

    protected $fillable = [
        'permission_id',
        'role_id',
    ];

    protected $casts = [
        'permission_id' => 'integer',
        'role_id' => 'integer',
    ];
    
}
