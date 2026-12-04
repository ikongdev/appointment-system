<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UsersSeeder extends Seeder
{
    public function run(): void
    {
        $passwords = [
            'admin' => env('SEED_ADMIN_PASSWORD'),
            'stylist' => env('SEED_STYLIST_PASSWORD'),
            'customer' => env('SEED_CUSTOMER_PASSWORD'),
        ];

        // Validate all settings before creating any accounts.
        foreach ($passwords as $role => $password) {
            if (! is_string($password) || trim($password) === '') {
                throw new \RuntimeException(
                    'Set SEED_' . strtoupper($role) . '_PASSWORD before running UsersSeeder.'
                );
            }
        }

        User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make($passwords['admin']),
                'role' => 'admin',
            ]
        );

        User::firstOrCreate(
            ['email' => 'stylist@example.com'],
            [
                'name' => 'Stylist',
                'password' => Hash::make($passwords['stylist']),
                'role' => 'stylist',
            ]
        );

        User::firstOrCreate(
            ['email' => 'customer@example.com'],
            [
                'name' => 'Customer',
                'password' => Hash::make($passwords['customer']),
                'role' => 'customer',
            ]
        );
    }
}
