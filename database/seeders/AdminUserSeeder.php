<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@legalsystem.com'],
            [
                'name' => 'Super Admin',
                'email' => 'admin@legalsystem.com',
                'password' => Hash::make('admin123'),
                'role' => 'superadmin',
                'username' => 'superadmin',
                'is_active' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'legal@sekarbumi.com'],
            [
                'name' => 'Legal PT Sekar Bumi',
                'email' => 'legal@sekarbumi.com',
                'password' => Hash::make('legal123'),
                'role' => 'admin',
                'username' => 'legal.sekarbumi',
                'is_active' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'legal@skbfood.com'],
            [
                'name' => 'Legal SKB Food',
                'email' => 'legal@skbfood.com',
                'password' => Hash::make('legal123'),
                'role' => 'admin',
                'username' => 'legal.skbfood',
                'is_active' => true,
            ]
        );
    }
}