<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Admin User
        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'password' => bcrypt('password'),
                'nama' => 'Admin',
                'role' => 'admin',
            ]
        );

        // Petugas User
        User::updateOrCreate(
            ['username' => 'petugas'],
            [
                'password' => bcrypt('petugas123'),
                'nama' => 'Petugas',
                'role' => 'petugas',
            ]
        );
    }
}
