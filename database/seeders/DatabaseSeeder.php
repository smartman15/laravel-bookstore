<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'role' => 'customer',
                'password' => Hash::make(env('SEED_TEST_PASSWORD', 'password')),
            ]
        );

        User::firstOrCreate(
            ['email' => 'admin@bookstore.test'],
            [
                'name' => 'Admin Bookstore',
                'role' => 'admin',
                'password' => Hash::make(env('SEED_ADMIN_PASSWORD', 'password')),
            ]
        );

        User::firstOrCreate(
            ['email' => 'customer@bookstore.test'],
            [
                'name' => 'Customer Bookstore',
                'role' => 'customer',
                'password' => Hash::make(env('SEED_CUSTOMER_PASSWORD', 'password')),
            ]
        );
    }
}
