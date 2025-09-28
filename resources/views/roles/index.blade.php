@extends('layouts.app')

@section('content')
    <div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">Role Management</h1>
                <p class="text-gray-600 mt-2">Manage user roles and permissions</p>
            </div>
            <div class="flex space-x-4">
                <a href="{{ route('roles.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition duration-200">
                    <i class="fas fa-plus mr-2"></i>Add New Role
                </a>
            </div>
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

        <!-- Roles Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($roles as $role)
                <div class="bg-white rounded-lg shadow border border-gray-200 hover:shadow-md transition duration-200">
                    <div class="p-6">
                        <div class="flex justify-between items-start mb-4">
                            <h3 class="text-xl font-semibold text-gray-800">{{ $role->name }}</h3>
                            <span class="bg-blue-100 text-blue-800 text-xs font-medium px-2.5 py-0.5 rounded">
                                {{ $role->users_count }} users
                            </span>
                        </div>
                        
                        <p class="text-gray-600 mb-4">
                            {{ $role->description ?? 'No description provided.' }}
                        </p>

                        <div class="flex justify-between items-center pt-4 border-t border-gray-100">
                            <div class="flex space-x-2">
                                <a href="{{ route('roles.edit', $role->id) }}" 
                                   class="text-indigo-600 hover:text-indigo-900 text-sm font-medium">
                                    <i class="fas fa-edit mr-1"></i>Edit
                                </a>
                                <form action="{{ route('roles.destroy', $role->id) }}" method="POST" 
                                      onsubmit="return confirm('Are you sure you want to delete this role?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="text-red-600 hover:text-red-900 text-sm font-medium ml-2">
                                        <i class="fas fa-trash mr-1"></i>Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="md:col-span-2 lg:col-span-3">
                    <div class="bg-white rounded-lg shadow p-8 text-center">
                        <i class="fas fa-shield-alt text-4xl text-gray-400 mb-4"></i>
                        <h3 class="text-xl font-semibold text-gray-700 mb-2">No Roles Found</h3>
                        <p class="text-gray-500 mb-4">Get started by creating your first role.</p>
                        <a href="{{ route('roles.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition duration-200">
                            Create New Role
                        </a>
                    </div>
                </div>
            @endforelse
        </div>

        <!-- Additional Info -->
        @if($roles->count() > 0)
            <div class="mt-8 bg-blue-50 border border-blue-200 rounded-lg p-4">
                <div class="flex items-start">
                    <i class="fas fa-info-circle text-blue-500 mt-1 mr-3"></i>
                    <div>
                        <h4 class="font-semibold text-blue-800">About Roles</h4>
                        <p class="text-blue-700 text-sm mt-1">
                            Roles define what users can do in the system. Each user is assigned one role that determines their permissions and access levels.
                            Protected roles (Admin, Tenant, Property Manager, Maintenance Technician) cannot be deleted as they are essential for system functionality.
                        </p>
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection