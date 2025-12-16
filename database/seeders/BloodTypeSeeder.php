<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\BloodType;

class BloodTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $bloodTypes = [
            ['name' => 'O+', 'description' => 'O Positive - Universal Donor'],
            ['name' => 'O-', 'description' => 'O Negative - Universal Donor for Emergencies'],
            ['name' => 'A+', 'description' => 'A Positive'],
            ['name' => 'A-', 'description' => 'A Negative'],
            ['name' => 'B+', 'description' => 'B Positive'],
            ['name' => 'B-', 'description' => 'B Negative'],
            ['name' => 'AB+', 'description' => 'AB Positive - Universal Recipient'],
            ['name' => 'AB-', 'description' => 'AB Negative - Universal Recipient'],
        ];

        foreach ($bloodTypes as $type) {
            BloodType::create($type);
        }
    }
}
