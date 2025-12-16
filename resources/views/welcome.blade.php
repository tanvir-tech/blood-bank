<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Blood Bank Management System - Bangladesh</title>

        <!-- Tailwind CSS -->
        <script src="https://cdn.tailwindcss.com"></script>
    </head>
    <body class="antialiased bg-gray-50">
        <!-- Navigation -->
        <nav class="bg-white shadow-lg">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center h-16">
                    <div class="flex items-center space-x-2">
                        <div class="text-red-600 text-2xl font-bold">🩸</div>
                        <span class="text-xl font-bold text-gray-900">Blood Bank BD</span>
                    </div>

                    <div class="space-x-4">
                        @auth
                            <a href="{{ route('blood.search') }}" class="bg-red-600 hover:bg-red-700 text-white font-semibold py-2 px-4 rounded-lg transition duration-200">
                                Search Donors
                            </a>
                            <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : (auth()->user()->donor ? route('donor.show', auth()->user()->donor->id) : route('donor.create')) }}" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-lg transition duration-200">
                                Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="text-gray-600 hover:text-gray-900 font-semibold">Login</a>
                            <a href="{{ route('register') }}" class="bg-red-600 hover:bg-red-700 text-white font-semibold py-2 px-4 rounded-lg transition duration-200">Register</a>
                        @endauth
                    </div>
                </div>
            </div>
        </nav>

        <!-- Hero Section -->
        <div class="bg-gradient-to-br from-red-500 via-red-600 to-red-700 text-white py-20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <h1 class="text-5xl font-bold mb-6">Blood Bank Management System</h1>
                <p class="text-xl mb-8 text-red-100">
                    A comprehensive platform to manage blood donors and facilitate life-saving donations across Bangladesh
                </p>
                @if (!auth()->check())
                    <div class="space-x-4">
                        <a href="{{ route('register') }}" class="inline-block bg-white text-red-600 hover:bg-red-50 font-bold py-3 px-8 rounded-lg transition duration-200">
                            Become a Donor
                        </a>
                        <a href="{{ route('login') }}" class="inline-block bg-red-800 hover:bg-red-900 text-white font-bold py-3 px-8 rounded-lg transition duration-200">
                            Find Blood Donors
                        </a>
                    </div>
                @else
                    <a href="{{ route('blood.search') }}" class="inline-block bg-white text-red-600 hover:bg-red-50 font-bold py-3 px-8 rounded-lg transition duration-200">
                        Search Donors Now
                    </a>
                @endif
            </div>
        </div>

        <!-- Stats Section -->
        <div class="bg-white py-16">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                    <div class="text-center">
                        <div class="text-4xl font-bold text-red-600">8</div>
                        <p class="text-gray-600 mt-2">Blood Types</p>
                        <p class="text-gray-500 text-sm">O+, O-, A+, A-, B+, B-, AB+, AB-</p>
                    </div>
                    <div class="text-center">
                        <div class="text-4xl font-bold text-blue-600">8</div>
                        <p class="text-gray-600 mt-2">Divisions Covered</p>
                        <p class="text-gray-500 text-sm">Across Bangladesh</p>
                    </div>
                    <div class="text-center">
                        <div class="text-4xl font-bold text-green-600">120</div>
                        <p class="text-gray-600 mt-2">Days Rule</p>
                        <p class="text-gray-500 text-sm">Donation Eligibility</p>
                    </div>
                    <div class="text-center">
                        <div class="text-4xl font-bold text-purple-600">24/7</div>
                        <p class="text-gray-600 mt-2">Available</p>
                        <p class="text-gray-500 text-sm">Search & Connect</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Features Section -->
        <div class="py-20 bg-gray-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <h2 class="text-4xl font-bold text-center mb-16 text-gray-900">Key Features</h2>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <!-- Feature 1 -->
                    <div class="bg-white rounded-lg shadow-lg p-8 hover:shadow-xl transition">
                        <div class="text-red-600 text-4xl mb-4">👤</div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">Donor Registration</h3>
                        <p class="text-gray-600">
                            Complete donor profiles with health information, location details, and blood type tracking for Bangladesh citizens.
                        </p>
                    </div>

                    <!-- Feature 2 -->
                    <div class="bg-white rounded-lg shadow-lg p-8 hover:shadow-xl transition">
                        <div class="text-green-600 text-4xl mb-4">📍</div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">Distance-Based Search</h3>
                        <p class="text-gray-600">
                            Find blood donors near you using GPS coordinates. Results automatically sorted by proximity for quick assistance.
                        </p>
                    </div>

                    <!-- Feature 3 -->
                    <div class="bg-white rounded-lg shadow-lg p-8 hover:shadow-xl transition">
                        <div class="text-blue-600 text-4xl mb-4">🔒</div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">Privacy Controls</h3>
                        <p class="text-gray-600">
                            Active/Inactive status modes give donors full control over their contact visibility and who can reach them.
                        </p>
                    </div>

                    <!-- Feature 4 -->
                    <div class="bg-white rounded-lg shadow-lg p-8 hover:shadow-xl transition">
                        <div class="text-purple-600 text-4xl mb-4">⏰</div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">120-Day Rule</h3>
                        <p class="text-gray-600">
                            Automatic eligibility checking ensures safe donation practices. System tracks last donation and next eligible date.
                        </p>
                    </div>

                    <!-- Feature 5 -->
                    <div class="bg-white rounded-lg shadow-lg p-8 hover:shadow-xl transition">
                        <div class="text-yellow-600 text-4xl mb-4">📊</div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">Admin Dashboard</h3>
                        <p class="text-gray-600">
                            Comprehensive management tools for admins to manage donors, track donations, and view detailed reports and statistics.
                        </p>
                    </div>

                    <!-- Feature 6 -->
                    <div class="bg-white rounded-lg shadow-lg p-8 hover:shadow-xl transition">
                        <div class="text-indigo-600 text-4xl mb-4">🩸</div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">Donation Tracking</h3>
                        <p class="text-gray-600">
                            Keep complete donation history with dates, units collected, and locations. Monitor your contribution to society.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bangladesh Coverage -->
        <div class="bg-white py-20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <h2 class="text-4xl font-bold text-center mb-16 text-gray-900">Coverage Across Bangladesh</h2>

                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    @php
                        $divisions = [
                            'Dhaka', 'Chittagong', 'Khulna', 'Rajshahi',
                            'Rangpur', 'Mymensingh', 'Barishal', 'Sylhet'
                        ];
                    @endphp

                    @foreach ($divisions as $division)
                        <div class="bg-gradient-to-br from-red-50 to-red-100 rounded-lg p-6 border-2 border-red-200 text-center hover:shadow-lg transition">
                            <p class="text-lg font-bold text-red-700">{{ $division }}</p>
                            <p class="text-sm text-gray-600 mt-2">Division</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- How It Works -->
        <div class="bg-gray-50 py-20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <h2 class="text-4xl font-bold text-center mb-16 text-gray-900">How It Works</h2>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <!-- Step 1 -->
                    <div class="text-center">
                        <div class="bg-red-600 text-white rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-6 text-2xl font-bold">1</div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">Register</h3>
                        <p class="text-gray-600">
                            Create a donor profile with your blood type, health information, and location details.
                        </p>
                    </div>

                    <!-- Step 2 -->
                    <div class="text-center">
                        <div class="bg-red-600 text-white rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-6 text-2xl font-bold">2</div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">Set Your Status</h3>
                        <p class="text-gray-600">
                            Choose Active (visible) or Inactive (private) mode to control who can see your contact information.
                        </p>
                    </div>

                    <!-- Step 3 -->
                    <div class="text-center">
                        <div class="bg-red-600 text-white rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-6 text-2xl font-bold">3</div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">Get Connected</h3>
                        <p class="text-gray-600">
                            Be found by people searching for your blood type in your area and save lives together.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Blood Types Info -->
        <div class="bg-white py-20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <h2 class="text-4xl font-bold text-center mb-16 text-gray-900">Blood Type Information</h2>

                <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                    @php
                        $bloodTypes = [
                            ['name' => 'O+', 'desc' => 'Universal Donor'],
                            ['name' => 'O-', 'desc' => 'Emergency Donor'],
                            ['name' => 'A+', 'desc' => 'Common Type'],
                            ['name' => 'A-', 'desc' => 'Rare Type'],
                            ['name' => 'B+', 'desc' => 'Common Type'],
                            ['name' => 'B-', 'desc' => 'Rare Type'],
                            ['name' => 'AB+', 'desc' => 'Universal Recipient'],
                            ['name' => 'AB-', 'desc' => 'Rare Recipient'],
                        ];
                    @endphp

                    @foreach ($bloodTypes as $type)
                        <div class="bg-gradient-to-br from-red-50 to-pink-50 rounded-lg p-6 border-2 border-red-200 text-center">
                            <p class="text-4xl font-bold text-red-600 mb-2">{{ $type['name'] }}</p>
                            <p class="text-gray-600 font-semibold">{{ $type['desc'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- CTA Section -->
        <div class="bg-gradient-to-r from-red-600 to-red-700 text-white py-20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <h2 class="text-4xl font-bold mb-6">Ready to Save Lives?</h2>
                <p class="text-xl mb-8 text-red-100">
                    Join our blood bank network today and become a lifesaver in your community.
                </p>
                @if (!auth()->check())
                    <div class="space-x-4">
                        <a href="{{ route('register') }}" class="inline-block bg-white text-red-600 hover:bg-red-50 font-bold py-3 px-8 rounded-lg transition duration-200">
                            Sign Up Now
                        </a>
                        <a href="{{ route('login') }}" class="inline-block bg-red-800 hover:bg-red-900 text-white font-bold py-3 px-8 rounded-lg transition duration-200">
                            Already Have Account?
                        </a>
                    </div>
                @else
                    <a href="{{ route('blood.search') }}" class="inline-block bg-white text-red-600 hover:bg-red-50 font-bold py-3 px-8 rounded-lg transition duration-200">
                        Find Donors Now
                    </a>
                @endif
            </div>
        </div>

        <!-- Footer -->
        <footer class="bg-gray-900 text-gray-300 py-12">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-8">
                    <div>
                        <h3 class="text-white font-bold mb-4">About Us</h3>
                        <p class="text-sm">
                            A comprehensive blood bank management system designed for Bangladesh citizens to connect donors and recipients seamlessly.
                        </p>
                    </div>

                    <div>
                        <h3 class="text-white font-bold mb-4">Quick Links</h3>
                        <ul class="space-y-2 text-sm">
                            <li><a href="{{ route('blood.search') }}" class="hover:text-white transition">Search Donors</a></li>
                            <li><a href="{{ route('register') }}" class="hover:text-white transition">Become Donor</a></li>
                            <li><a href="{{ route('login') }}" class="hover:text-white transition">Login</a></li>
                        </ul>
                    </div>

                    <div>
                        <h3 class="text-white font-bold mb-4">Important Info</h3>
                        <ul class="space-y-2 text-sm">
                            <li>📍 Coverage: All Bangladesh Divisions</li>
                            <li>🩸 Blood Types: All 8 Types Supported</li>
                            <li>⏰ Donation Rule: 120 Days</li>
                        </ul>
                    </div>
                </div>

                <div class="border-t border-gray-700 pt-8 text-center text-sm">
                    <p>&copy; 2025 Blood Bank Management System Bangladesh. All rights reserved.</p>
                    <p class="mt-2">Dedicated to saving lives through blood donation.</p>
                </div>
            </div>
        </footer>
    </body>
</html>
