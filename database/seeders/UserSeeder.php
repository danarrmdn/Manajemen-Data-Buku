<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->insert([
            // Pengguna Admin
            [
                'name' => 'Admin User',
                'email' => 'admin@gmail.com',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
            ],
            // Pengguna Supervisor
            [
                'name' => 'Supervisor User',
                'email' => 'supervisor@gmail.com',
                'password' => Hash::make('supervisor123'),
                'role' => 'supervisor',
            ],
            // Pengguna Operator
            [
                'name' => 'Operator User',
                'email' => 'operator@gmail.com',
                'password' => Hash::make('operator123'),
                'role' => 'operator',
            ],
            // Pengguna Biasa
            [
                'name' => 'Pengguna Biasa',
                'email' => 'pengguna@gmail.com',
                'password' => Hash::make('pengguna123'),
                'role' => 'pengguna',
            ],
        ]);
    }
}