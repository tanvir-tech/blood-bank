@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-4xl font-bold text-gray-800">Manage Donors</h1>
        <a href="{{ route('admin.dashboard') }}" class="text-blue-600 hover:text-blue-800 font-medium">
            ← Back to Dashboard
        </a>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow p-6 mb-8">
        <form method="GET" action="{{ route('admin.donors.index') }}" class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <!-- Search -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Search</label>
                    <input type="text" name="search" placeholder="Name, Email, Phone, or NID"
                        value="{{ request('search') }}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>

                <!-- Status Filter -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                    <select name="status" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="">All Status</option>
                        <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>

                <!-- Blood Type Filter -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Blood Type</label>
                    <select name="blood_type" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="">All Types</option>
                        @foreach ($bloodTypes as $type)
                            <option value="{{ $type->id }}" {{ request('blood_type') == $type->id ? 'selected' : '' }}>
                                {{ $type->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Eligibility Filter -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Eligibility</label>
                    <select name="eligibility" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="">All</option>
                        <option value="eligible" {{ request('eligibility') === 'eligible' ? 'selected' : '' }}>Eligible</option>
                        <option value="ineligible" {{ request('eligibility') === 'ineligible' ? 'selected' : '' }}>Ineligible</option>
                    </select>
                </div>
            </div>

            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded">
                Apply Filters
            </button>
        </form>
    </div>

    <!-- Donors Table -->
    @if ($donors->count() > 0)
        <div class="bg-white rounded-lg shadow overflow-x-auto">
            <table class="w-full border-collapse">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="border border-gray-300 px-4 py-2 text-left">Name</th>
                        <th class="border border-gray-300 px-4 py-2 text-left">Blood Type</th>
                        <th class="border border-gray-300 px-4 py-2 text-left">Phone</th>
                        <th class="border border-gray-300 px-4 py-2 text-left">Division</th>
                        <th class="border border-gray-300 px-4 py-2 text-center">Status</th>
                        <th class="border border-gray-300 px-4 py-2 text-center">Eligible</th>
                        <th class="border border-gray-300 px-4 py-2 text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($donors as $donor)
                        <tr class="hover:bg-gray-50">
                            <td class="border border-gray-300 px-4 py-2">
                                <div>
                                    <p class="font-semibold text-gray-800">{{ $donor->user->name }}</p>
                                    <p class="text-sm text-gray-600">{{ $donor->user->email }}</p>
                                </div>
                            </td>
                            <td class="border border-gray-300 px-4 py-2">
                                <span class="text-red-600 font-bold">{{ $donor->bloodType->name }}</span>
                            </td>
                            <td class="border border-gray-300 px-4 py-2">
                                <p class="font-mono">{{ $donor->phone_primary }}</p>
                            </td>
                            <td class="border border-gray-300 px-4 py-2">{{ $donor->division }}</td>
                            <td class="border border-gray-300 px-4 py-2 text-center">
                                <span class="px-3 py-1 rounded-full text-sm font-bold
                                    {{ $donor->status === 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ ucfirst($donor->status) }}
                                </span>
                            </td>
                            <td class="border border-gray-300 px-4 py-2 text-center">
                                <span class="px-3 py-1 rounded-full text-sm font-bold
                                    {{ $donor->is_eligible_to_donate ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                    {{ $donor->is_eligible_to_donate ? '✓' : '✗' }}
                                </span>
                            </td>
                            <td class="border border-gray-300 px-4 py-2 text-center">
                                <a href="{{ route('admin.donors.show', $donor) }}" 
                                    class="text-blue-600 hover:text-blue-800 font-semibold text-sm">
                                    View
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $donors->links() }}
        </div>
    @else
        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-8 text-center">
            <p class="text-lg text-gray-700">No donors found</p>
        </div>
    @endif
</div>
@endsection
