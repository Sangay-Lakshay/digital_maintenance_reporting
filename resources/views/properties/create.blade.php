@extends('layouts.app')

@section('content')

    <div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="flex items-center mb-6">
            <a href="{{ route('properties.index') }}" class="text-blue-600 hover:text-blue-800 mr-4">
                <i class="fas fa-arrow-left"></i>
            </a>
            <div>
                <h1 class="text-3xl font-bold text-gray-800">Add New Property</h1>
                <p class="text-gray-600 mt-2">Register a new property in the system</p>
            </div>
        </div>

        <!-- Form -->
        <div class="bg-white rounded-lg shadow p-6">
            <form action="{{ route('properties.store') }}" method="POST">
                @csrf
                
                <div class="space-y-6">
                    <!-- Property Name -->
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700">Property Name *</label>
                        <input type="text" name="name" id="name" required value="{{ old('name') }}"
                            placeholder="e.g., Sunshine Apartments, Downtown Plaza"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        @error('name')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                        <p class="text-gray-500 text-xs mt-1">Enter a descriptive name for the property</p>
                    </div>

                    <!-- Address -->
                    <div>
                        <label for="address" class="block text-sm font-medium text-gray-700">Full Address *</label>
                        <textarea name="address" id="address" rows="3" required
                            placeholder="Enter the complete address including street, city, state, and zip code..."
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('address') }}</textarea>
                        @error('address')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                        <p class="text-gray-500 text-xs mt-1">Complete physical address of the property</p>
                    </div>
                </div>

                <!-- Buttons -->
                <div class="flex justify-end space-x-4 mt-8 pt-6 border-t border-gray-200">
                    <a href="{{ route('properties.index') }}" class="px-6 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50 transition duration-200">
                        Cancel
                    </a>
                    <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition duration-200">
                        <i class="fas fa-save mr-2"></i>Create Property
                    </button>
                </div>
            </form>
        </div>

        <!-- Tips -->
        <div class="mt-6 bg-yellow-50 border border-yellow-200 rounded-lg p-4">
            <div class="flex items-start">
                <i class="fas fa-lightbulb text-yellow-500 mt-1 mr-3"></i>
                <div>
                    <h4 class="font-semibold text-yellow-800">Property Creation Tips</h4>
                    <ul class="text-yellow-700 text-sm mt-1 list-disc list-inside space-y-1">
                        <li>Use clear, recognizable names for properties</li>
                        <li>Include complete address information for better management</li>
                        <li>Consider the property type in the naming convention</li>
                        <li>You can add units and assets after creating the property</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection