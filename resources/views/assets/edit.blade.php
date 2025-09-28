@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="flex items-center mb-6">
            <a href="{{ route('assets.index') }}" class="text-blue-600 hover:text-blue-800 mr-4">
                <i class="fas fa-arrow-left"></i>
            </a>
            <div>
                <h1 class="text-3xl font-bold text-gray-800">Edit Asset</h1>
                <p class="text-gray-600 mt-2">Update asset information</p>
            </div>
        </div>

        <!-- Form -->
        <div class="bg-white rounded-lg shadow p-6">
            <form action="{{ route('assets.update', $asset->id) }}" method="POST" id="assetForm">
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
                                <option value="{{ $property->id }}" {{ (old('property_id', $asset->property_id) == $property->id) ? 'selected' : '' }}>
                                    {{ $property->name }} - {{ $property->address }}
                                </option>
                            @endforeach
                        </select>
                        @error('property_id')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Unit Selection -->
                    <div>
                        <label for="unit_id" class="block text-sm font-medium text-gray-700">Unit (Optional)</label>
                        <select name="unit_id" id="unit_id"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            <option value="">Select a Unit (or leave blank for common area)</option>
                            <!-- Units will be loaded dynamically via AJAX -->
                        </select>
                        @error('unit_id')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                        
                        <!-- Loading indicator -->
                        <div id="unitsLoading" class="hidden mt-2">
                            <div class="flex items-center text-blue-600">
                                <i class="fas fa-spinner fa-spin mr-2"></i>
                                <span class="text-sm">Loading units...</span>
                            </div>
                        </div>
                        
                        <!-- No units message -->
                        <div id="noUnitsMessage" class="hidden mt-2">
                            <div class="flex items-center text-orange-600">
                                <i class="fas fa-info-circle mr-2"></i>
                                <span class="text-sm">No units found for this property</span>
                            </div>
                        </div>
                    </div>

                    <!-- Asset Name -->
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700">Asset Name *</label>
                        <input type="text" name="name" id="name" required value="{{ old('name', $asset->name) }}"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        @error('name')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Category -->
                    <div>
                        <label for="category" class="block text-sm font-medium text-gray-700">Category *</label>
                        <input type="text" name="category" id="category" required value="{{ old('category', $asset->category) }}"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        @error('category')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Serial Number -->
                    <div>
                        <label for="serial_no" class="block text-sm font-medium text-gray-700">Serial Number *</label>
                        <input type="text" name="serial_no" id="serial_no" required value="{{ old('serial_no', $asset->serial_no) }}"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        @error('serial_no')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Status -->
                    <div>
                        <label for="status" class="block text-sm font-medium text-gray-700">Status *</label>
                        <select name="status" id="status" required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            <option value="ACTIVE" {{ (old('status', $asset->status) == 'ACTIVE') ? 'selected' : '' }}>Active</option>
                            <option value="RETIRED" {{ (old('status', $asset->status) == 'RETIRED') ? 'selected' : '' }}>Retired</option>
                        </select>
                        @error('status')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Asset Statistics -->
                    <div class="bg-gray-50 rounded-lg p-4">
                        <h4 class="font-medium text-gray-700 mb-3">Asset Statistics</h4>
                        <div class="grid grid-cols-1 gap-4 text-center">
                            <div class="bg-white rounded p-3 shadow-sm">
                                <div class="text-lg font-bold text-orange-600">{{ $asset->maintenance_requests_count }}</div>
                                <div class="text-xs text-gray-500">Maintenance Requests</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Buttons -->
                <div class="flex justify-end space-x-4 mt-8 pt-6 border-t border-gray-200">
                    <a href="{{ route('assets.index') }}" class="px-6 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50 transition duration-200">
                        Cancel
                    </a>
                    <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition duration-200">
                        <i class="fas fa-save mr-2"></i>Update Asset
                    </button>
                </div>
            </form>
        </div>

        <!-- JavaScript for Dynamic Unit Loading -->
        <script>
            $(document).ready(function() {
                const propertySelect = $('#property_id');
                const unitSelect = $('#unit_id');
                const unitsLoading = $('#unitsLoading');
                const noUnitsMessage = $('#noUnitsMessage');
                const currentUnitId = "{{ old('unit_id', $asset->unit_id) }}";

                // Function to load units for selected property
                function loadUnits(propertyId, selectUnitId = null) {
                    if (!propertyId) {
                        unitSelect.html('<option value="">Select a Unit (or leave blank for common area)</option>');
                        noUnitsMessage.addClass('hidden');
                        return;
                    }

                    // Show loading indicator
                    unitsLoading.removeClass('hidden');
                    noUnitsMessage.addClass('hidden');
                    unitSelect.prop('disabled', true);

                    // Make AJAX request to get units
                    $.ajax({
                        url: '/assets/get-units/' + propertyId,
                        type: 'GET',
                        success: function(response) {
                            unitSelect.html('<option value="">Select a Unit (or leave blank for common area)</option>');
                            
                            if (response.length > 0) {
                                response.forEach(function(unit) {
                                    unitSelect.append(
                                        $('<option>', {
                                            value: unit.id,
                                            text: unit.unit_code + ' - ' + unit.level
                                        })
                                    );
                                });
                                noUnitsMessage.addClass('hidden');
                                
                                // Set the selected unit if provided
                                if (selectUnitId) {
                                    unitSelect.val(selectUnitId);
                                }
                            } else {
                                noUnitsMessage.removeClass('hidden');
                            }
                        },
                        error: function(xhr) {
                            console.error('Error loading units:', xhr);
                            unitSelect.html('<option value="">Error loading units</option>');
                            noUnitsMessage.removeClass('hidden');
                        },
                        complete: function() {
                            unitsLoading.addClass('hidden');
                            unitSelect.prop('disabled', false);
                        }
                    });
                }

                // Load units when property selection changes
                propertySelect.change(function() {
                    const propertyId = $(this).val();
                    loadUnits(propertyId);
                });

                // Load units on page load with current unit selected
                const initialPropertyId = propertySelect.val();
                if (initialPropertyId) {
                    loadUnits(initialPropertyId, currentUnitId);
                }
            });
        </script>

        <!-- Delete Warning -->
        @if($asset->maintenance_requests_count > 0)
            <div class="mt-6 bg-orange-50 border border-orange-200 rounded-lg p-4">
                <div class="flex items-start">
                    <i class="fas fa-exclamation-triangle text-orange-500 mt-1 mr-3"></i>
                    <div>
                        <h4 class="font-semibold text-orange-800">Asset Has Associated Data</h4>
                        <p class="text-orange-700 text-sm mt-1">
                            This asset cannot be deleted because it has {{ $asset->maintenance_requests_count }} maintenance request(s) 
                            associated with it. You must remove all associated maintenance requests before deleting this asset.
                        </p>
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection