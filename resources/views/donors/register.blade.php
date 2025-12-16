@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8 max-w-2xl">
    <div class="bg-white rounded-lg shadow-lg p-8">
        <h1 class="text-3xl font-bold mb-6 text-gray-800">Register as Blood Donor</h1>

        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                <strong>Please fix the following errors:</strong>
                <ul class="list-disc list-inside mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('donor.store') }}" method="POST" class="space-y-6">
            @csrf

            <!-- Personal Information -->
            <fieldset class="border border-gray-300 rounded p-4">
                <legend class="text-xl font-semibold text-gray-700 px-2">Personal Information</legend>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                    <!-- National ID -->
                    <div>
                        <label for="nid_number" class="block text-sm font-medium text-gray-700 mb-1">
                            National ID Number (NID) <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="nid_number" id="nid_number"
                            value="{{ old('nid_number') }}"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent"
                            required>
                        @error('nid_number')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Age -->
                    <div>
                        <label for="age" class="block text-sm font-medium text-gray-700 mb-1">
                            Age <span class="text-red-500">*</span>
                        </label>
                        <input type="number" name="age" id="age" min="18" max="65"
                            value="{{ old('age') }}"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent"
                            required>
                        <p class="text-xs text-gray-500 mt-1">Must be between 18-65 years</p>
                        @error('age')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Gender -->
                    <div>
                        <label for="gender" class="block text-sm font-medium text-gray-700 mb-1">
                            Gender <span class="text-red-500">*</span>
                        </label>
                        <select name="gender" id="gender"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent"
                            required>
                            <option value="">Select Gender</option>
                            <option value="male" {{ old('gender') === 'male' ? 'selected' : '' }}>Male</option>
                            <option value="female" {{ old('gender') === 'female' ? 'selected' : '' }}>Female</option>
                            <option value="other" {{ old('gender') === 'other' ? 'selected' : '' }}>Other</option>
                        </select>
                        @error('gender')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Weight -->
                    <div>
                        <label for="weight" class="block text-sm font-medium text-gray-700 mb-1">
                            Weight (kg) <span class="text-red-500">*</span>
                        </label>
                        <input type="number" name="weight" id="weight" min="50" step="0.1"
                            value="{{ old('weight') }}"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent"
                            required>
                        <p class="text-xs text-gray-500 mt-1">Minimum 50 kg required</p>
                        @error('weight')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Blood Type -->
                    <div>
                        <label for="blood_type_id" class="block text-sm font-medium text-gray-700 mb-1">
                            Blood Type <span class="text-red-500">*</span>
                        </label>
                        <select name="blood_type_id" id="blood_type_id"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent"
                            required>
                            <option value="">Select Blood Type</option>
                            @foreach ($bloodTypes as $type)
                                <option value="{{ $type->id }}" {{ old('blood_type_id') == $type->id ? 'selected' : '' }}>
                                    {{ $type->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('blood_type_id')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </fieldset>

            <!-- Contact Information -->
            <fieldset class="border border-gray-300 rounded p-4">
                <legend class="text-xl font-semibold text-gray-700 px-2">Contact Information</legend>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                    <!-- Primary Phone -->
                    <div>
                        <label for="phone_primary" class="block text-sm font-medium text-gray-700 mb-1">
                            Primary Phone Number <span class="text-red-500">*</span>
                        </label>
                        <input type="tel" name="phone_primary" id="phone_primary"
                            value="{{ old('phone_primary') }}"
                            placeholder="+880..."
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent"
                            required>
                        @error('phone_primary')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Secondary Phone -->
                    <div>
                        <label for="phone_secondary" class="block text-sm font-medium text-gray-700 mb-1">
                            Secondary Phone Number (Optional)
                        </label>
                        <input type="tel" name="phone_secondary" id="phone_secondary"
                            value="{{ old('phone_secondary') }}"
                            placeholder="+880..."
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent">
                        @error('phone_secondary')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </fieldset>

            <!-- Location Information -->
            <fieldset class="border border-gray-300 rounded p-4">
                <legend class="text-xl font-semibold text-gray-700 px-2">Location Information</legend>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                    <!-- Division -->
                    <div>
                        <label for="division" class="block text-sm font-medium text-gray-700 mb-1">
                            Division <span class="text-red-500">*</span>
                        </label>
                        <select name="division" id="division"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent"
                            required>
                            <option value="">Select Division</option>
                            @foreach ($bangladeshDivisions as $division => $districts)
                                <option value="{{ $division }}" {{ old('division') === $division ? 'selected' : '' }}>
                                    {{ $division }}
                                </option>
                            @endforeach
                        </select>
                        @error('division')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- District -->
                    <div>
                        <label for="district" class="block text-sm font-medium text-gray-700 mb-1">
                            District <span class="text-red-500">*</span>
                        </label>
                        <select name="district" id="district"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent"
                            required>
                            <option value="">First select a division</option>
                        </select>
                        @error('district')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Upazila -->
                    <div>
                        <label for="upazila" class="block text-sm font-medium text-gray-700 mb-1">
                            Upazila <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="upazila" id="upazila"
                            value="{{ old('upazila') }}"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent"
                            required>
                        @error('upazila')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Address -->
                    <div>
                        <label for="address" class="block text-sm font-medium text-gray-700 mb-1">
                            Detailed Address <span class="text-red-500">*</span>
                        </label>
                        <textarea name="address" id="address" rows="2"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent"
                            required>{{ old('address') }}</textarea>
                        @error('address')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Latitude -->
                    <div>
                        <label for="latitude" class="block text-sm font-medium text-gray-700 mb-1">
                            Latitude <span class="text-red-500">*</span>
                        </label>
                        <input type="number" name="latitude" id="latitude" step="0.0001"
                            value="{{ old('latitude') }}"
                            placeholder="23.8103..."
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent"
                            required>
                        <p class="text-xs text-gray-500 mt-1">Use a GPS app or Google Maps to get your location</p>
                        @error('latitude')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Longitude -->
                    <div>
                        <label for="longitude" class="block text-sm font-medium text-gray-700 mb-1">
                            Longitude <span class="text-red-500">*</span>
                        </label>
                        <input type="number" name="longitude" id="longitude" step="0.0001"
                            value="{{ old('longitude') }}"
                            placeholder="90.4260..."
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent"
                            required>
                        <p class="text-xs text-gray-500 mt-1">Use a GPS app or Google Maps to get your location</p>
                        @error('longitude')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </fieldset>

            <!-- Health Information -->
            <fieldset class="border border-gray-300 rounded p-4">
                <legend class="text-xl font-semibold text-gray-700 px-2">Health Information</legend>

                <div class="space-y-4 mt-4">
                    <!-- Medical History -->
                    <div>
                        <label for="medical_history" class="block text-sm font-medium text-gray-700 mb-1">
                            Medical History (Optional)
                        </label>
                        <textarea name="medical_history" id="medical_history" rows="3"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent"
                            placeholder="List any past medical conditions...">{{ old('medical_history') }}</textarea>
                    </div>

                    <!-- Chronic Disease -->
                    <div>
                        <label class="flex items-center space-x-3">
                            <input type="checkbox" name="has_chronic_disease" id="has_chronic_disease"
                                value="1" {{ old('has_chronic_disease') ? 'checked' : '' }}
                                class="w-4 h-4 border-gray-300 rounded focus:ring-red-500">
                            <span class="text-sm font-medium text-gray-700">
                                I have a chronic disease that may affect blood donation
                            </span>
                        </label>
                    </div>

                    <!-- Willing to Donate -->
                    <div>
                        <label class="flex items-center space-x-3">
                            <input type="checkbox" name="willing_to_donate" id="willing_to_donate"
                                value="1" {{ old('willing_to_donate', true) ? 'checked' : '' }}
                                class="w-4 h-4 border-gray-300 rounded focus:ring-red-500">
                            <span class="text-sm font-medium text-gray-700">
                                I am willing to donate blood when needed
                            </span>
                        </label>
                    </div>

                    <!-- Additional Notes -->
                    <div>
                        <label for="additional_notes" class="block text-sm font-medium text-gray-700 mb-1">
                            Additional Notes (Optional)
                        </label>
                        <textarea name="additional_notes" id="additional_notes" rows="3"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent"
                            placeholder="Any other information...">{{ old('additional_notes') }}</textarea>
                    </div>
                </div>
            </fieldset>

            <!-- Submit Button -->
            <div class="flex justify-between items-center pt-6">
                <a href="{{ route('blood.search') }}" class="text-blue-600 hover:text-blue-800 font-medium">
                    ← Back to Search
                </a>
                <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-bold py-3 px-8 rounded-lg transition duration-200">
                    Register as Donor
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    // Update districts based on division selection
    const divisionSelect = document.getElementById('division');
    const districtSelect = document.getElementById('district');
    const bangladeshDivisions = @json($bangladeshDivisions);

    divisionSelect.addEventListener('change', function() {
        const selectedDivision = this.value;
        districtSelect.innerHTML = '<option value="">Select District</option>';

        if (selectedDivision && bangladeshDivisions[selectedDivision]) {
            bangladeshDivisions[selectedDivision].forEach(district => {
                const option = document.createElement('option');
                option.value = district;
                option.textContent = district;
                if ("{{ old('district') }}" === district) {
                    option.selected = true;
                }
                districtSelect.appendChild(option);
            });
        }
    });

    // Trigger change on page load if division is already selected
    if (divisionSelect.value) {
        divisionSelect.dispatchEvent(new Event('change'));
    }
</script>
@endsection
