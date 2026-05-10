<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;

class UserSeeder extends Seeder
{
 public function run(): void
    {
        $superAdminRole = Role::where('name','super_admin')->first();
        $adminRole      = Role::where('name','admin')->first();
        $managerRole    = Role::where('name','manager')->first();
        $userRole       = Role::where('name','user')->first();

        // SUPER ADMIN
        $super = User::firstOrCreate(
            ['email'=>'super@demo.com'],
            [
                'name'=>'Super Admin',
                'password'=>bcrypt('123456'),
                'status'=>1,
                'email_verified_at'=>now()
            ]
        );
        $super->roles()->sync([$superAdminRole->id]);

        // ADMIN
        $admin = User::firstOrCreate(
            ['email'=>'admin@demo.com'],
            [
                'name'=>'Admin User',
                'password'=>bcrypt('123456'),
                'status'=>1,
                'email_verified_at'=>now()
            ]
        );
        $admin->roles()->sync([$adminRole->id]);

        // MANAGER
        $manager = User::firstOrCreate(
            ['email'=>'manager@demo.com'],
            [
                'name'=>'Manager User',
                'password'=>bcrypt('123456'),
                'status'=>1,
                'email_verified_at'=>now()
            ]
        );
        $manager->roles()->sync([$managerRole->id]);

        // USER
        $user = User::firstOrCreate(
            ['email'=>'user@demo.com'],
            [
                'name'=>'Normal User',
                'password'=>bcrypt('123456'),
                'status'=>1,
                'email_verified_at'=>now()
            ]
        );
        $user->roles()->sync([$userRole->id]);
    }
}