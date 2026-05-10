<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\Permission;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = ['super_admin','admin','manager','user'];

        foreach ($roles as $role) {
            Role::firstOrCreate(['name' => $role]);
        }
    }   }