@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-4xl font-bold text-gray-800">Blood Donations</h1>
        <a href="{{ route('admin.dashboard') }}" class="text-blue-600 hover:text-blue-800 font-medium">
            ← Back to Dashboard
        </a>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow p-6 mb-8">
        <form method="GET" action="{{ route('admin.donations.index') }}" class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <!-- Blood Type Filter -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Blood Type</label>
                    <select name="blood_type" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="">All Blood Types</option>
                        @foreach ($bloodTypes as $type)
                            <option value="{{ $type->id }}" {{ request('blood_type') == $type->id ? 'selected' : '' }}>
                                {{ $type->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Status Filter -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                    <select name="status" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="">All Status</option>
                        <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                </div>

                <div class="flex items-end">
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded w-full">
                        Filter
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Donations Table -->
    @if ($donations->count() > 0)
        <div class="bg-white rounded-lg shadow overflow-x-auto">
            <table class="w-full border-collapse">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="border border-gray-300 px-4 py-2 text-left">Donor Name</th>
                        <th class="border border-gray-300 px-4 py-2 text-left">Blood Type</th>
                        <th class="border border-gray-300 px-4 py-2 text-left">Donation Date</th>
                        <th class="border border-gray-300 px-4 py-2 text-center">Units</th>
                        <th class="border border-gray-300 px-4 py-2 text-left">Status</th>
                        <th class="border border-gray-300 px-4 py-2 text-left">Location</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($donations as $donation)
                        <tr class="hover:bg-gray-50">
                            <td class="border border-gray-300 px-4 py-2">
                                <a href="{{ route('admin.donors.show', $donation->donor) }}" class="text-blue-600 hover:text-blue-800 font-semibold">
                                    {{ $donation->donor->user->name }}
                                </a>
                            </td>
                            <td class="border border-gray-300 px-4 py-2">
                                <span class="text-red-600 font-bold">{{ $donation->bloodType->name }}</span>
                            </td>
                            <td class="border border-gray-300 px-4 py-2">
                                {{ $donation->donation_date->format('M d, Y H:i') }}
                            </td>
                            <td class="border border-gray-300 px-4 py-2 text-center font-semibold">
                                {{ $donation->units_donated }}
                            </td>
                            <td class="border border-gray-300 px-4 py-2">
                                <span class="px-3 py-1 rounded-full text-sm font-bold
                                    {{ $donation->status === 'completed' ? 'bg-green-100 text-green-800' : ($donation->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                    {{ ucfirst($donation->status) }}
                                </span>
                            </td>
                            <td class="border border-gray-300 px-4 py-2">{{ $donation->collection_location ?? '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $donations->links() }}
        </div>
    @else
        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-8 text-center">
            <p class="text-lg text-gray-700">No donations found</p>
        </div>
    @endif
</div>
@endsection
