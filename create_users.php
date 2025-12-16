<?php

use Illuminate\Support\Facades\Hash;
use App\Models\User;

// Create admin user
$admin = User::firstOrCreate(
    ['email' => 'admin@bloodbank.test'],
    [
        'name' => 'Admin User',
        'password' => Hash::make('admin123'),
        'role' => 'admin'
    ]
);

echo "Admin Account:\n";
echo "Email: admin@bloodbank.test\n";
echo "Password: admin123\n";
echo "Role: admin\n";

// Create test donor user
$donor = User::firstOrCreate(
    ['email' => 'donor@bloodbank.test'],
    [
        'name' => 'Test Donor',
        'password' => Hash::make('donor123'),
        'role' => 'user'
    ]
);

echo "\nDonor Account:\n";
echo "Email: donor@bloodbank.test\n";
echo "Password: donor123\n";
echo "Role: user\n";
