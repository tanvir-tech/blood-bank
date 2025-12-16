<?php

namespace App\Http\Controllers;

use App\Models\Donor;
use App\Models\BloodType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BloodSearchController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show search form
     */
    public function search()
    {
        $bloodTypes = BloodType::all();
        $divisions = ['Dhaka', 'Chittagong', 'Khulna', 'Rajshahi', 'Rangpur', 'Mymensingh', 'Barishal', 'Sylhet'];
        
        return view('blood.search', compact('bloodTypes', 'divisions'));
    }

    /**
     * Search donors with filters and distance calculation
     */
    public function results(Request $request)
    {
        $validated = $request->validate([
            'blood_type_id' => 'required|exists:blood_types,id',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'radius' => 'nullable|numeric|min:1|max:500', // in km
            'division' => 'nullable|string',
            'status_filter' => 'nullable|in:active,all', // Show active only or all
        ]);

        $radius = $validated['radius'] ?? 50; // Default 50km
        $statusFilter = $validated['status_filter'] ?? 'active';
        $userLatitude = $validated['latitude'];
        $userLongitude = $validated['longitude'];

        // Start query
        $donors = Donor::query()
            ->byBloodType($validated['blood_type_id'])
            ->eligibleToDonate();

        // Filter by status
        if ($statusFilter === 'active') {
            $donors = $donors->active();
        }

        // Filter by division if provided
        if ($validated['division']) {
            $donors = $donors->byDivision($validated['division']);
        }

        $donors = $donors->get();

        // Calculate distance for each donor and filter by radius
        $donorsWithDistance = $donors->map(function ($donor) use ($userLatitude, $userLongitude, $radius) {
            $distance = $donor->distanceFrom($userLatitude, $userLongitude);
            
            if ($distance !== null && $distance <= $radius) {
                $donor->distance = $distance;
                return $donor;
            }
            
            return null;
        })->filter()->sortBy('distance'); // Sort by distance (nearest first)

        $bloodType = BloodType::find($validated['blood_type_id']);
        $showResults = true;

        return view('blood.results', compact('donorsWithDistance', 'bloodType', 'showResults', 'userLatitude', 'userLongitude', 'radius'));
    }

    /**
     * Get donor contact info (with permission checks)
     */
    public function getDonorContact(Donor $donor)
    {
        $user = Auth::user();

        // Check permissions
        if ($user->id !== $donor->user_id && !$user->hasRole('admin')) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        // Check if phone should be shown
        if (!$donor->canShowPhone($user)) {
            return response()->json([
                'message' => 'Donor phone number is not visible. Donor must be in active mode to show contact information.'
            ]);
        }

        return response()->json([
            'phone_primary' => $donor->phone_primary,
            'phone_secondary' => $donor->phone_secondary,
            'name' => $donor->user->name,
            'email' => $donor->user->email,
        ]);
    }

    /**
     * API endpoint for distance search (for AJAX)
     */
    public function apiSearch(Request $request)
    {
        $validated = $request->validate([
            'blood_type_id' => 'required|exists:blood_types,id',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'radius' => 'nullable|numeric|min:1|max:500',
            'division' => 'nullable|string',
            'status_filter' => 'nullable|in:active,all',
        ]);

        $radius = $validated['radius'] ?? 50;
        $statusFilter = $validated['status_filter'] ?? 'active';
        $userLatitude = $validated['latitude'];
        $userLongitude = $validated['longitude'];

        $donors = Donor::query()
            ->with(['user', 'bloodType'])
            ->byBloodType($validated['blood_type_id'])
            ->eligibleToDonate();

        if ($statusFilter === 'active') {
            $donors = $donors->active();
        }

        if ($validated['division'] ?? false) {
            $donors = $donors->byDivision($validated['division']);
        }

        $donors = $donors->get()->map(function ($donor) use ($userLatitude, $userLongitude, $radius) {
            $distance = $donor->distanceFrom($userLatitude, $userLongitude);
            
            if ($distance !== null && $distance <= $radius) {
                return [
                    'id' => $donor->id,
                    'name' => $donor->user->name,
                    'blood_type' => $donor->bloodType->name,
                    'distance' => $distance,
                    'address' => $donor->address,
                    'division' => $donor->division,
                    'district' => $donor->district,
                    'upazila' => $donor->upazila,
                    'status' => $donor->status,
                    'phone' => $donor->canShowPhone(auth()->user()) ? $donor->phone_primary : '***-***-****',
                    'is_eligible' => $donor->is_eligible_to_donate,
                    'eligible_reason' => $donor->eligibility_reason,
                ];
            }
            
            return null;
        })->filter()->sortBy('distance')->values();

        return response()->json([
            'success' => true,
            'count' => $donors->count(),
            'donors' => $donors,
        ]);
    }
}
