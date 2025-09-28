@extends('layouts.app')

@section('content')
    <div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="flex items-center mb-6">
            <a href="{{ route('roles.index') }}" class="text-blue-600 hover:text-blue-800 mr-4">
                <i class="fas fa-arrow-left"></i>
            </a>
            <div>
                <h1 class="text-3xl font-bold text-gray-800">Edit Role</h1>
                <p class="text-gray-600 mt-2">Update role information</p>
            </div>
        </div>

        <!-- Form -->
        <div class="bg-white rounded-lg shadow p-6">
            <form action="{{ route('roles.update', $role->id) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="space-y-6">
                    <!-- Name -->
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700">Role Name *</label>
                        <input type="text" name="name" id="name" required value="{{ old('name', $role->name) }}"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        @error('name')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Description -->
                    <div>
                        <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
                        <textarea name="description" id="description" rows="4"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('description', $role->description) }}</textarea>
                        @error('description')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Buttons -->
                <div class="flex justify-end space-x-4 mt-8 pt-6 border-t border-gray-200">
                    <a href="{{ route('roles.index') }}" class="px-6 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50 transition duration-200">
                        Cancel
                    </a>
                    <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition duration-200">
                        <i class="fas fa-save mr-2"></i>Update Role
                    </button>
                </div>
            </form>
        </div>

        <!-- Warning for Protected Roles -->
        @if(in_array($role->name, ['Admin', 'Tenant', 'Property Manager', 'Maintenance Technician']))
            <div class="mt-6 bg-orange-50 border border-orange-200 rounded-lg p-4">
                <div class="flex items-start">
                    <i class="fas fa-shield-alt text-orange-500 mt-1 mr-3"></i>
                    <div>
                        <h4 class="font-semibold text-orange-800">Protected Role</h4>
                        <p class="text-orange-700 text-sm mt-1">
                            This is a protected system role. It cannot be deleted as it's essential for system functionality.
                            You can still update the name and description, but be cautious as changes might affect system behavior.
                        </p>
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection