@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8 max-w-4xl">
    <div class="bg-white rounded-lg shadow-lg p-8">
        <div class="flex justify-between items-start mb-6">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">{{ $donor->user->name }}</h1>
                <p class="text-gray-600 mt-1">Blood Type: <span class="font-bold text-red-600">{{ $donor->bloodType->name }}</span></p>
            </div>
            <div class="text-right">
                <span class="inline-block px-4 py-2 rounded-full text-sm font-bold
                    {{ $donor->status === 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                    {{ ucfirst($donor->status) }}
                </span>
            </div>
        </div>

        <hr class="my-6">

        <!-- Donor Status and Eligibility -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
            <div class="bg-blue-50 p-4 rounded-lg border border-blue-200">
                <p class="text-gray-600 text-sm">Current Status</p>
                <p class="text-2xl font-bold text-blue-600 mt-1">
                    {{ ucfirst($donor->status) }}
                </p>
            </div>

            <div class="bg-yellow-50 p-4 rounded-lg border border-yellow-200">
                <p class="text-gray-600 text-sm">Donation Eligibility</p>
                <p class="text-2xl font-bold
                    {{ $donor->is_eligible_to_donate ? 'text-green-600' : 'text-red-600' }} mt-1">
                    {{ $donor->is_eligible_to_donate ? 'Eligible' : 'Not Eligible' }}
                </p>
            </div>

            <div class="bg-purple-50 p-4 rounded-lg border border-purple-200">
                <p class="text-gray-600 text-sm">Total Donations</p>
                <p class="text-2xl font-bold text-purple-600 mt-1">
                    {{ $donor->donations()->completed()->count() }}
                </p>
            </div>
        </div>

        @if (!$donor->is_eligible_to_donate && $donor->eligibility_reason)
            <div class="bg-yellow-100 border border-yellow-400 text-yellow-800 px-4 py-3 rounded mb-6">
                <strong>Eligibility Note:</strong> {{ $donor->eligibility_reason }}
            </div>
        @endif

        <!-- Personal Information -->
        <div class="mb-8">
            <h2 class="text-2xl font-bold text-gray-800 mb-4 pb-2 border-b-2 border-red-500">
                Personal Information
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <p class="text-gray-600 text-sm">National ID (NID)</p>
                    <p class="text-lg font-semibold text-gray-800">{{ $donor->nid_number }}</p>
                </div>
                <div>
                    <p class="text-gray-600 text-sm">Age</p>
                    <p class="text-lg font-semibold text-gray-800">{{ $donor->age }} years</p>
                </div>
                <div>
                    <p class="text-gray-600 text-sm">Gender</p>
                    <p class="text-lg font-semibold text-gray-800">{{ ucfirst($donor->gender) }}</p>
                </div>
                <div>
                    <p class="text-gray-600 text-sm">Weight</p>
                    <p class="text-lg font-semibold text-gray-800">{{ $donor->weight }} kg</p>
                </div>
            </div>
        </div>

        <!-- Contact Information -->
        <div class="mb-8">
            <h2 class="text-2xl font-bold text-gray-800 mb-4 pb-2 border-b-2 border-red-500">
                Contact Information
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <p class="text-gray-600 text-sm">Primary Phone</p>
                    @if ($donor->canShowPhone(Auth::user()))
                        <p class="text-lg font-semibold text-gray-800">{{ $donor->phone_primary }}</p>
                    @else
                        <p class="text-lg font-semibold text-gray-500 italic">Hidden (Donor in inactive mode)</p>
                    @endif
                </div>
                @if ($donor->phone_secondary)
                    <div>
                        <p class="text-gray-600 text-sm">Secondary Phone</p>
                        @if ($donor->canShowPhone(Auth::user()))
                            <p class="text-lg font-semibold text-gray-800">{{ $donor->phone_secondary }}</p>
                        @else
                            <p class="text-lg font-semibold text-gray-500 italic">Hidden</p>
                        @endif
                    </div>
                @endif
                <div>
                    <p class="text-gray-600 text-sm">Email</p>
                    <p class="text-lg font-semibold text-gray-800">{{ $donor->user->email }}</p>
                </div>
            </div>
        </div>

        <!-- Location Information -->
        <div class="mb-8">
            <h2 class="text-2xl font-bold text-gray-800 mb-4 pb-2 border-b-2 border-red-500">
                Location Information
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <p class="text-gray-600 text-sm">Division</p>
                    <p class="text-lg font-semibold text-gray-800">{{ $donor->division }}</p>
                </div>
                <div>
                    <p class="text-gray-600 text-sm">District</p>
                    <p class="text-lg font-semibold text-gray-800">{{ $donor->district }}</p>
                </div>
                <div>
                    <p class="text-gray-600 text-sm">Upazila</p>
                    <p class="text-lg font-semibold text-gray-800">{{ $donor->upazila }}</p>
                </div>
                <div>
                    <p class="text-gray-600 text-sm">Coordinates</p>
                    <p class="text-lg font-semibold text-gray-800">{{ $donor->latitude }}, {{ $donor->longitude }}</p>
                </div>
                <div class="md:col-span-2">
                    <p class="text-gray-600 text-sm">Address</p>
                    <p class="text-lg font-semibold text-gray-800">{{ $donor->address }}</p>
                </div>
            </div>
        </div>

        <!-- Health Information -->
        <div class="mb-8">
            <h2 class="text-2xl font-bold text-gray-800 mb-4 pb-2 border-b-2 border-red-500">
                Health Information
            </h2>
            <div class="space-y-4">
                @if ($donor->medical_history)
                    <div>
                        <p class="text-gray-600 text-sm">Medical History</p>
                        <p class="text-gray-800">{{ $donor->medical_history }}</p>
                    </div>
                @endif
                <div>
                    <p class="text-gray-600 text-sm">Chronic Disease</p>
                    <p class="text-lg font-semibold {{ $donor->has_chronic_disease ? 'text-red-600' : 'text-green-600' }}">
                        {{ $donor->has_chronic_disease ? 'Yes' : 'No' }}
                    </p>
                </div>
                <div>
                    <p class="text-gray-600 text-sm">Willing to Donate</p>
                    <p class="text-lg font-semibold {{ $donor->willing_to_donate ? 'text-green-600' : 'text-red-600' }}">
                        {{ $donor->willing_to_donate ? 'Yes' : 'No' }}
                    </p>
                </div>
            </div>
        </div>

        <!-- Donation History -->
        <div class="mb-8">
            <h2 class="text-2xl font-bold text-gray-800 mb-4 pb-2 border-b-2 border-red-500">
                Donation History
            </h2>

            @if ($donations->count() > 0)
                <div class="overflow-x-auto">
                    <table class="min-w-full border-collapse border border-gray-300">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="border border-gray-300 px-4 py-2 text-left">Date</th>
                                <th class="border border-gray-300 px-4 py-2 text-left">Units</th>
                                <th class="border border-gray-300 px-4 py-2 text-left">Status</th>
                                <th class="border border-gray-300 px-4 py-2 text-left">Location</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($donations as $donation)
                                <tr class="hover:bg-gray-50">
                                    <td class="border border-gray-300 px-4 py-2">
                                        {{ $donation->donation_date->format('M d, Y') }}
                                    </td>
                                    <td class="border border-gray-300 px-4 py-2">{{ $donation->units_donated }}</td>
                                    <td class="border border-gray-300 px-4 py-2">
                                        <span class="px-2 py-1 rounded-full text-sm
                                            {{ $donation->status === 'completed' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                            {{ ucfirst($donation->status) }}
                                        </span>
                                    </td>
                                    <td class="border border-gray-300 px-4 py-2">{{ $donation->collection_location ?? 'N/A' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{ $donations->links() }}
            @else
                <p class="text-gray-600 italic">No donation history yet.</p>
            @endif
        </div>

        <!-- Last Donation Info -->
        @if ($donor->last_donation_date)
            <div class="bg-blue-50 border border-blue-200 p-4 rounded mb-8">
                <p class="text-gray-700">
                    <strong>Last Donation:</strong> {{ $donor->last_donation_date->format('M d, Y') }}
                    <br>
                    <strong>Days Since Last Donation:</strong> {{ $donor->last_donation_date->diffInDays(now()) }} days
                    @if ($donor->last_donation_date->diffInDays(now()) < 120)
                        <br>
                        <strong>Next Eligible Date:</strong> {{ $donor->last_donation_date->copy()->addDays(120)->format('M d, Y') }}
                    @endif
                </p>
            </div>
        @endif

        <!-- Action Buttons -->
        @if (Auth::user()->id === $donor->user_id)
            <div class="flex gap-4 justify-center md:justify-start">
                <a href="{{ route('donor.edit', $donor) }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg transition duration-200">
                    Edit Profile
                </a>
                <a href="{{ route('blood.search') }}" class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-6 rounded-lg transition duration-200">
                    Find Blood Donors
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
