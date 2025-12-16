@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <h1 class="text-4xl font-bold mb-2 text-gray-800">Find Blood Donors</h1>
        <p class="text-gray-600 mb-8">Search for available blood donors in your area by blood type and distance.</p>

        <div class="bg-white rounded-lg shadow-lg p-8">
            <form action="{{ route('blood.results') }}" method="GET" class="space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Blood Type -->
                    <div>
                        <label for="blood_type_id" class="block text-sm font-medium text-gray-700 mb-2">
                            Blood Type <span class="text-red-500">*</span>
                        </label>
                        <select name="blood_type_id" id="blood_type_id"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent"
                            required>
                            <option value="">Select Blood Type</option>
                            @foreach ($bloodTypes as $type)
                                <option value="{{ $type->id }}" {{ request('blood_type_id') == $type->id ? 'selected' : '' }}>
                                    {{ $type->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Radius -->
                    <div>
                        <label for="radius" class="block text-sm font-medium text-gray-700 mb-2">
                            Search Radius (km)
                        </label>
                        <input type="number" name="radius" id="radius" min="1" max="500" value="{{ request('radius', 50) }}"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent">
                    </div>

                    <!-- Division -->
                    <div>
                        <label for="division" class="block text-sm font-medium text-gray-700 mb-2">
                            Division (Optional)
                        </label>
                        <select name="division" id="division"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent">
                            <option value="">All Divisions</option>
                            @foreach ($divisions as $div)
                                <option value="{{ $div }}" {{ request('division') === $div ? 'selected' : '' }}>
                                    {{ $div }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Status Filter -->
                    <div>
                        <label for="status_filter" class="block text-sm font-medium text-gray-700 mb-2">
                            Donor Status
                        </label>
                        <select name="status_filter" id="status_filter"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent">
                            <option value="active" {{ request('status_filter', 'active') === 'active' ? 'selected' : '' }}>
                                Active Only
                            </option>
                            <option value="all" {{ request('status_filter') === 'all' ? 'selected' : '' }}>
                                All Donors
                            </option>
                        </select>
                    </div>
                </div>

                <!-- Location Input -->
                <fieldset class="border border-gray-300 rounded p-4">
                    <legend class="text-lg font-semibold text-gray-700 px-2">Your Location</legend>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                        <div>
                            <label for="latitude" class="block text-sm font-medium text-gray-700 mb-1">
                                Latitude <span class="text-red-500">*</span>
                            </label>
                            <input type="number" name="latitude" id="latitude" step="0.0001"
                                value="{{ request('latitude') }}"
                                placeholder="23.8103"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent"
                                required>
                            <p class="text-xs text-gray-500 mt-1">Your current latitude</p>
                        </div>

                        <div>
                            <label for="longitude" class="block text-sm font-medium text-gray-700 mb-1">
                                Longitude <span class="text-red-500">*</span>
                            </label>
                            <input type="number" name="longitude" id="longitude" step="0.0001"
                                value="{{ request('longitude') }}"
                                placeholder="90.4260"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent"
                                required>
                            <p class="text-xs text-gray-500 mt-1">Your current longitude</p>
                        </div>

                        <div class="md:col-span-2">
                            <button type="button" id="getCurrentLocation" 
                                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-lg transition duration-200">
                                📍 Get My Current Location
                            </button>
                            <p class="text-xs text-gray-500 mt-2">Click to use your device's GPS to find your location automatically</p>
                        </div>
                    </div>
                </fieldset>

                <!-- Submit Button -->
                <div class="flex gap-4 justify-center">
                    <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-bold py-3 px-8 rounded-lg transition duration-200">
                        Search Donors
                    </button>
                    <a href="{{ route('donor.create') }}" class="bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-8 rounded-lg transition duration-200">
                        Become a Donor
                    </a>
                </div>
            </form>
        </div>

        <!-- Information Section -->
        <div class="mt-12 grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-6">
                <h3 class="text-xl font-bold text-blue-800 mb-2">🩸 Active Mode</h3>
                <p class="text-gray-700">Donors in active mode share their phone number publicly. Their number is visible to all searchers.</p>
            </div>

            <div class="bg-purple-50 border border-purple-200 rounded-lg p-6">
                <h3 class="text-xl font-bold text-purple-800 mb-2">🔒 Inactive Mode</h3>
                <p class="text-gray-700">Donors in inactive mode keep their number private. Only admins can see contact information.</p>
            </div>

            <div class="bg-green-50 border border-green-200 rounded-lg p-6">
                <h3 class="text-xl font-bold text-green-800 mb-2">📍 Distance Sorting</h3>
                <p class="text-gray-700">Results are automatically sorted by distance - nearest donors appear first for quick assistance.</p>
            </div>
        </div>

        <!-- 120-Day Rule Info -->
        <div class="mt-8 bg-yellow-50 border border-yellow-200 rounded-lg p-6">
            <h3 class="text-lg font-bold text-yellow-800 mb-2">⏰ 120-Day Donation Rule</h3>
            <p class="text-gray-700">
                Donors can donate blood once every 120 days. The system automatically tracks donation history and shows eligibility status. 
                Only eligible donors appear in search results to ensure safe blood collection practices.
            </p>
        </div>
    </div>
</div>

<script>
    document.getElementById('getCurrentLocation').addEventListener('click', function(e) {
        e.preventDefault();

        if ('geolocation' in navigator) {
            this.disabled = true;
            this.textContent = '📍 Getting location...';

            navigator.geolocation.getCurrentPosition(
                function(position) {
                    document.getElementById('latitude').value = position.coords.latitude.toFixed(4);
                    document.getElementById('longitude').value = position.coords.longitude.toFixed(4);
                    document.getElementById('getCurrentLocation').disabled = false;
                    document.getElementById('getCurrentLocation').textContent = '📍 Get My Current Location';
                    alert('Location obtained successfully!');
                },
                function(error) {
                    alert('Error getting location: ' + error.message);
                    document.getElementById('getCurrentLocation').disabled = false;
                    document.getElementById('getCurrentLocation').textContent = '📍 Get My Current Location';
                }
            );
        } else {
            alert('Geolocation is not supported by your browser');
        }
    });
</script>
@endsection
