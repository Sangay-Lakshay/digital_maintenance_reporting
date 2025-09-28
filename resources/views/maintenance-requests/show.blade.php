@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto py-6 sm:px-6 lg:px-8">
    <!-- Header -->
    <div class="flex justify-between items-center mb-6">
        <div class="flex items-center">
            <a href="{{ route('maintenance-requests.index') }}" class="text-blue-600 hover:text-blue-800 mr-4">
                <i class="fas fa-arrow-left"></i>
            </a>
            <div>
                <h1 class="text-3xl font-bold text-gray-800">{{ $maintenanceRequest->title }}</h1>
                <p class="text-gray-600 mt-2">Request #{{ $maintenanceRequest->id }}</p>
            </div>
        </div>
        <div class="flex space-x-2">
            @can('update', $maintenanceRequest)
            <a href="{{ route('maintenance-requests.edit', $maintenanceRequest->id) }}" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition duration-200">
                <i class="fas fa-edit mr-2"></i>Edit
            </a>
            @endcan
            @if(Auth::user()->role_id === 'Property Manager' || Auth::user()->role_id === 'Admin')
                @if($maintenanceRequest->canBeTriaged())
                <form action="{{ route('maintenance-requests.triaged', $maintenanceRequest->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="bg-yellow-600 text-white px-4 py-2 rounded-lg hover:bg-yellow-700 transition duration-200">
                        <i class="fas fa-check mr-2"></i>Mark as Triaged
                    </button>
                </form>
                @endif
                @if($maintenanceRequest->canBeClosed())
                <form action="{{ route('maintenance-requests.completed', $maintenanceRequest->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition duration-200">
                        <i class="fas fa-check-double mr-2"></i>Mark as Completed
                    </button>
                </form>
                <form action="{{ route('maintenance-requests.closed', $maintenanceRequest->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition duration-200">
                        <i class="fas fa-times mr-2"></i>Mark as Closed
                    </button>
                </form>
                @endif
            @endif
        </div>
    </div>

    <!-- Success/Error Messages -->
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Request Details -->
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-xl font-semibold text-gray-800 mb-4">Request Details</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Status</label>
                        <span class="px-2 inline-flex text-sm leading-5 font-semibold rounded-full 
                            {{ $maintenanceRequest->status == 'REPORTED' ? 'bg-blue-100 text-blue-800' : 
                               ($maintenanceRequest->status == 'TRIAGED' ? 'bg-yellow-100 text-yellow-800' : 
                               ($maintenanceRequest->status == 'IN_PROGRESS' ? 'bg-orange-100 text-orange-800' : 
                               ($maintenanceRequest->status == 'COMPLETED' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800'))) }}">
                            {{ $maintenanceRequest->status }}
                        </span>
                        @if($maintenanceRequest->is_overdue)
                            <span class="ml-2 px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                Overdue
                            </span>
                        @endif
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Priority</label>
                        <span class="px-2 inline-flex text-sm leading-5 font-semibold rounded-full 
                            {{ $maintenanceRequest->priority == 'P1' ? 'bg-red-100 text-red-800' : 
                               ($maintenanceRequest->priority == 'P2' ? 'bg-yellow-100 text-yellow-800' : 'bg-green-100 text-green-800') }}">
                            {{ $maintenanceRequest->priority == 'P1' ? 'High' : ($maintenanceRequest->priority == 'P2' ? 'Medium' : 'Low') }}
                        </span>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Category</label>
                        <p class="text-sm text-gray-900">{{ $maintenanceRequest->category }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Days Open</label>
                        <p class="text-sm text-gray-900">{{ $maintenanceRequest->days_open }} days</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Reported At</label>
                        <p class="text-sm text-gray-900">{{ $maintenanceRequest->reported_at->format('M j, Y g:i A') }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">SLA Hours</label>
                        <p class="text-sm text-gray-900">{{ $maintenanceRequest->sla_hours }} hours</p>
                    </div>
                </div>
            </div>

            <!-- Description -->
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-xl font-semibold text-gray-800 mb-4">Description</h2>
                <p class="text-gray-700 whitespace-pre-wrap">{{ $maintenanceRequest->description }}</p>
            </div>

            <!-- Attachments -->
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-xl font-semibold text-gray-800">Attachments</h2>
                    @can('update', $maintenanceRequest)
                    <button type="button" onclick="document.getElementById('attachmentUpload').click()" class="bg-blue-600 text-white px-3 py-1 rounded text-sm hover:bg-blue-700 transition duration-200">
                        <i class="fas fa-plus mr-1"></i>Add Files
                    </button>
                    <input type="file" id="attachmentUpload" class="hidden" multiple accept=".jpg,.jpeg,.png,.pdf,.doc,.docx,.txt" onchange="uploadAttachments(this.files)">
                    @endcan
                </div>
                
                @if($maintenanceRequest->attachments->count() > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach($maintenanceRequest->attachments as $attachment)
                            <div class="flex items-center justify-between p-3 border border-gray-200 rounded-lg">
                                <div class="flex items-center space-x-3">
                                    @if($attachment->isImage())
                                        <i class="fas fa-image text-blue-500"></i>
                                    @elseif($attachment->isDocument())
                                        <i class="fas fa-file-pdf text-red-500"></i>
                                    @else
                                        <i class="fas fa-file text-gray-500"></i>
                                    @endif
                                    <div>
                                        <a href="{{ Storage::disk('public')->url($attachment->file_url) }}" 
                                           target="_blank" 
                                           class="text-sm font-medium text-gray-900 hover:text-blue-600">
                                            {{ basename($attachment->file_url) }}
                                        </a>
                                        <p class="text-xs text-gray-500">{{ $attachment->file_size }} • {{ $attachment->uploaded_at->format('M j, Y') }}</p>
                                    </div>
                                </div>
                                @can('update', $maintenanceRequest)
                                <button type="button" 
                                        onclick="deleteAttachment('{{ $attachment->id }}')"
                                        class="text-red-600 hover:text-red-800">
                                    <i class="fas fa-trash"></i>
                                </button>
                                @endcan
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-500 text-center py-4">No attachments yet</p>
                @endif
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Location Information -->
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-xl font-semibold text-gray-800 mb-4">Location</h2>
                <div class="space-y-3">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Property</label>
                        <p class="text-sm text-gray-900">{{ $maintenanceRequest->property->name }}</p>
                        <p class="text-xs text-gray-500">{{ $maintenanceRequest->property->address }}</p>
                    </div>
                    @if($maintenanceRequest->unit)
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Unit</label>
                        <p class="text-sm text-gray-900">{{ $maintenanceRequest->unit->unit_code }}</p>
                        <p class="text-xs text-gray-500">{{ $maintenanceRequest->unit->level }}</p>
                    </div>
                    @endif
                    @if($maintenanceRequest->asset)
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Asset</label>
                        <p class="text-sm text-gray-900">{{ $maintenanceRequest->asset->name }}</p>
                        <p class="text-xs text-gray-500">{{ $maintenanceRequest->asset->serial_no }}</p>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Assignment Information -->
            @if(Auth::user()->role_id === 'Property Manager' || Auth::user()->role_id === 'Admin')
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-xl font-semibold text-gray-800 mb-4">Assignment</h2>
                <div class="space-y-3">
                    @if($maintenanceRequest->tenant)
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Reported By</label>
                        <p class="text-sm text-gray-900">{{ $maintenanceRequest->tenant->name }}</p>
                        <p class="text-xs text-gray-500">{{ $maintenanceRequest->tenant->email }}</p>
                    </div>
                    @endif
                    @if($maintenanceRequest->assignedTo)
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Assigned To</label>
                        <p class="text-sm text-gray-900">{{ $maintenanceRequest->assignedTo->name }}</p>
                        <p class="text-xs text-gray-500">{{ $maintenanceRequest->assignedTo->email }}</p>
                    </div>
                    @endif
                    @if($maintenanceRequest->triagedBy)
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Triaged By</label>
                        <p class="text-sm text-gray-900">{{ $maintenanceRequest->triagedBy->name }}</p>
                        <p class="text-xs text-gray-500">{{ $maintenanceRequest->triaged_at->format('M j, Y g:i A') }}</p>
                    </div>
                    @endif
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function uploadAttachments(files) {
        const formData = new FormData();
        for (let i = 0; i < files.length; i++) {
            formData.append('attachments[]', files[i]);
        }

        fetch('{{ route("maintenance-requests.attachments.store", $maintenanceRequest->id) }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
            },
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Error uploading files');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error uploading files');
        });
    }

    function deleteAttachment(attachmentId) {
        if (confirm('Are you sure you want to delete this attachment?')) {
            fetch('/attachments/' + attachmentId, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert('Error deleting attachment');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error deleting attachment');
            });
        }
    }
</script>
@endpush