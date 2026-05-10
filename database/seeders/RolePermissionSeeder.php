<?php
namespace Database\Seeders;

use App\Models\Role;
use App\Models\Permission;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $superAdmin = Role::where('name', 'super_admin')->first();
        $admin      = Role::where('name', 'admin')->first();
        $manager    = Role::where('name', 'manager')->first();
        $user       = Role::where('name', 'user')->first();

        // all permissions
        $allPermissions = Permission::pluck('id')->toArray();

        // super admin → sab kuch
        $superAdmin->permissions()->sync($allPermissions);

        // admin → sab kuch
        $admin->permissions()->sync($allPermissions);

        // manager → limited
        $manager->permissions()->sync(
            Permission::whereIn('name', [
                'view_products',
                'view_orders',
                'update_orders'
            ])->pluck('id')
        );

        // normal user → sirf products dekh sakta hai
        $user->permissions()->sync(
            Permission::where('name', 'view_products')->pluck('id')
        );
    }
}