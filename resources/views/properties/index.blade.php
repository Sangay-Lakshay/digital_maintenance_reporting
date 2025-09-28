@extends('layouts.app')

@section('content')
    <div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">Property Management</h1>
                <p class="text-gray-600 mt-2">Manage all properties in the system</p>
            </div>
            <a href="{{ route('properties.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition duration-200">
                <i class="fas fa-plus mr-2"></i>Add New Property
            </a>
        </div>

        <!-- Success/Error Messages -->
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                {{ session('error') }}
            </div>
        @endif

        <!-- Properties Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($properties as $property)
                <div class="bg-white rounded-lg shadow border border-gray-200 hover:shadow-md transition duration-200">
                    <div class="p-6">
                        <div class="flex justify-between items-start mb-4">
                            <h3 class="text-xl font-semibold text-gray-800">{{ $property->name }}</h3>
                            <div class="flex space-x-2">
                                <a href="{{ route('properties.edit', $property->id) }}" 
                                   class="text-indigo-600 hover:text-indigo-900">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('properties.destroy', $property->id) }}" method="POST" 
                                      onsubmit="return confirm('Are you sure you want to delete this property?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <p class="text-gray-600 text-sm">
                                <i class="fas fa-map-marker-alt mr-2"></i>
                                {{ $property->address }}
                            </p>
                        </div>

                        <!-- Statistics -->
                        <div class="grid grid-cols-3 gap-4 text-center border-t border-gray-100 pt-4">
                            <div>
                                <div class="text-lg font-bold text-blue-600">{{ $property->units_count }}</div>
                                <div class="text-xs text-gray-500">Units</div>
                            </div>
                            <div>
                                <div class="text-lg font-bold text-green-600">{{ $property->assets_count }}</div>
                                <div class="text-xs text-gray-500">Assets</div>
                            </div>
                            <div>
                                <div class="text-lg font-bold text-orange-600">{{ $property->maintenance_requests_count }}</div>
                                <div class="text-xs text-gray-500">Requests</div>
                            </div>
                        </div>

                        <!-- Created Date -->
                        <div class="mt-4 pt-4 border-t border-gray-100">
                            <span class="text-xs text-gray-500">
                                Created {{ $property->created_at->diffForHumans() }}
                            </span>
                        </div>
                    </div>
                </div>
            @empty
                <div class="md:col-span-2 lg:col-span-3">
                    <div class="bg-white rounded-lg shadow p-8 text-center">
                        <i class="fas fa-building text-4xl text-gray-400 mb-4"></i>
                        <h3 class="text-xl font-semibold text-gray-700 mb-2">No Properties Found</h3>
                        <p class="text-gray-500 mb-4">Get started by adding your first property.</p>
                        <a href="{{ route('properties.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition duration-200">
                            Add New Property
                        </a>
                    </div>
                </div>
            @endforelse
        </div>

        <!-- Additional Info -->
        @if($properties->count() > 0)
            <div class="mt-8 bg-blue-50 border border-blue-200 rounded-lg p-4">
                <div class="flex items-start">
                    <i class="fas fa-info-circle text-blue-500 mt-1 mr-3"></i>
                    <div>
                        <h4 class="font-semibold text-blue-800">About Property Management</h4>
                        <p class="text-blue-700 text-sm mt-1">
                            Properties are the main entities in the system. Each property can have multiple units, assets, and maintenance requests.
                            A property cannot be deleted if it has associated units, assets, or maintenance requests.
                        </p>
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection