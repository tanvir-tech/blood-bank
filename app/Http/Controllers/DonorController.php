<?php

namespace App\Http\Controllers;

use App\Models\Donor;
use App\Models\BloodType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DonorController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show donor registration form
     */
    public function create()
    {
        $bloodTypes = BloodType::all();
        $bangladeshDivisions = [
            'Dhaka' => ['Dhaka', 'Narayanganj', 'Gazipur', 'Shariatpur', 'Manikganj', 'Munshiganj', 'Tangail', 'Rajbari', 'Madaripur'],
            'Chittagong' => ['Chittagong', 'Cox\'s Bazar', 'Rangamati', 'Khagrachari', 'Noakhali', 'Lakshmipur', 'Comilla', 'Feni'],
            'Khulna' => ['Khulna', 'Barisal', 'Patuakhali', 'Pirojpur', 'Jhalokati', 'Bhola', 'Jessore', 'Satkhira', 'Narail'],
            'Rajshahi' => ['Rajshahi', 'Pabna', 'Bogra', 'Natore', 'Naogaon', 'Chapainawabganj'],
            'Rangpur' => ['Rangpur', 'Dinajpur', 'Nilphamari', 'Kurigram', 'Lalmonirhat', 'Thakurgaon'],
            'Mymensingh' => ['Mymensingh', 'Sherpur', 'Jamalpur', 'Netrokona'],
            'Barishal' => ['Barishal', 'Patuakhali', 'Pirojpur', 'Jhalokati', 'Bhola'],
            'Sylhet' => ['Sylhet', 'Moulvibazar', 'Habiganj', 'Sunamganj'],
        ];

        return view('donors.register', compact('bloodTypes', 'bangladeshDivisions'));
    }

    /**
     * Store donor registration
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nid_number' => 'required|unique:donors,nid_number',
            'blood_type_id' => 'required|exists:blood_types,id',
            'phone_primary' => 'required|unique:donors,phone_primary',
            'phone_secondary' => 'nullable|phone',
            'division' => 'required',
            'district' => 'required',
            'upazila' => 'required',
            'address' => 'required',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'age' => 'required|integer|min:18|max:65',
            'gender' => 'required|in:male,female,other',
            'weight' => 'required|numeric|min:50',
            'medical_history' => 'nullable|string',
            'has_chronic_disease' => 'boolean',
            'willing_to_donate' => 'boolean',
            'additional_notes' => 'nullable|string',
        ]);

        $donor = Donor::create([
            'user_id' => Auth::id(),
            ...$validated,
            'status' => 'active',
            'is_eligible_to_donate' => true,
        ]);

        $donor->checkDonationEligibility();
        $donor->save();

        return redirect()->route('donor.show', $donor)->with('success', 'Donor profile created successfully!');
    }

    /**
     * Show donor profile
     */
    public function show(Donor $donor)
    {
        $this->authorize('view', $donor);
        
        $donations = $donor->donations()->latest('donation_date')->paginate(10);
        
        return view('donors.show', compact('donor', 'donations'));
    }

    /**
     * Show edit form
     */
    public function edit(Donor $donor)
    {
        $this->authorize('update', $donor);
        
        $bloodTypes = BloodType::all();
        $bangladeshDivisions = $this->getBangladeshDivisions();

        return view('donors.edit', compact('donor', 'bloodTypes', 'bangladeshDivisions'));
    }

    /**
     * Update donor profile
     */
    public function update(Request $request, Donor $donor)
    {
        $this->authorize('update', $donor);

        $validated = $request->validate([
            'blood_type_id' => 'required|exists:blood_types,id',
            'phone_primary' => 'required|unique:donors,phone_primary,' . $donor->id,
            'phone_secondary' => 'nullable|phone',
            'division' => 'required',
            'district' => 'required',
            'upazila' => 'required',
            'address' => 'required',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'age' => 'required|integer|min:18|max:65',
            'weight' => 'required|numeric|min:50',
            'medical_history' => 'nullable|string',
            'has_chronic_disease' => 'boolean',
            'willing_to_donate' => 'boolean',
            'additional_notes' => 'nullable|string',
            'status' => 'required|in:active,inactive',
        ]);

        $donor->update($validated);
        $donor->checkDonationEligibility();
        $donor->save();

        return redirect()->route('donor.show', $donor)->with('success', 'Profile updated successfully!');
    }

    /**
     * Get Bangladesh divisions and districts
     */
    private function getBangladeshDivisions()
    {
        return [
            'Dhaka' => ['Dhaka', 'Narayanganj', 'Gazipur', 'Shariatpur', 'Manikganj', 'Munshiganj', 'Tangail', 'Rajbari', 'Madaripur'],
            'Chittagong' => ['Chittagong', 'Cox\'s Bazar', 'Rangamati', 'Khagrachari', 'Noakhali', 'Lakshmipur', 'Comilla', 'Feni'],
            'Khulna' => ['Khulna', 'Barisal', 'Patuakhali', 'Pirojpur', 'Jhalokati', 'Bhola', 'Jessore', 'Satkhira', 'Narail'],
            'Rajshahi' => ['Rajshahi', 'Pabna', 'Bogra', 'Natore', 'Naogaon', 'Chapainawabganj'],
            'Rangpur' => ['Rangpur', 'Dinajpur', 'Nilphamari', 'Kurigram', 'Lalmonirhat', 'Thakurgaon'],
            'Mymensingh' => ['Mymensingh', 'Sherpur', 'Jamalpur', 'Netrokona'],
            'Barishal' => ['Barishal', 'Patuakhali', 'Pirojpur', 'Jhalokati', 'Bhola'],
            'Sylhet' => ['Sylhet', 'Moulvibazar', 'Habiganj', 'Sunamganj'],
        ];
    }
}
