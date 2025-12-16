@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-4xl font-bold mb-2 text-gray-800">Admin Dashboard</h1>
    <p class="text-gray-600 mb-8">Manage donors, track donations, and monitor blood bank activities.</p>

    <!-- Statistics -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow p-6 border-t-4 border-red-500">
            <h3 class="text-gray-600 text-sm font-semibold mb-2">Total Donors</h3>
            <p class="text-4xl font-bold text-red-600">{{ $totalDonors }}</p>
        </div>

        <div class="bg-white rounded-lg shadow p-6 border-t-4 border-green-500">
            <h3 class="text-gray-600 text-sm font-semibold mb-2">Active Donors</h3>
            <p class="text-4xl font-bold text-green-600">{{ $activeDonors }}</p>
        </div>

        <div class="bg-white rounded-lg shadow p-6 border-t-4 border-blue-500">
            <h3 class="text-gray-600 text-sm font-semibold mb-2">Eligible to Donate</h3>
            <p class="text-4xl font-bold text-blue-600">{{ $eligibleDonors }}</p>
        </div>

        <div class="bg-white rounded-lg shadow p-6 border-t-4 border-purple-500">
            <h3 class="text-gray-600 text-sm font-semibold mb-2">Total Donations</h3>
            <p class="text-4xl font-bold text-purple-600">{{ $totalDonations }}</p>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition">
            <h3 class="text-lg font-bold text-gray-800 mb-4">👥 Manage Donors</h3>
            <p class="text-gray-600 mb-4">View, edit, and manage all donor profiles</p>
            <a href="{{ route('admin.donors.index') }}" class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded">
                Go to Donors
            </a>
        </div>

        <div class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition">
            <h3 class="text-lg font-bold text-gray-800 mb-4">🩸 Manage Donations</h3>
            <p class="text-gray-600 mb-4">Track and record blood donations</p>
            <a href="{{ route('admin.donations.index') }}" class="inline-block bg-red-600 hover:bg-red-700 text-white font-semibold py-2 px-4 rounded">
                Go to Donations
            </a>
        </div>

        <div class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition">
            <h3 class="text-lg font-bold text-gray-800 mb-4">📊 View Reports</h3>
            <p class="text-gray-600 mb-4">Analyze blood bank statistics and trends</p>
            <a href="{{ route('admin.reports') }}" class="inline-block bg-purple-600 hover:bg-purple-700 text-white font-semibold py-2 px-4 rounded">
                View Reports
            </a>
        </div>
    </div>

    <!-- Blood Type Distribution -->
    <div class="bg-white rounded-lg shadow p-6 mb-8">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Blood Type Distribution</h2>
        
        @if ($bloodTypeDistribution->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full border-collapse">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="border border-gray-300 px-4 py-2 text-left">Blood Type</th>
                            <th class="border border-gray-300 px-4 py-2 text-right">Total Donors</th>
                            <th class="border border-gray-300 px-4 py-2 text-right">Active</th>
                            <th class="border border-gray-300 px-4 py-2 text-right">Eligible</th>
                            <th class="border border-gray-300 px-4 py-2 text-right">Progress</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($bloodTypeDistribution as $type)
                            <tr class="hover:bg-gray-50">
                                <td class="border border-gray-300 px-4 py-2">
                                    <span class="text-red-600 font-bold text-lg">{{ $type->name }}</span>
                                </td>
                                <td class="border border-gray-300 px-4 py-2 text-right">{{ $type->donors_count }}</td>
                                <td class="border border-gray-300 px-4 py-2 text-right">
                                    {{ $type->donors()->active()->count() }}
                                </td>
                                <td class="border border-gray-300 px-4 py-2 text-right">
                                    {{ $type->donors()->eligibleToDonate()->count() }}
                                </td>
                                <td class="border border-gray-300 px-4 py-2 text-right">
                                    <div class="w-32 h-6 bg-gray-200 rounded overflow-hidden">
                                        <div class="h-full bg-red-500" 
                                            style="width: {{ $type->donors_count > 0 ? ($type->donors()->active()->count() / $type->donors_count * 100) : 0 }}%">
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-gray-600 italic">No blood type data available yet.</p>
        @endif
    </div>
</div>
@endsection
