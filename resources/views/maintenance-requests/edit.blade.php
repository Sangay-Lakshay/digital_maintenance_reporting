@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto py-6 sm:px-6 lg:px-8">
    <!-- Header -->
    <div class="flex items-center mb-6">
        <a href="{{ route('maintenance-requests.show', $maintenanceRequest->id) }}" class="text-blue-600 hover:text-blue-800 mr-4">
            <i class="fas fa-arrow-left"></i>
        </a>
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Edit Maintenance Request</h1>
            <p class="text-gray-600 mt-2">Update request details</p>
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

    @if ($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Form -->
    <div class="bg-white rounded-lg shadow p-6">
        <form action="{{ route('maintenance-requests.update', $maintenanceRequest->id) }}" method="POST" id="maintenanceRequestForm" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="space-y-6">
                @if(!Auth::user()->isTenant())
                <!-- Property Selection -->
                <div>
                    <label for="property_id" class="block text-sm font-medium text-gray-700">Property *</label>
                    <select name="property_id" id="property_id" required
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        <option value="">Select a Property</option>
                        @foreach($properties as $property)
                            <option value="{{ $property->id }}" {{ (old('property_id', $maintenanceRequest->property_id) == $property->id) ? 'selected' : '' }}>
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
                        @foreach($units as $unit)
                            <option value="{{ $unit->id }}" 
                                data-property="{{ $unit->property_id }}"
                                {{ (old('unit_id', $maintenanceRequest->unit_id) == $unit->id) ? 'selected' : '' }}
                                style="display: none;">
                                {{ $unit->unit_code }} - {{ $unit->level }}
                            </option>
                        @endforeach
                    </select>
                    @error('unit_id')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Asset Selection -->
                <div>
                    <label for="asset_id" class="block text-sm font-medium text-gray-700">Asset (Optional)</label>
                    <select name="asset_id" id="asset_id"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        <option value="">Select an Asset</option>
                        @foreach($assets as $asset)
                            <option value="{{ $asset->id }}" {{ (old('asset_id', $maintenanceRequest->asset_id) == $asset->id) ? 'selected' : '' }}>
                                {{ $asset->name }} ({{ $asset->serial_no }})
                            </option>
                        @endforeach
                    </select>
                    @error('asset_id')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                @endif

                <!-- Title -->
                <div>
                    <label for="title" class="block text-sm font-medium text-gray-700">Title *</label>
                    <input type="text" name="title" id="title" required value="{{ old('title', $maintenanceRequest->title) }}"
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
                            <option value="{{ $category }}" {{ (old('category', $maintenanceRequest->category) == $category) ? 'selected' : '' }}>
                                {{ $category }}
                            </option>
                        @endforeach
                    </select>
                    @error('category')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                @if(!Auth::user()->isTenant())
                <!-- Priority -->
                <div>
                    <label for="priority" class="block text-sm font-medium text-gray-700">Priority *</label>
                    <select name="priority" id="priority" required
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        <option value="">Select Priority</option>
                        @foreach($priorities as $value => $label)
                            <option value="{{ $value }}" {{ (old('priority', $maintenanceRequest->priority) == $value) ? 'selected' : '' }}>
                                {{ $label }} ({{ $value }})
                            </option>
                        @endforeach
                    </select>
                    @error('priority')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Status -->
                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700">Status *</label>
                    <select name="status" id="status" required
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        @foreach($statuses as $value => $label)
                            <option value="{{ $value }}" {{ (old('status', $maintenanceRequest->status) == $value) ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                    @error('status')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Assigned To -->
                <div>
                    <label for="assigned_to" class="block text-sm font-medium text-gray-700">Assigned To</label>
                    <select name="assigned_to" id="assigned_to"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        <option value="">Unassigned</option>
                        @foreach($technicians as $technician)
                            <option value="{{ $technician->id }}" {{ (old('assigned_to', $maintenanceRequest->assigned_to) == $technician->id) ? 'selected' : '' }}>
                                {{ $technician->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('assigned_to')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                @endif

                <!-- Description -->
                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700">Description *</label>
                    <textarea name="description" id="description" rows="6" required
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('description', $maintenanceRequest->description) }}</textarea>
                    @error('description')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- File Upload -->
                <div>
                    <label for="attachments" class="block text-sm font-medium text-gray-700">Add More Attachments</label>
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

                <!-- Existing Attachments -->
                @if($maintenanceRequest->attachments->count() > 0)
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Existing Attachments</label>
                    <div class="space-y-2">
                        @foreach($maintenanceRequest->attachments as $attachment)
                            <div class="flex items-center justify-between p-2 bg-gray-50 rounded">
                                <div class="flex items-center space-x-2">
                                    @if($attachment->isImage())
                                        <i class="fas fa-image text-blue-500"></i>
                                    @else
                                        <i class="fas fa-file text-gray-500"></i>
                                    @endif
                                    <span class="text-sm text-gray-600">{{ basename($attachment->file_url) }}</span>
                                </div>
                                <a href="{{ Storage::disk('public')->url($attachment->file_url) }}" 
                                   target="_blank" 
                                   class="text-blue-600 hover:text-blue-800 text-sm">
                                    View
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>

            <!-- Buttons -->
            <div class="flex justify-end space-x-4 mt-8 pt-6 border-t border-gray-200">
                <a href="{{ route('maintenance-requests.show', $maintenanceRequest->id) }}" class="px-6 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50 transition duration-200">
                    Cancel
                </a>
                <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition duration-200">
                    <i class="fas fa-save mr-2"></i>Update Request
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
        const fileInput = $('#attachments');
        const fileList = $('#fileList');

        // Filter units based on selected property
        function filterUnits() {
            const propertyId = propertySelect.val();
            unitSelect.find('option').each(function() {
                const unitPropertyId = $(this).data('property');
                if (!propertyId || unitPropertyId == propertyId) {
                    $(this).show();
                } else {
                    $(this).hide();
                    if ($(this).is(':selected')) {
                        unitSelect.val('');
                    }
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

        propertySelect.change(filterUnits);
        filterUnits(); // Initial filter
    });
</script>
@endpush