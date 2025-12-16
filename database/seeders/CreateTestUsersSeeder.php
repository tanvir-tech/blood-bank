<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Seeder;

class CreateTestUsersSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin user
        User::firstOrCreate(
            ['email' => 'admin@bloodbank.test'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('admin123'),
                'role' => 'admin'
            ]
        );

        // Create test donor user
        User::firstOrCreate(
            ['email' => 'donor@bloodbank.test'],
            [
                'name' => 'Test Donor',
                'password' => Hash::make('donor123'),
                'role' => 'user'
            ]
        );

        echo "✅ Test accounts created!\n";
    }
}
