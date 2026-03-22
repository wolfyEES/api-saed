<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class RolesAndAdminSeeder extends Seeder
{
    public function run(): void
    {
        $superAdmin = Role::firstOrCreate(['name' => 'super_admin']);
        $admin = Role::firstOrCreate(['name' => 'admin']);
        $device = Role::firstOrCreate(['name' => 'device']);
        $parent = Role::firstOrCreate(['name' => 'parent']);

        $user = User::firstOrCreate(
            ['email' => 'superadmin@saed.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('12345678')
            ]
        );

        $user->assignRole($superAdmin);
    }
}