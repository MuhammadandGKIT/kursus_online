<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Admin
        User::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('12345678'),
                'role' => 'ADMIN'
            ]
        );

        // 3 User biasa
        User::updateOrCreate(
            ['email' => 'user1@gmail.com'],
            [
                'name' => 'User 1',
                'password' => Hash::make('12345678'),
                'role' => 'USER'
            ]
        );

        User::updateOrCreate(
            ['email' => 'user2@gmail.com'],
            [
                'name' => 'User 2',
                'password' => Hash::make('12345678'),
                'role' => 'USER'
            ]
        );

        User::updateOrCreate(
            ['email' => 'user3@gmail.com'],
            [
                'name' => 'User 3',
                'password' => Hash::make('12345678'),
                'role' => 'USER'
            ]
        );
    }
}
