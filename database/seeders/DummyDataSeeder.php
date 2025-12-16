<?php

namespace Database\Seeders;

use App\Models\BloodType;
use App\Models\Donor;
use App\Models\Donation;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class DummyDataSeeder extends Seeder
{
    public function run(): void
    {
        // Get existing donors
        $donors = Donor::all();

        if ($donors->isEmpty()) {
            echo "❌ No donors found. Please run CreateTestUsersSeeder first.\n";
            return;
        }

        // Add donation records to existing donors
        $donationCount = 0;
        foreach ($donors as $donor) {
            // Create 2-5 donation records for each donor
            $count = rand(2, 5);
            for ($i = 0; $i < $count; $i++) {
                Donation::create([
                    'donor_id' => $donor->id,
                    'blood_type_id' => $donor->blood_type_id,
                    'units_donated' => rand(1, 2),
                    'collection_location' => 'Blood Bank ' . ($i + 1),
                    'donation_date' => Carbon::now()->subDays(rand(50, 365)),
                    'status' => 'completed',
                    'notes' => 'Routine donation'
                ]);
                $donationCount++;
            }
        }

        echo "✅ Created $donationCount donation records for {$donors->count()} donors!\n";
        echo "📊 Each donor has 2-5 donation records\n";
        echo "🩸 Database ready for admin dashboard demonstration!\n";
    }
}
