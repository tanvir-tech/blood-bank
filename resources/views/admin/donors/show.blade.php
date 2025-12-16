@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8 max-w-4xl">
    <div class="flex justify-between items-start mb-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">{{ $donor->user->name }}</h1>
            <p class="text-gray-600 mt-1">
                Blood Type: <span class="font-bold text-red-600">{{ $donor->bloodType->name }}</span> 
                | NID: {{ $donor->nid_number }}
            </p>
        </div>
        <a href="{{ route('admin.donors.index') }}" class="text-blue-600 hover:text-blue-800 font-medium">
            ← Back to List
        </a>
    </div>

    <!-- Status Summary -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
        <div class="bg-blue-50 p-4 rounded-lg border border-blue-200">
            <p class="text-gray-600 text-sm">Current Status</p>
            <p class="text-2xl font-bold text-blue-600 mt-1">{{ ucfirst($donor->status) }}</p>
        </div>

        <div class="bg-yellow-50 p-4 rounded-lg border border-yellow-200">
            <p class="text-gray-600 text-sm">Donation Eligibility</p>
            <p class="text-2xl font-bold {{ $donor->is_eligible_to_donate ? 'text-green-600' : 'text-red-600' }} mt-1">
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
            <strong>Eligibility Reason:</strong> {{ $donor->eligibility_reason }}
        </div>
    @endif

    <!-- Admin Actions -->
    <div class="bg-white rounded-lg shadow p-6 mb-8">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Admin Actions</h2>

        <div class="space-y-4">
            <!-- Status Update -->
            <div class="border border-gray-300 rounded p-4">
                <h3 class="font-semibold text-gray-800 mb-3">Update Donor Status</h3>
                <form action="{{ route('admin.donors.update-status', $donor) }}" method="POST" class="flex gap-3 items-end">
                    @csrf
                    @method('PUT')
                    <div class="flex-1">
                        <select name="status" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                            <option value="active" {{ $donor->status === 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ $donor->status === 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded">
                        Update
                    </button>
                </form>
            </div>

            <!-- Eligibility Update -->
            <div class="border border-gray-300 rounded p-4">
                <h3 class="font-semibold text-gray-800 mb-3">Update Eligibility Status</h3>
                <form action="{{ route('admin.donors.update-eligibility', $donor) }}" method="POST" class="space-y-3">
                    @csrf
                    @method('PUT')
                    <div>
                        <label class="flex items-center space-x-3">
                            <input type="radio" name="is_eligible" value="1" {{ $donor->is_eligible_to_donate ? 'checked' : '' }}
                                class="w-4 h-4">
                            <span>Eligible to Donate</span>
                        </label>
                        <label class="flex items-center space-x-3 mt-2">
                            <input type="radio" name="is_eligible" value="0" {{ !$donor->is_eligible_to_donate ? 'checked' : '' }}
                                class="w-4 h-4">
                            <span>Not Eligible to Donate</span>
                        </label>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Reason (if not eligible)</label>
                        <textarea name="reason" rows="2" class="w-full px-4 py-2 border border-gray-300 rounded-lg"
                            placeholder="Optional reason...">{{ $donor->eligibility_reason }}</textarea>
                    </div>
                    <button type="submit" class="bg-yellow-600 hover:bg-yellow-700 text-white font-bold py-2 px-6 rounded">
                        Update Eligibility
                    </button>
                </form>
            </div>

            <!-- Record Donation -->
            <div class="border border-gray-300 rounded p-4">
                <h3 class="font-semibold text-gray-800 mb-3">Record New Donation</h3>
                <form action="{{ route('admin.donors.record-donation', $donor) }}" method="POST" class="space-y-3">
                    @csrf
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Units Donated</label>
                            <input type="number" name="units_donated" min="0.5" max="3" step="0.5" value="1"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Collection Location</label>
                            <input type="text" name="collection_location" placeholder="Blood Bank Name"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                        </div>
                    </div>
                    <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-6 rounded">
                        Record Donation
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Donor Information -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
        <!-- Personal Info -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-xl font-bold text-gray-800 mb-4">Personal Information</h3>
            <dl class="space-y-3">
                <div>
                    <dt class="text-gray-600 text-sm">Age</dt>
                    <dd class="text-lg font-semibold text-gray-800">{{ $donor->age }} years</dd>
                </div>
                <div>
                    <dt class="text-gray-600 text-sm">Gender</dt>
                    <dd class="text-lg font-semibold text-gray-800">{{ ucfirst($donor->gender) }}</dd>
                </div>
                <div>
                    <dt class="text-gray-600 text-sm">Weight</dt>
                    <dd class="text-lg font-semibold text-gray-800">{{ $donor->weight }} kg</dd>
                </div>
                <div>
                    <dt class="text-gray-600 text-sm">Chronic Disease</dt>
                    <dd class="text-lg font-semibold {{ $donor->has_chronic_disease ? 'text-red-600' : 'text-green-600' }}">
                        {{ $donor->has_chronic_disease ? 'Yes' : 'No' }}
                    </dd>
                </div>
            </dl>
        </div>

        <!-- Location Info -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-xl font-bold text-gray-800 mb-4">Location Information</h3>
            <dl class="space-y-3">
                <div>
                    <dt class="text-gray-600 text-sm">Division</dt>
                    <dd class="text-lg font-semibold text-gray-800">{{ $donor->division }}</dd>
                </div>
                <div>
                    <dt class="text-gray-600 text-sm">District</dt>
                    <dd class="text-lg font-semibold text-gray-800">{{ $donor->district }}</dd>
                </div>
                <div>
                    <dt class="text-gray-600 text-sm">Upazila</dt>
                    <dd class="text-lg font-semibold text-gray-800">{{ $donor->upazila }}</dd>
                </div>
                <div>
                    <dt class="text-gray-600 text-sm">Coordinates</dt>
                    <dd class="text-sm font-mono text-gray-800">{{ $donor->latitude }}, {{ $donor->longitude }}</dd>
                </div>
            </dl>
        </div>
    </div>

    <!-- Contact Information -->
    <div class="bg-white rounded-lg shadow p-6 mb-8">
        <h3 class="text-xl font-bold text-gray-800 mb-4">Contact Information</h3>
        <dl class="space-y-3">
            <div>
                <dt class="text-gray-600 text-sm">Primary Phone</dt>
                <dd class="text-lg font-mono text-gray-800">{{ $donor->phone_primary }}</dd>
            </div>
            @if ($donor->phone_secondary)
                <div>
                    <dt class="text-gray-600 text-sm">Secondary Phone</dt>
                    <dd class="text-lg font-mono text-gray-800">{{ $donor->phone_secondary }}</dd>
                </div>
            @endif
            <div>
                <dt class="text-gray-600 text-sm">Email</dt>
                <dd class="text-lg text-gray-800">{{ $donor->user->email }}</dd>
            </div>
        </dl>
    </div>

    <!-- Donation History -->
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-xl font-bold text-gray-800 mb-4">Donation History</h3>

        @if ($donations->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full border-collapse">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="border border-gray-300 px-4 py-2 text-left">Date</th>
                            <th class="border border-gray-300 px-4 py-2 text-left">Units</th>
                            <th class="border border-gray-300 px-4 py-2 text-left">Status</th>
                            <th class="border border-gray-300 px-4 py-2 text-left">Location</th>
                            <th class="border border-gray-300 px-4 py-2 text-left">Notes</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($donations as $donation)
                            <tr class="hover:bg-gray-50">
                                <td class="border border-gray-300 px-4 py-2">{{ $donation->donation_date->format('M d, Y H:i') }}</td>
                                <td class="border border-gray-300 px-4 py-2">{{ $donation->units_donated }}</td>
                                <td class="border border-gray-300 px-4 py-2">
                                    <span class="px-2 py-1 rounded-full text-sm {{ $donation->status === 'completed' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                        {{ ucfirst($donation->status) }}
                                    </span>
                                </td>
                                <td class="border border-gray-300 px-4 py-2">{{ $donation->collection_location ?? '-' }}</td>
                                <td class="border border-gray-300 px-4 py-2 text-sm">{{ $donation->notes ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{ $donations->links() }}
        @else
            <p class="text-gray-600 italic">No donation history recorded.</p>
        @endif
    </div>
</div>
@endsection
