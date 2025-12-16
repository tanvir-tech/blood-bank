<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;

class Donor extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'blood_type_id',
        'nid_number',
        'phone_primary',
        'phone_secondary',
        'division',
        'district',
        'upazila',
        'address',
        'latitude',
        'longitude',
        'age',
        'gender',
        'weight',
        'medical_history',
        'has_chronic_disease',
        'status',
        'last_donation_date',
        'is_eligible_to_donate',
        'eligibility_reason',
        'willing_to_donate',
        'additional_notes',
    ];

    protected $casts = [
        'last_donation_date' => 'datetime',
        'has_chronic_disease' => 'boolean',
        'is_eligible_to_donate' => 'boolean',
        'willing_to_donate' => 'boolean',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function bloodType()
    {
        return $this->belongsTo(BloodType::class);
    }

    public function donations()
    {
        return $this->hasMany(Donation::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeInactive($query)
    {
        return $query->where('status', 'inactive');
    }

    public function scopeEligibleToDonate($query)
    {
        return $query->where('is_eligible_to_donate', true)
            ->where('status', 'active')
            ->where('willing_to_donate', true);
    }

    public function scopeByBloodType($query, $bloodTypeId)
    {
        return $query->where('blood_type_id', $bloodTypeId);
    }

    public function scopeByDivision($query, $division)
    {
        return $query->where('division', $division);
    }

    public function scopeByDistrict($query, $district)
    {
        return $query->where('district', $district);
    }

    // Methods
    /**
     * Check if donor is eligible to donate (120 days rule)
     */
    public function checkDonationEligibility()
    {
        if (!$this->willing_to_donate || $this->status === 'inactive') {
            $this->is_eligible_to_donate = false;
            $this->eligibility_reason = 'Donor is not in active mode or unwilling to donate.';
            return false;
        }

        if ($this->has_chronic_disease) {
            $this->is_eligible_to_donate = false;
            $this->eligibility_reason = 'Donor has chronic disease.';
            return false;
        }

        if ($this->weight < 50) {
            $this->is_eligible_to_donate = false;
            $this->eligibility_reason = 'Donor weight is below minimum requirement (50kg).';
            return false;
        }

        if ($this->age < 18 || $this->age > 65) {
            $this->is_eligible_to_donate = false;
            $this->eligibility_reason = 'Donor age is outside acceptable range (18-65 years).';
            return false;
        }

        // Check 120-day rule
        if ($this->last_donation_date) {
            $daysSinceDonation = $this->last_donation_date->diffInDays(Carbon::now());
            if ($daysSinceDonation < 120) {
                $this->is_eligible_to_donate = false;
                $nextEligibleDate = $this->last_donation_date->copy()->addDays(120);
                $this->eligibility_reason = "Last donation was {$daysSinceDonation} days ago. Eligible again on {$nextEligibleDate->format('Y-m-d')}";
                return false;
            }
        }

        $this->is_eligible_to_donate = true;
        $this->eligibility_reason = null;
        return true;
    }

    /**
     * Record a new donation
     */
    public function recordDonation($units = 1, $location = null)
    {
        $this->last_donation_date = Carbon::now();
        $this->save();

        Donation::create([
            'donor_id' => $this->id,
            'blood_type_id' => $this->blood_type_id,
            'donation_date' => Carbon::now(),
            'units_donated' => $units,
            'status' => 'completed',
            'collection_location' => $location,
        ]);

        $this->checkDonationEligibility();
        $this->save();
    }

    /**
     * Calculate distance from a point (in km)
     * Uses Haversine formula
     */
    public function distanceFrom($latitude, $longitude)
    {
        if (!$this->latitude || !$this->longitude) {
            return null;
        }

        $earthRadiusKm = 6371;

        $dLat = deg2rad($latitude - $this->latitude);
        $dLng = deg2rad($longitude - $this->longitude);

        $a = sin($dLat / 2) * sin($dLat / 2) +
             cos(deg2rad($this->latitude)) * cos(deg2rad($latitude)) *
             sin($dLng / 2) * sin($dLng / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        $distance = $earthRadiusKm * $c;

        return round($distance, 2);
    }

    /**
     * Check if phone should be visible
     */
    public function canShowPhone($user = null)
    {
        // Admin can always see phone
        if ($user && $user->hasRole('admin')) {
            return true;
        }

        // Only show phone if donor is in active mode
        return $this->status === 'active';
    }
}
