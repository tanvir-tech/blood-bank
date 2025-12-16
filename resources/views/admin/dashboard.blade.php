@extends('layouts.app')

@section('content')
<div>
    <!-- Header Section - Red Theme -->
    <div class="bg-gradient-to-r from-red-600 via-red-600 to-red-700 text-white py-12 shadow-lg border-b-4 border-red-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-5xl font-black mb-2">🩸 Blood Bank Admin</h1>
                    <p class="text-red-100 text-xl font-semibold">Manage donors, donations & operations</p>
                </div>
                <div class="hidden md:block text-red-50 text-sm">
                    <p class="font-bold text-lg">{{ now()->format('l, M d Y') }}</p>
                    <p class="mt-1">v1.0 - Operational</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <!-- Statistics Cards with White Background -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
            <!-- Total Donors Card -->
            <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-red-600 hover:shadow-lg transition-shadow">
                <div class="flex items-start justify-between mb-4">
                    <div>
                        <p class="text-gray-600 text-sm font-semibold uppercase tracking-wider mb-2">Total Donors</p>
                        <p class="text-4xl font-bold text-gray-900">{{ $totalDonors }}</p>
                    </div>
                    <div class="text-4xl opacity-70">👥</div>
                </div>
                <p class="text-gray-600 text-sm">Registered in system</p>
            </div>

            <!-- Active Donors Card -->
            <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-green-600 hover:shadow-lg transition-shadow">
                <div class="flex items-start justify-between mb-4">
                    <div>
                        <p class="text-gray-600 text-sm font-semibold uppercase tracking-wider mb-2">Active Donors</p>
                        <p class="text-4xl font-bold text-gray-900">{{ $activeDonors }}</p>
                    </div>
                    <div class="text-4xl opacity-70">✅</div>
                </div>
                <p class="text-gray-600 text-sm">Currently visible & active</p>
            </div>

            <!-- Eligible Donors Card -->
            <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-blue-600 hover:shadow-lg transition-shadow">
                <div class="flex items-start justify-between mb-4">
                    <div>
                        <p class="text-gray-600 text-sm font-semibold uppercase tracking-wider mb-2">Eligible Now</p>
                        <p class="text-4xl font-bold text-gray-900">{{ $eligibleDonors }}</p>
                    </div>
                    <div class="text-4xl opacity-70">🩸</div>
                </div>
                <p class="text-gray-600 text-sm">Ready to donate</p>
            </div>

            <!-- Total Donations Card -->
            <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-purple-600 hover:shadow-lg transition-shadow">
                <div class="flex items-start justify-between mb-4">
                    <div>
                        <p class="text-gray-600 text-sm font-semibold uppercase tracking-wider mb-2">Total Donations</p>
                        <p class="text-4xl font-bold text-gray-900">{{ $totalDonations }}</p>
                    </div>
                    <div class="text-4xl opacity-70">📊</div>
                </div>
                <p class="text-gray-600 text-sm">Recorded donations</p>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="mb-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-2">Quick Actions</h2>
            <p class="text-gray-600 text-base mb-8">Manage the blood bank system with ease</p>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Manage Donors -->
                <a href="{{ route('admin.donors.index') }}" class="group">
                    <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition-all h-full border-l-4 border-red-600 hover:border-red-700">
                        <div class="text-5xl mb-4">👥</div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">Manage Donors</h3>
                        <p class="text-gray-600 mb-4 text-sm leading-relaxed">View, edit, and manage all donor profiles efficiently</p>
                        <div class="inline-flex items-center text-red-600 font-semibold text-sm hover:text-red-700">
                            Access Now
                            <svg class="ml-2 w-5 h-5 transform group-hover:translate-x-1 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </div>
                    </div>
                </a>

                <!-- Track Donations -->
                <a href="{{ route('admin.donations.index') }}" class="group">
                    <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition-all h-full border-l-4 border-red-600 hover:border-red-700">
                        <div class="text-5xl mb-4">🩸</div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">Track Donations</h3>
                        <p class="text-gray-600 mb-4 text-sm leading-relaxed">Record and monitor blood donations in real-time</p>
                        <div class="inline-flex items-center text-red-600 font-semibold text-sm hover:text-red-700">
                            Access Now
                            <svg class="ml-2 w-5 h-5 transform group-hover:translate-x-1 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </div>
                    </div>
                </a>

                <!-- View Reports -->
                <a href="{{ route('admin.reports') }}" class="group">
                    <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition-all h-full border-l-4 border-red-600 hover:border-red-700">
                        <div class="text-5xl mb-4">📊</div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">View Reports</h3>
                        <p class="text-gray-600 mb-4 text-sm leading-relaxed">Analyze trends and generate comprehensive reports</p>
                        <div class="inline-flex items-center text-red-600 font-semibold text-sm hover:text-red-700">
                            Access Now
                            <svg class="ml-2 w-5 h-5 transform group-hover:translate-x-1 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </div>
                    </div>
                </a>
            </div>
        </div>

        <!-- Blood Type Distribution -->
        <div class="bg-white rounded-lg shadow-md p-8 mb-12 border-l-4 border-red-600">
            <h2 class="text-3xl font-bold text-gray-900 mb-2">Blood Type Distribution</h2>
            <p class="text-gray-600 text-base mb-8">Overview of all blood types in the system</p>
        
            @if ($bloodTypeDistribution->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach ($bloodTypeDistribution as $type)
                        @php
                            $activeCount = $type->donors()->active()->count();
                            $eligibleCount = $type->donors()->eligibleToDonate()->count();
                            $totalCount = $type->donors_count;
                            $activePercentage = $totalCount > 0 ? ($activeCount / $totalCount * 100) : 0;
                        @endphp
                        <div class="bg-gradient-to-br from-red-600 to-red-800 rounded-xl p-6 text-white hover:shadow-xl transition-all border-t-4 border-red-300 transform hover:scale-105 duration-300">
                            <div class="flex items-center justify-between mb-6">
                                <h3 class="text-5xl font-black drop-shadow-lg">{{ $type->name }}</h3>
                                <div class="text-4xl">🩸</div>
                            </div>
                            
                            <div class="space-y-4">
                                <!-- Total Donors -->
                                <div class="flex justify-between items-center">
                                    <span class="text-red-100 font-bold text-sm uppercase tracking-wide">Total</span>
                                    <span class="text-3xl font-black">{{ $totalCount }}</span>
                                </div>
                                
                                <!-- Active Progress -->
                                <div>
                                    <div class="flex justify-between items-center mb-2">
                                        <span class="text-red-100 font-bold text-sm uppercase tracking-wide">Active</span>
                                        <span class="text-lg font-black text-green-300">{{ $activeCount }}</span>
                                    </div>
                                    <div class="w-full h-3 bg-red-900 rounded-full overflow-hidden">
                                        <div class="h-full bg-gradient-to-r from-green-400 to-green-600 rounded-full transition-all" 
                                            style="width: {{ $activePercentage }}%"></div>
                                    </div>
                                </div>
                                
                                <!-- Eligible Progress -->
                                <div>
                                    <div class="flex justify-between items-center mb-2">
                                        <span class="text-red-100 font-bold text-sm uppercase tracking-wide">Eligible</span>
                                        <span class="text-lg font-black text-purple-300">{{ $eligibleCount }}</span>
                                    </div>
                                    <div class="w-full h-3 bg-red-900 rounded-full overflow-hidden">
                                        <div class="h-full bg-gradient-to-r from-purple-400 to-purple-600 rounded-full transition-all" 
                                            style="width: {{ $totalCount > 0 ? ($eligibleCount / $totalCount * 100) : 0 }}%"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="bg-gray-100 rounded-xl p-12 text-center border-2 border-dashed border-gray-300">
                    <p class="text-gray-700 text-xl font-bold">📊 No blood type data available yet</p>
                    <p class="text-gray-600 mt-2">Register donors to see blood type distributions</p>
                </div>
            @endif
        </div>

        <!-- System Status -->
        <div class="bg-white rounded-lg shadow-md p-8 border-l-4 border-red-600">
            <h2 class="text-3xl font-bold text-gray-900 mb-2">System Status</h2>
            <p class="text-gray-600 text-base mb-8">Real-time monitoring of blood bank operations</p>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="flex items-center space-x-4 p-6 bg-green-50 rounded-lg border-l-4 border-green-600 hover:shadow-md transition-all">
                    <div class="text-4xl">✅</div>
                    <div>
                        <p class="text-gray-600 text-sm font-semibold uppercase tracking-wide">System</p>
                        <p class="text-2xl font-bold text-gray-900">Operational</p>
                    </div>
                </div>
                <div class="flex items-center space-x-4 p-6 bg-blue-50 rounded-lg border-l-4 border-blue-600 hover:shadow-md transition-all">
                    <div class="text-4xl">📊</div>
                    <div>
                        <p class="text-gray-600 text-sm font-semibold uppercase tracking-wide">Database</p>
                        <p class="text-2xl font-bold text-gray-900">Connected</p>
                    </div>
                </div>
                <div class="flex items-center space-x-4 p-6 bg-purple-50 rounded-lg border-l-4 border-purple-600 hover:shadow-md transition-all">
                    <div class="text-4xl">⚡</div>
                    <div>
                        <p class="text-gray-600 text-sm font-semibold uppercase tracking-wide">Performance</p>
                        <p class="text-2xl font-bold text-gray-900">Excellent</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
