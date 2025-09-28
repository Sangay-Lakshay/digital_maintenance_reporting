@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto py-6 sm:px-6 lg:px-8">
    <!-- Header -->
    <div class="flex items-center mb-6">
        <a href="{{ route('maintenance-requests.index') }}" class="text-blue-600 hover:text-blue-800 mr-4">
            <i class="fas fa-arrow-left"></i>
        </a>
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Create Maintenance Request</h1>
            <p class="text-gray-600 mt-2">Report a new maintenance issue</p>
        </div>
    </div>

    <!-- Form -->
    <div class="bg-white rounded-lg shadow p-6">
        <form action="{{ route('maintenance-requests.store') }}" method="POST" id="maintenanceRequestForm" enctype="multipart/form-data">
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
                </div>

                <!-- Asset Selection -->
                <div>
                    <label for="asset_id" class="block text-sm font-medium text-gray-700">Asset (Optional)</label>
                    <select name="asset_id" id="asset_id"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        <option value="">Select an Asset</option>
                        <!-- Assets will be loaded dynamically via AJAX -->
                    </select>
                    @error('asset_id')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                    
                    <!-- Loading indicator -->
                    <div id="assetsLoading" class="hidden mt-2">
                        <div class="flex items-center text-blue-600">
                            <i class="fas fa-spinner fa-spin mr-2"></i>
                            <span class="text-sm">Loading assets...</span>
                        </div>
                    </div>
                </div>

                <!-- Title -->
                <div>
                    <label for="title" class="block text-sm font-medium text-gray-700">Title *</label>
                    <input type="text" name="title" id="title" required value="{{ old('title') }}"
                        placeholder="Brief description of the issue"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    @error('title')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Category -->
                <div>
                    <label for="category" class="block text-sm font-medium text-gray-700">Category *</label>
                    <select name="category" id="category" required
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        <option value="">Select a Category</option>
                        @foreach($categories as $category)
                            <option value="{{ $category }}" {{ old('category') == $category ? 'selected' : '' }}>
                                {{ $category }}
                            </option>
                        @endforeach
                    </select>
                    @error('category')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Priority -->
                <div>
                    <label for="priority" class="block text-sm font-medium text-gray-700">Priority *</label>
                    <select name="priority" id="priority" required
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        <option value="">Select Priority</option>
                        @foreach($priorities as $value => $label)
                            <option value="{{ $value }}" {{ old('priority') == $value ? 'selected' : '' }}>
                                {{ $label }} ({{ $value }})
                            </option>
                        @endforeach
                    </select>
                    @error('priority')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                    <p class="text-gray-500 text-xs mt-1">
                        P1: High (24h SLA) • P2: Medium (72h SLA) • P3: Low (1 week SLA)
                    </p>
                </div>

                <!-- Description -->
                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700">Description *</label>
                    <textarea name="description" id="description" rows="6" required
                        placeholder="Please provide detailed information about the maintenance issue..."
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('description') }}</textarea>
                    @error('description')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- File Upload -->
                <div>
                    <label for="attachments" class="block text-sm font-medium text-gray-700">Attachments (Optional)</label>
                    <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-md">
                        <div class="space-y-1 text-center">
                            <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48" aria-hidden="true">
                                <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            <div class="flex text-sm text-gray-600">
                                <label for="attachments" class="relative cursor-pointer bg-white rounded-md font-medium text-blue-600 hover:text-blue-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-blue-500">
                                    <span>Upload files</span>
                                    <input id="attachments" name="attachments[]" type="file" class="sr-only" multiple accept=".jpg,.jpeg,.png,.pdf,.doc,.docx,.txt">
                                </label>
                                <p class="pl-1">or drag and drop</p>
                            </div>
                            <p class="text-xs text-gray-500">
                                PNG, JPG, PDF, DOC up to 10MB each (max 5 files)
                            </p>
                        </div>
                    </div>
                    <div id="fileList" class="mt-2 space-y-2"></div>
                    @error('attachments.*')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Buttons -->
            <div class="flex justify-end space-x-4 mt-8 pt-6 border-t border-gray-200">
                <a href="{{ route('maintenance-requests.index') }}" class="px-6 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50 transition duration-200">
                    Cancel
                </a>
                <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition duration-200">
                    <i class="fas fa-save mr-2"></i>Create Request
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        const propertySelect = $('#property_id');
        const unitSelect = $('#unit_id');
        const assetSelect = $('#asset_id');
        const unitsLoading = $('#unitsLoading');
        const assetsLoading = $('#assetsLoading');
        const fileInput = $('#attachments');
        const fileList = $('#fileList');

        // Function to load units for selected property
        function loadUnits(propertyId) {
            if (!propertyId) {
                unitSelect.html('<option value="">Select a Unit (or leave blank for common area)</option>');
                assetSelect.html('<option value="">Select an Asset</option>');
                return;
            }

            unitsLoading.removeClass('hidden');
            unitSelect.prop('disabled', true);

            $.ajax({
                url: '{{ url("maintenance-requests/get-units") }}/' + propertyId,
                type: 'GET',
                success: function(response) {
                    unitSelect.html('<option value="">Select a Unit (or leave blank for common area)</option>');
                    
                    if (response.length > 0) {
                        response.forEach(function(unit) {
                            unitSelect.append(
                                $('<option>', {
                                    value: unit.id,
                                    text: unit.unit_code + ' - ' + (unit.level || 'N/A')
                                })
                            );
                        });
                    }
                },
                error: function(xhr) {
                    console.error('Error loading units:', xhr);
                    unitSelect.html('<option value="">Error loading units</option>');
                },
                complete: function() {
                    unitsLoading.addClass('hidden');
                    unitSelect.prop('disabled', false);
                }
            });
        }

        // Function to load assets for selected unit
        function loadAssets(unitId) {
            if (!unitId) {
                assetSelect.html('<option value="">Select an Asset</option>');
                return;
            }

            assetsLoading.removeClass('hidden');
            assetSelect.prop('disabled', true);

            $.ajax({
                url: '{{ url("maintenance-requests/get-assets") }}/' + unitId,
                type: 'GET',
                success: function(response) {
                    assetSelect.html('<option value="">Select an Asset</option>');
                    
                    if (response.length > 0) {
                        response.forEach(function(asset) {
                            assetSelect.append(
                                $('<option>', {
                                    value: asset.id,
                                    text: asset.name + ' (' + asset.serial_no + ')'
                                })
                            );
                        });
                    }
                },
                error: function(xhr) {
                    console.error('Error loading assets:', xhr);
                    assetSelect.html('<option value="">Error loading assets</option>');
                },
                complete: function() {
                    assetsLoading.addClass('hidden');
                    assetSelect.prop('disabled', false);
                }
            });
        }

        // File upload handling
        fileInput.change(function() {
            fileList.empty();
            const files = this.files;
            
            for (let i = 0; i < files.length; i++) {
                const file = files[i];
                const fileItem = $('<div class="flex items-center justify-between p-2 bg-gray-50 rounded"></div>');
                const fileInfo = $('<span class="text-sm text-gray-600"></span>').text(file.name + ' (' + formatFileSize(file.size) + ')');
                const removeBtn = $('<button type="button" class="text-red-600 hover:text-red-800"><i class="fas fa-times"></i></button>');
                
                removeBtn.click(function() {
                    // Create a new FileList without the removed file
                    const dt = new DataTransfer();
                    for (let j = 0; j < files.length; j++) {
                        if (j !== i) {
                            dt.items.add(files[j]);
                        }
                    }
                    fileInput[0].files = dt.files;
                    fileItem.remove();
                });
                
                fileItem.append(fileInfo, removeBtn);
                fileList.append(fileItem);
            }
        });

        function formatFileSize(bytes) {
            if (bytes === 0) return '0 Bytes';
            const k = 1024;
            const sizes = ['Bytes', 'KB', 'MB', 'GB'];
            const i = Math.floor(Math.log(bytes) / Math.log(k));
            return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
        }

        // Event handlers
        propertySelect.change(function() {
            const propertyId = $(this).val();
            loadUnits(propertyId);
            assetSelect.html('<option value="">Select an Asset</option>');
        });

        unitSelect.change(function() {
            const unitId = $(this).val();
            loadAssets(unitId);
        });

        // Load units on page load if property is already selected
        const initialPropertyId = propertySelect.val();
        if (initialPropertyId) {
            loadUnits(initialPropertyId);
        }
    });
</script>
@endpush