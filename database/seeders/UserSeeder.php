<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin',
            'email' => 'admin@cafeinholic.test',
            'username' => 'admin',
            'password' => 'admin123',
            'is_admin' => true,
        ]);

        User::create([
            'name' => 'John Doe',
            'email' => 'pelanggan1@cafeinholic.test',
            'username' => 'pelanggan1',
            'password' => 'password123',
            'is_admin' => false,
        ]);
    }
}
