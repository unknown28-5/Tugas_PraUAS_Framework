<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $role = Role::firstOrCreate(['name' => 'admin']);

        $admin = User::firstOrCreate(
            ['email' => 'admin@blog.test'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('password'),
            ]
        );

        $admin->assignRole($role);

        // Akun biasa tanpa role admin, untuk menguji login ditolak
        User::firstOrCreate(
            ['email' => 'user@blog.test'],
            [
                'name' => 'User Biasa',
                'password' => Hash::make('password'),
            ]
        );
    }
}