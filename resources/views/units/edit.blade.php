@extends('layouts.app')

@section('content')

    <div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="flex items-center mb-6">
            <a href="{{ route('units.index') }}" class="text-blue-600 hover:text-blue-800 mr-4">
                <i class="fas fa-arrow-left"></i>
            </a>
            <div>
                <h1 class="text-3xl font-bold text-gray-800">Edit Unit</h1>
                <p class="text-gray-600 mt-2">Update unit information</p>
            </div>
        </div>

        <!-- Form -->
        <div class="bg-white rounded-lg shadow p-6">
            <form action="{{ route('units.update', $unit->id) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="space-y-6">
                    <!-- Property Selection -->
                    <div>
                        <label for="property_id" class="block text-sm font-medium text-gray-700">Property *</label>
                        <select name="property_id" id="property_id" required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            <option value="">Select a Property</option>
                            @foreach($properties as $property)
                                <option value="{{ $property->id }}" {{ (old('property_id', $unit->property_id) == $property->id) ? 'selected' : '' }}>
                                    {{ $property->name }} - {{ $property->address }}
                                </option>
                            @endforeach
                        </select>
                        @error('property_id')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Unit Code -->
                    <div>
                        <label for="unit_code" class="block text-sm font-medium text-gray-700">Unit Code *</label>
                        <input type="text" name="unit_code" id="unit_code" required value="{{ old('unit_code', $unit->unit_code) }}"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        @error('unit_code')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Level -->
                    <div>
                        <label for="level" class="block text-sm font-medium text-gray-700">Level/Floor *</label>
                        <input type="text" name="level" id="level" required value="{{ old('level', $unit->level) }}"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        @error('level')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Unit Statistics -->
                    <div class="bg-gray-50 rounded-lg p-4">
                        <h4 class="font-medium text-gray-700 mb-3">Unit Statistics</h4>
                        <div class="grid grid-cols-2 gap-4 text-center">
                            <div class="bg-white rounded p-3 shadow-sm">
                                <div class="text-lg font-bold text-green-600">{{ $unit->assets_count }}</div>
                                <div class="text-xs text-gray-500">Assets</div>
                            </div>
                            <div class="bg-white rounded p-3 shadow-sm">
                                <div class="text-lg font-bold text-orange-600">{{ $unit->maintenance_requests_count }}</div>
                                <div class="text-xs text-gray-500">Maintenance Requests</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Buttons -->
                <div class="flex justify-end space-x-4 mt-8 pt-6 border-t border-gray-200">
                    <a href="{{ route('units.index') }}" class="px-6 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50 transition duration-200">
                        Cancel
                    </a>
                    <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition duration-200">
                        <i class="fas fa-save mr-2"></i>Update Unit
                    </button>
                </div>
            </form>
        </div>

        <!-- Delete Warning -->
        @if($unit->assets_count > 0 || $unit->maintenance_requests_count > 0)
            <div class="mt-6 bg-orange-50 border border-orange-200 rounded-lg p-4">
                <div class="flex items-start">
                    <i class="fas fa-exclamation-triangle text-orange-500 mt-1 mr-3"></i>
                    <div>
                        <h4 class="font-semibold text-orange-800">Unit Has Associated Data</h4>
                        <p class="text-orange-700 text-sm mt-1">
                            This unit cannot be deleted because it has 
                            @if($unit->assets_count > 0) {{ $unit->assets_count }} asset(s), @endif
                            @if($unit->maintenance_requests_count > 0) {{ $unit->maintenance_requests_count }} maintenance request(s) @endif
                            associated with it. You must remove all associated data before deleting this unit.
                        </p>
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection