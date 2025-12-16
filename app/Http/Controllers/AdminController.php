<?php

namespace App\Http\Controllers;

use App\Models\Donor;
use App\Models\BloodType;
use App\Models\Donation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('admin'); // Assumes admin middleware exists
    }

    /**
     * Admin dashboard
     */
    public function dashboard()
    {
        $totalDonors = Donor::count();
        $activeDonors = Donor::active()->count();
        $eligibleDonors = Donor::eligibleToDonate()->count();
        $totalDonations = Donation::completed()->count();
        $bloodTypeDistribution = BloodType::withCount('donors')->get();

        return view('admin.dashboard', compact(
            'totalDonors',
            'activeDonors',
            'eligibleDonors',
            'totalDonations',
            'bloodTypeDistribution'
        ));
    }

    /**
     * List all donors (admin view)
     */
    public function donors(Request $request)
    {
        $query = Donor::with(['user', 'bloodType'])->latest();

        // Filter by status
        if ($request->get('status')) {
            $query->where('status', $request->get('status'));
        }

        // Filter by blood type
        if ($request->get('blood_type')) {
            $query->where('blood_type_id', $request->get('blood_type'));
        }

        // Filter by eligibility
        if ($request->get('eligibility')) {
            $query->where('is_eligible_to_donate', $request->get('eligibility') === 'eligible');
        }

        // Search by name or phone
        if ($request->get('search')) {
            $search = $request->get('search');
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            })->orWhere('phone_primary', 'like', "%{$search}%")
              ->orWhere('nid_number', 'like', "%{$search}%");
        }

        $donors = $query->paginate(15);
        $bloodTypes = BloodType::all();

        return view('admin.donors.index', compact('donors', 'bloodTypes'));
    }

    /**
     * View individual donor (admin)
     */
    public function viewDonor(Donor $donor)
    {
        $donations = $donor->donations()->latest('donation_date')->paginate(10);
        
        return view('admin.donors.show', compact('donor', 'donations'));
    }

    /**
     * Update donor status (admin)
     */
    public function updateDonorStatus(Request $request, Donor $donor)
    {
        $validated = $request->validate([
            'status' => 'required|in:active,inactive',
        ]);

        $donor->update(['status' => $validated['status']]);
        $donor->checkDonationEligibility();
        $donor->save();

        return redirect()->back()->with('success', 'Donor status updated!');
    }

    /**
     * Manually update eligibility status
     */
    public function updateEligibility(Request $request, Donor $donor)
    {
        $validated = $request->validate([
            'is_eligible' => 'required|boolean',
            'reason' => 'nullable|string',
        ]);

        $donor->is_eligible_to_donate = $validated['is_eligible'];
        $donor->eligibility_reason = $validated['reason'] ?? null;
        $donor->save();

        return redirect()->back()->with('success', 'Eligibility updated!');
    }

    /**
     * Record donation
     */
    public function recordDonation(Request $request, Donor $donor)
    {
        $validated = $request->validate([
            'units_donated' => 'required|numeric|min:0.5|max:3',
            'collection_location' => 'nullable|string',
        ]);

        $donor->recordDonation(
            $validated['units_donated'],
            $validated['collection_location']
        );

        return redirect()->back()->with('success', 'Donation recorded successfully!');
    }

    /**
     * View all donations
     */
    public function donations(Request $request)
    {
        $query = Donation::with(['donor', 'bloodType'])->latest('donation_date');

        if ($request->get('donor_id')) {
            $query->where('donor_id', $request->get('donor_id'));
        }

        if ($request->get('blood_type')) {
            $query->where('blood_type_id', $request->get('blood_type'));
        }

        if ($request->get('status')) {
            $query->where('status', $request->get('status'));
        }

        $donations = $query->paginate(20);
        $bloodTypes = BloodType::all();

        return view('admin.donations.index', compact('donations', 'bloodTypes'));
    }

    /**
     * Donor statistics and reports
     */
    public function reports()
    {
        $bloodTypeStats = BloodType::with('donors')
            ->get()
            ->map(function ($bloodType) {
                return [
                    'blood_type' => $bloodType->name,
                    'total_donors' => $bloodType->donors()->count(),
                    'active_donors' => $bloodType->donors()->active()->count(),
                    'eligible_donors' => $bloodType->donors()->eligibleToDonate()->count(),
                    'donations_count' => $bloodType->donations()->completed()->count(),
                ];
            });

        $divisionStats = Donor::groupBy('division')
            ->selectRaw('division, count(*) as total, 
                        sum(case when status = "active" then 1 else 0 end) as active,
                        sum(case when is_eligible_to_donate = true then 1 else 0 end) as eligible')
            ->get();

        return view('admin.reports', compact('bloodTypeStats', 'divisionStats'));
    }
}
