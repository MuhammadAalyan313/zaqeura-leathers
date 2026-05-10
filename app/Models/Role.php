<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\PermissionRole;
use App\Models\User;
use App\Models\Permission;

class Role extends Model
{
    protected $fillable = [
        'name',
        'display_name'
    ];

    public function users()
    {
        return $this->belongsToMany(User::class)
            ->withTimestamps();
    }


    public function permissions()
    {
        return $this->belongsToMany(Permission::class)
            ->withTimestamps();
    }
}
