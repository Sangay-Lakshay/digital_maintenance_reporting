@extends('layouts.app')

@section('content')
    <div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="flex items-center mb-6">
            <a href="{{ route('units.index') }}" class="text-blue-600 hover:text-blue-800 mr-4">
                <i class="fas fa-arrow-left"></i>
            </a>
            <div>
                <h1 class="text-3xl font-bold text-gray-800">Add New Unit</h1>
                <p class="text-gray-600 mt-2">Create a new unit within a property</p>
            </div>
        </div>

        <!-- Form -->
        <div class="bg-white rounded-lg shadow p-6">
            <form action="{{ route('units.store') }}" method="POST">
                @csrf
                
                <div class="space-y-6">
                    <!-- Property Selection -->
                    <div>
                        <label for="property_id" class="block text-sm font-medium text-gray-700">Property *</label>
                        <select name="property_id" id="property_id" required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            <option value="">Select a Property</option>
                            @foreach($properties as $property)
                                <option value="{{ $property->id }}" {{ old('property_id') == $property->id ? 'selected' : '' }}>
                                    {{ $property->name }} - {{ $property->address }}
                                </option>
                            @endforeach
                        </select>
                        @error('property_id')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                        <p class="text-gray-500 text-xs mt-1">Select the property where this unit is located</p>
                    </div>

                    <!-- Unit Code -->
                    <div>
                        <label for="unit_code" class="block text-sm font-medium text-gray-700">Unit Code *</label>
                        <input type="text" name="unit_code" id="unit_code" required value="{{ old('unit_code') }}"
                            placeholder="e.g., A101, Ground-01, Suite-200"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        @error('unit_code')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                        <p class="text-gray-500 text-xs mt-1">Unique identifier for the unit within the property</p>
                    </div>

                    <!-- Level -->
                    <div>
                        <label for="level" class="block text-sm font-medium text-gray-700">Level/Floor *</label>
                        <input type="text" name="level" id="level" required value="{{ old('level') }}"
                            placeholder="e.g., Ground Floor, Level 1, 2nd Floor, Basement"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        @error('level')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                        <p class="text-gray-500 text-xs mt-1">The floor or level where the unit is located</p>
                    </div>
                </div>

                <!-- Buttons -->
                <div class="flex justify-end space-x-4 mt-8 pt-6 border-t border-gray-200">
                    <a href="{{ route('units.index') }}" class="px-6 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50 transition duration-200">
                        Cancel
                    </a>
                    <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition duration-200">
                        <i class="fas fa-save mr-2"></i>Create Unit
                    </button>
                </div>
            </form>
        </div>

        <!-- Tips -->
        <div class="mt-6 bg-yellow-50 border border-yellow-200 rounded-lg p-4">
            <div class="flex items-start">
                <i class="fas fa-lightbulb text-yellow-500 mt-1 mr-3"></i>
                <div>
                    <h4 class="font-semibold text-yellow-800">Unit Creation Tips</h4>
                    <ul class="text-yellow-700 text-sm mt-1 list-disc list-inside space-y-1">
                        <li>Use consistent naming conventions for unit codes</li>
                        <li>Unit codes must be unique within the same property</li>
                        <li>Consider using floor numbers in unit codes for easy identification</li>
                        <li>You can add assets to units after creation</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection