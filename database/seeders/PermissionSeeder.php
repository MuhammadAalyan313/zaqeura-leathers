<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\Permission;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [

            ['name'=>'view_dashboard','display_name'=>'View Dashboard'],

            ['name'=>'view_users','display_name'=>'View Users'],
            ['name'=>'create_users','display_name'=>'Create Users'],
            ['name'=>'update_users','display_name'=>'Update Users'],
            ['name'=>'delete_users','display_name'=>'Delete Users'],

            ['name'=>'view_products','display_name'=>'View Products'],
            ['name'=>'create_products','display_name'=>'Create Products'],
            ['name'=>'update_products','display_name'=>'Update Products'],
            ['name'=>'delete_products','display_name'=>'Delete Products'],

            ['name'=>'view_orders','display_name'=>'View Orders'],
            ['name'=>'update_orders','display_name'=>'Update Orders'],
            ['name'=>'delete_orders','display_name'=>'Delete Orders'],
        ];

        foreach($permissions as $permission){
            Permission::firstOrCreate(['name' => $permission['name']],
                $permission
        );
        }
    }
}
