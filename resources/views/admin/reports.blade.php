@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-4xl font-bold text-gray-800">Blood Bank Reports</h1>
        <a href="{{ route('admin.dashboard') }}" class="text-blue-600 hover:text-blue-800 font-medium">
            ← Back to Dashboard
        </a>
    </div>

    <!-- Blood Type Statistics -->
    <div class="bg-white rounded-lg shadow p-6 mb-8">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Blood Type Statistics</h2>

        @if ($bloodTypeStats->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full border-collapse">
                    <thead class="bg-red-100">
                        <tr>
                            <th class="border border-gray-300 px-4 py-2 text-left font-bold">Blood Type</th>
                            <th class="border border-gray-300 px-4 py-2 text-right font-bold">Total Donors</th>
                            <th class="border border-gray-300 px-4 py-2 text-right font-bold">Active Donors</th>
                            <th class="border border-gray-300 px-4 py-2 text-right font-bold">Eligible Donors</th>
                            <th class="border border-gray-300 px-4 py-2 text-right font-bold">Total Donations</th>
                            <th class="border border-gray-300 px-4 py-2 text-right font-bold">Donation Rate</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $totalAllDonors = $bloodTypeStats->sum('total_donors');
                            $totalAllDonations = $bloodTypeStats->sum('donations_count');
                        @endphp
                        @foreach ($bloodTypeStats as $stat)
                            @php
                                $donationRate = $stat['total_donors'] > 0 
                                    ? round(($stat['donations_count'] / $stat['total_donors']) * 100, 1)
                                    : 0;
                            @endphp
                            <tr class="hover:bg-red-50">
                                <td class="border border-gray-300 px-4 py-2 font-bold text-red-600 text-lg">
                                    {{ $stat['blood_type'] }}
                                </td>
                                <td class="border border-gray-300 px-4 py-2 text-right">
                                    <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full font-semibold">
                                        {{ $stat['total_donors'] }}
                                    </span>
                                </td>
                                <td class="border border-gray-300 px-4 py-2 text-right">
                                    <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full font-semibold">
                                        {{ $stat['active_donors'] }}
                                    </span>
                                </td>
                                <td class="border border-gray-300 px-4 py-2 text-right">
                                    <span class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full font-semibold">
                                        {{ $stat['eligible_donors'] }}
                                    </span>
                                </td>
                                <td class="border border-gray-300 px-4 py-2 text-right">
                                    <span class="bg-purple-100 text-purple-800 px-3 py-1 rounded-full font-semibold">
                                        {{ $stat['donations_count'] }}
                                    </span>
                                </td>
                                <td class="border border-gray-300 px-4 py-2 text-right">
                                    <span class="font-bold">{{ $donationRate }}%</span>
                                    <div class="w-32 h-4 bg-gray-200 rounded mt-1 overflow-hidden inline-block">
                                        <div class="h-full bg-red-500" style="width: {{ $donationRate }}%"></div>
                                    </div>
                                </td>
                            </tr>
                        @endforeach

                        <!-- Total Row -->
                        <tr class="bg-red-200 font-bold">
                            <td class="border border-gray-300 px-4 py-2">TOTAL</td>
                            <td class="border border-gray-300 px-4 py-2 text-right">{{ $totalAllDonors }}</td>
                            <td class="border border-gray-300 px-4 py-2 text-right">
                                {{ $bloodTypeStats->sum('active_donors') }}
                            </td>
                            <td class="border border-gray-300 px-4 py-2 text-right">
                                {{ $bloodTypeStats->sum('eligible_donors') }}
                            </td>
                            <td class="border border-gray-300 px-4 py-2 text-right">{{ $totalAllDonations }}</td>
                            <td class="border border-gray-300 px-4 py-2 text-right">
                                @php
                                    $overallRate = $totalAllDonors > 0 ? round(($totalAllDonations / $totalAllDonors) * 100, 1) : 0;
                                @endphp
                                {{ $overallRate }}%
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <!-- Division Statistics -->
    <div class="bg-white rounded-lg shadow p-6 mb-8">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Division-wise Distribution</h2>

        @if ($divisionStats->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach ($divisionStats as $stat)
                    <div class="border border-gray-300 rounded-lg p-4">
                        <h3 class="text-lg font-bold text-gray-800 mb-4">{{ $stat->division }}</h3>
                        <dl class="space-y-3">
                            <div class="flex justify-between">
                                <dt class="text-gray-600">Total Donors:</dt>
                                <dd class="font-bold text-gray-800">{{ $stat->total }}</dd>
                            </div>
                            <div class="flex justify-between">
                                <dt class="text-gray-600">Active:</dt>
                                <dd class="font-bold text-green-600">{{ $stat->active }}</dd>
                            </div>
                            <div class="flex justify-between">
                                <dt class="text-gray-600">Eligible:</dt>
                                <dd class="font-bold text-blue-600">{{ $stat->eligible }}</dd>
                            </div>
                            <div class="mt-4 p-2 bg-blue-50 rounded">
                                <p class="text-xs text-gray-600 mb-1">Active Rate</p>
                                <div class="w-full h-4 bg-gray-200 rounded overflow-hidden">
                                    @php
                                        $activeRate = $stat->total > 0 ? ($stat->active / $stat->total * 100) : 0;
                                    @endphp
                                    <div class="h-full bg-green-500" style="width: {{ $activeRate }}%"></div>
                                </div>
                                <p class="text-xs text-gray-600 mt-1 text-right">{{ round($activeRate, 1) }}%</p>
                            </div>
                        </dl>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-gray-600 italic">No data available for divisions</p>
        @endif
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-gradient-to-br from-red-400 to-red-600 rounded-lg shadow p-6 text-white">
            <h3 class="text-lg font-semibold mb-2">Total Donors</h3>
            <p class="text-4xl font-bold">{{ $bloodTypeStats->sum('total_donors') }}</p>
            <p class="text-red-100 text-sm mt-2">Registered blood donors</p>
        </div>

        <div class="bg-gradient-to-br from-green-400 to-green-600 rounded-lg shadow p-6 text-white">
            <h3 class="text-lg font-semibold mb-2">Active Donors</h3>
            <p class="text-4xl font-bold">{{ $bloodTypeStats->sum('active_donors') }}</p>
            <p class="text-green-100 text-sm mt-2">Available for contact</p>
        </div>

        <div class="bg-gradient-to-br from-purple-400 to-purple-600 rounded-lg shadow p-6 text-white">
            <h3 class="text-lg font-semibold mb-2">Total Donations</h3>
            <p class="text-4xl font-bold">{{ $bloodTypeStats->sum('donations_count') }}</p>
            <p class="text-purple-100 text-sm mt-2">Completed donations</p>
        </div>
    </div>
</div>
@endsection
