@extends('layouts.app')

@section('content')
    <div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="flex items-center mb-6">
            <a href="{{ route('properties.index') }}" class="text-blue-600 hover:text-blue-800 mr-4">
                <i class="fas fa-arrow-left"></i>
            </a>
            <div>
                <h1 class="text-3xl font-bold text-gray-800">Edit Property</h1>
                <p class="text-gray-600 mt-2">Update property information</p>
            </div>
        </div>

        <!-- Form -->
        <div class="bg-white rounded-lg shadow p-6">
            <form action="{{ route('properties.update', $property->id) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="space-y-6">
                    <!-- Property Name -->
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700">Property Name *</label>
                        <input type="text" name="name" id="name" required value="{{ old('name', $property->name) }}"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        @error('name')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Address -->
                    <div>
                        <label for="address" class="block text-sm font-medium text-gray-700">Full Address *</label>
                        <textarea name="address" id="address" rows="3" required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('address', $property->address) }}</textarea>
                        @error('address')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Property Statistics -->
                    <div class="bg-gray-50 rounded-lg p-4">
                        <h4 class="font-medium text-gray-700 mb-3">Property Statistics</h4>
                        <div class="grid grid-cols-3 gap-4 text-center">
                            <div class="bg-white rounded p-3 shadow-sm">
                                <div class="text-lg font-bold text-blue-600">{{ $property->units_count }}</div>
                                <div class="text-xs text-gray-500">Units</div>
                            </div>
                            <div class="bg-white rounded p-3 shadow-sm">
                                <div class="text-lg font-bold text-green-600">{{ $property->assets_count }}</div>
                                <div class="text-xs text-gray-500">Assets</div>
                            </div>
                            <div class="bg-white rounded p-3 shadow-sm">
                                <div class="text-lg font-bold text-orange-600">{{ $property->maintenance_requests_count }}</div>
                                <div class="text-xs text-gray-500">Requests</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Buttons -->
                <div class="flex justify-end space-x-4 mt-8 pt-6 border-t border-gray-200">
                    <a href="{{ route('properties.index') }}" class="px-6 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50 transition duration-200">
                        Cancel
                    </a>
                    <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition duration-200">
                        <i class="fas fa-save mr-2"></i>Update Property
                    </button>
                </div>
            </form>
        </div>

        <!-- Delete Warning -->
        @if($property->units_count > 0 || $property->assets_count > 0 || $property->maintenance_requests_count > 0)
            <div class="mt-6 bg-orange-50 border border-orange-200 rounded-lg p-4">
                <div class="flex items-start">
                    <i class="fas fa-exclamation-triangle text-orange-500 mt-1 mr-3"></i>
                    <div>
                        <h4 class="font-semibold text-orange-800">Property Has Associated Data</h4>
                        <p class="text-orange-700 text-sm mt-1">
                            This property cannot be deleted because it has 
                            @if($property->units_count > 0) {{ $property->units_count }} unit(s), @endif
                            @if($property->assets_count > 0) {{ $property->assets_count }} asset(s), @endif
                            @if($property->maintenance_requests_count > 0) {{ $property->maintenance_requests_count }} maintenance request(s) @endif
                            associated with it. You must remove all associated data before deleting this property.
                        </p>
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection