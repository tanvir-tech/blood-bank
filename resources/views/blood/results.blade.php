@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="mb-8">
        <a href="{{ route('blood.search') }}" class="text-blue-600 hover:text-blue-800 font-medium">
            ← Back to Search
        </a>
        <h1 class="text-4xl font-bold mt-4 text-gray-800">Search Results</h1>
        <p class="text-gray-600 mt-2">
            Blood Type: <span class="font-bold text-red-600">{{ $bloodType->name }}</span>
            | Results: <span class="font-bold">{{ $donorsWithDistance->count() }}</span>
            | Radius: <span class="font-bold">{{ $radius }} km</span>
        </p>
    </div>

    @if ($donorsWithDistance->count() > 0)
        <div class="grid gap-6">
            @foreach ($donorsWithDistance as $donor)
                <div class="bg-white rounded-lg shadow-lg p-6 border-l-4 border-red-500">
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-4">
                        <!-- Donor Info -->
                        <div class="md:col-span-2">
                            <h2 class="text-2xl font-bold text-gray-800">{{ $donor->user->name }}</h2>
                            <div class="mt-2 space-y-1">
                                <p class="text-gray-600">
                                    <strong>Blood Type:</strong> 
                                    <span class="text-red-600 font-bold text-lg">{{ $donor->bloodType->name }}</span>
                                </p>
                                <p class="text-gray-600">
                                    <strong>Status:</strong>
                                    <span class="px-2 py-1 rounded-full text-sm font-bold
                                        {{ $donor->status === 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                        {{ ucfirst($donor->status) }}
                                    </span>
                                </p>
                            </div>
                        </div>

                        <!-- Distance and Location -->
                        <div class="md:col-span-2">
                            <div class="text-right">
                                <p class="text-3xl font-bold text-blue-600">{{ $donor->distance }} km</p>
                                <p class="text-gray-600 mt-1">{{ $donor->division }}, {{ $donor->district }}</p>
                                <p class="text-sm text-gray-500 mt-2">
                                    {{ $donor->upazila }} • {{ $donor->address }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">

                    <!-- Health & Donation Info -->
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-4">
                        <div>
                            <p class="text-gray-600 text-sm">Age</p>
                            <p class="text-lg font-semibold text-gray-800">{{ $donor->age }} years</p>
                        </div>
                        <div>
                            <p class="text-gray-600 text-sm">Weight</p>
                            <p class="text-lg font-semibold text-gray-800">{{ $donor->weight }} kg</p>
                        </div>
                        <div>
                            <p class="text-gray-600 text-sm">Donations</p>
                            <p class="text-lg font-semibold text-gray-800">{{ $donor->donations()->completed()->count() }}</p>
                        </div>
                        <div>
                            <p class="text-gray-600 text-sm">Eligibility</p>
                            <p class="text-lg font-semibold {{ $donor->is_eligible_to_donate ? 'text-green-600' : 'text-red-600' }}">
                                {{ $donor->is_eligible_to_donate ? '✓ Eligible' : '✗ Not Eligible' }}
                            </p>
                        </div>
                    </div>

                    @if ($donor->last_donation_date)
                        <div class="bg-blue-50 border border-blue-200 p-3 rounded mb-4 text-sm">
                            <strong>Last Donation:</strong> {{ $donor->last_donation_date->format('M d, Y') }}
                            ({{ $donor->last_donation_date->diffInDays(now()) }} days ago)
                        </div>
                    @endif

                    @if (!$donor->is_eligible_to_donate && $donor->eligibility_reason)
                        <div class="bg-yellow-50 border border-yellow-200 p-3 rounded mb-4 text-sm">
                            <strong>⚠️ Note:</strong> {{ $donor->eligibility_reason }}
                        </div>
                    @endif

                    <!-- Contact & Action -->
                    <div class="flex flex-col md:flex-row gap-4 items-start md:items-center justify-between">
                        <div>
                            @if ($donor->canShowPhone(Auth::user()))
                                <div>
                                    <p class="text-gray-600 text-sm mb-1">Contact:</p>
                                    <p class="text-lg font-semibold text-gray-800">{{ $donor->phone_primary }}</p>
                                    @if ($donor->phone_secondary)
                                        <p class="text-sm text-gray-600">{{ $donor->phone_secondary }}</p>
                                    @endif
                                </div>
                            @else
                                <div class="bg-gray-100 p-3 rounded">
                                    <p class="text-gray-600 text-sm mb-1">Contact:</p>
                                    <p class="text-gray-500 italic">Hidden - Donor is in inactive mode</p>
                                    <p class="text-xs text-gray-500 mt-1">Only admin can view phone numbers</p>
                                </div>
                            @endif
                        </div>

                        <div class="flex gap-2">
                            <a href="{{ route('donor.show', $donor) }}" 
                                class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-lg transition duration-200">
                                View Profile
                            </a>
                            @if ($donor->canShowPhone(Auth::user()))
                                <a href="tel:{{ $donor->phone_primary }}" 
                                    class="bg-green-600 hover:bg-green-700 text-white font-semibold py-2 px-4 rounded-lg transition duration-200">
                                    Call
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-8 text-center">
            <p class="text-lg text-gray-700 mb-4">
                😕 No donors found matching your criteria
            </p>
            <p class="text-gray-600 mb-6">
                Try expanding your search radius or changing your filters.
            </p>
            <a href="{{ route('blood.search') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg transition duration-200">
                Back to Search
            </a>
        </div>
    @endif
</div>
@endsection
