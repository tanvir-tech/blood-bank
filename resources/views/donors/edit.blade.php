@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8 max-w-2xl">
    <div class="bg-white rounded-lg shadow-lg p-8">
        <h1 class="text-3xl font-bold mb-6 text-gray-800">Edit Donor Profile</h1>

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

        <form action="{{ route('donor.update', $donor) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Status -->
            <fieldset class="border border-gray-300 rounded p-4">
                <legend class="text-xl font-semibold text-gray-700 px-2">Donor Status</legend>

                <div class="mt-4">
                    <label for="status" class="block text-sm font-medium text-gray-700 mb-2">
                        Status <span class="text-red-500">*</span>
                    </label>
                    <select name="status" id="status"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent"
                        required>
                        <option value="active" {{ $donor->status === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ $donor->status === 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                    <p class="text-xs text-gray-500 mt-2">
                        <strong>Active:</strong> Your phone number is visible to searchers<br>
                        <strong>Inactive:</strong> Only admins can see your phone number
                    </p>
                </div>
            </fieldset>

            <!-- Blood Type -->
            <div>
                <label for="blood_type_id" class="block text-sm font-medium text-gray-700 mb-1">
                    Blood Type <span class="text-red-500">*</span>
                </label>
                <select name="blood_type_id" id="blood_type_id"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent"
                    required>
                    @foreach ($bloodTypes as $type)
                        <option value="{{ $type->id }}" {{ $donor->blood_type_id == $type->id ? 'selected' : '' }}>
                            {{ $type->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Contact Information -->
            <fieldset class="border border-gray-300 rounded p-4">
                <legend class="text-xl font-semibold text-gray-700 px-2">Contact Information</legend>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                    <div>
                        <label for="phone_primary" class="block text-sm font-medium text-gray-700 mb-1">
                            Primary Phone <span class="text-red-500">*</span>
                        </label>
                        <input type="tel" name="phone_primary" id="phone_primary"
                            value="{{ $donor->phone_primary }}"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent"
                            required>
                    </div>

                    <div>
                        <label for="phone_secondary" class="block text-sm font-medium text-gray-700 mb-1">
                            Secondary Phone (Optional)
                        </label>
                        <input type="tel" name="phone_secondary" id="phone_secondary"
                            value="{{ $donor->phone_secondary }}"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent">
                    </div>
                </div>
            </fieldset>

            <!-- Location Information -->
            <fieldset class="border border-gray-300 rounded p-4">
                <legend class="text-xl font-semibold text-gray-700 px-2">Location Information</legend>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                    <div>
                        <label for="division" class="block text-sm font-medium text-gray-700 mb-1">
                            Division <span class="text-red-500">*</span>
                        </label>
                        <select name="division" id="division"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent"
                            required>
                            @foreach ($bangladeshDivisions as $division => $districts)
                                <option value="{{ $division }}" {{ $donor->division === $division ? 'selected' : '' }}>
                                    {{ $division }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="district" class="block text-sm font-medium text-gray-700 mb-1">
                            District <span class="text-red-500">*</span>
                        </label>
                        <select name="district" id="district"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent"
                            required>
                            <option value="{{ $donor->district }}" selected>{{ $donor->district }}</option>
                        </select>
                    </div>

                    <div>
                        <label for="upazila" class="block text-sm font-medium text-gray-700 mb-1">
                            Upazila <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="upazila" id="upazila"
                            value="{{ $donor->upazila }}"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent"
                            required>
                    </div>

                    <div class="md:col-span-2">
                        <label for="address" class="block text-sm font-medium text-gray-700 mb-1">
                            Detailed Address <span class="text-red-500">*</span>
                        </label>
                        <textarea name="address" id="address" rows="2"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent"
                            required>{{ $donor->address }}</textarea>
                    </div>

                    <div>
                        <label for="latitude" class="block text-sm font-medium text-gray-700 mb-1">
                            Latitude <span class="text-red-500">*</span>
                        </label>
                        <input type="number" name="latitude" id="latitude" step="0.0001"
                            value="{{ $donor->latitude }}"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent"
                            required>
                    </div>

                    <div>
                        <label for="longitude" class="block text-sm font-medium text-gray-700 mb-1">
                            Longitude <span class="text-red-500">*</span>
                        </label>
                        <input type="number" name="longitude" id="longitude" step="0.0001"
                            value="{{ $donor->longitude }}"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent"
                            required>
                    </div>
                </div>
            </fieldset>

            <!-- Health Information -->
            <fieldset class="border border-gray-300 rounded p-4">
                <legend class="text-xl font-semibold text-gray-700 px-2">Personal & Health Information</legend>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                    <div>
                        <label for="age" class="block text-sm font-medium text-gray-700 mb-1">
                            Age <span class="text-red-500">*</span>
                        </label>
                        <input type="number" name="age" id="age" min="18" max="65"
                            value="{{ $donor->age }}"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent"
                            required>
                    </div>

                    <div>
                        <label for="weight" class="block text-sm font-medium text-gray-700 mb-1">
                            Weight (kg) <span class="text-red-500">*</span>
                        </label>
                        <input type="number" name="weight" id="weight" min="50" step="0.1"
                            value="{{ $donor->weight }}"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent"
                            required>
                    </div>

                    <div class="md:col-span-2">
                        <label for="medical_history" class="block text-sm font-medium text-gray-700 mb-1">
                            Medical History (Optional)
                        </label>
                        <textarea name="medical_history" id="medical_history" rows="3"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent">{{ $donor->medical_history }}</textarea>
                    </div>

                    <div>
                        <label class="flex items-center space-x-3">
                            <input type="checkbox" name="has_chronic_disease" id="has_chronic_disease"
                                value="1" {{ $donor->has_chronic_disease ? 'checked' : '' }}
                                class="w-4 h-4 border-gray-300 rounded focus:ring-red-500">
                            <span class="text-sm font-medium text-gray-700">
                                I have a chronic disease
                            </span>
                        </label>
                    </div>

                    <div>
                        <label class="flex items-center space-x-3">
                            <input type="checkbox" name="willing_to_donate" id="willing_to_donate"
                                value="1" {{ $donor->willing_to_donate ? 'checked' : '' }}
                                class="w-4 h-4 border-gray-300 rounded focus:ring-red-500">
                            <span class="text-sm font-medium text-gray-700">
                                Willing to donate blood
                            </span>
                        </label>
                    </div>
                </div>
            </fieldset>

            <!-- Submit Buttons -->
            <div class="flex justify-between items-center pt-6">
                <a href="{{ route('donor.show', $donor) }}" class="text-blue-600 hover:text-blue-800 font-medium">
                    ← Cancel
                </a>
                <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-bold py-3 px-8 rounded-lg transition duration-200">
                    Update Profile
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    const divisionSelect = document.getElementById('division');
    const districtSelect = document.getElementById('district');
    const bangladeshDivisions = @json($bangladeshDivisions);
    const currentDistrict = "{{ $donor->district }}";

    divisionSelect.addEventListener('change', function() {
        const selectedDivision = this.value;
        districtSelect.innerHTML = '';

        if (selectedDivision && bangladeshDivisions[selectedDivision]) {
            bangladeshDivisions[selectedDivision].forEach(district => {
                const option = document.createElement('option');
                option.value = district;
                option.textContent = district;
                if (currentDistrict === district) {
                    option.selected = true;
                }
                districtSelect.appendChild(option);
            });
        }
    });

    if (divisionSelect.value) {
        divisionSelect.dispatchEvent(new Event('change'));
    }
</script>
@endsection
