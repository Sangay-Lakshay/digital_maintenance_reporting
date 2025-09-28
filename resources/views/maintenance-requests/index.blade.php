@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
    <!-- Header -->
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Maintenance Requests</h1>
            <p class="text-gray-600 mt-2">Manage all maintenance requests</p>
        </div>
        @can('create', App\Models\MaintenanceRequest::class)
        <a href="{{ route('maintenance-requests.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition duration-200">
            <i class="fas fa-plus mr-2"></i>New Request
        </a>
        @endcan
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

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow p-4 mb-6">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                <select id="statusFilter" class="w-full rounded-md border-gray-300 shadow-sm">
                    <option value="">All Statuses</option>
                    <option value="REPORTED">Reported</option>
                    <option value="TRIAGED">Triaged</option>
                    <option value="IN_PROGRESS">In Progress</option>
                    <option value="COMPLETED">Completed</option>
                    <option value="CLOSED">Closed</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Priority</label>
                <select id="priorityFilter" class="w-full rounded-md border-gray-300 shadow-sm">
                    <option value="">All Priorities</option>
                    <option value="P1">High</option>
                    <option value="P2">Medium</option>
                    <option value="P3">Low</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Category</label>
                <select id="categoryFilter" class="w-full rounded-md border-gray-300 shadow-sm">
                    <option value="">All Categories</option>
                    <option value="Electrical">Electrical</option>
                    <option value="Plumbing">Plumbing</option>
                    <option value="HVAC">HVAC</option>
                    <option value="Appliances">Appliances</option>
                    <option value="Structural">Structural</option>
                    <option value="Pest Control">Pest Control</option>
                    <option value="Cleaning">Cleaning</option>
                    <option value="Other">Other</option>
                </select>
            </div>
            <div class="flex items-end">
                <button id="resetFilters" class="w-full bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700 transition duration-200">
                    Reset Filters
                </button>
            </div>
        </div>
    </div>

    <!-- Requests Table -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Request</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Location</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Category</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Priority</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Days Open</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($maintenanceRequests as $request)
                        <tr class="hover:bg-gray-50 request-row" 
                            data-status="{{ $request->status }}"
                            data-priority="{{ $request->priority }}"
                            data-category="{{ $request->category }}">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-10 w-10 bg-blue-100 rounded-lg flex items-center justify-center">
                                        <i class="fas fa-tools text-blue-600"></i>
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-gray-900">{{ $request->title }}</div>
                                        <div class="text-sm text-gray-500">
                                            #{{ $request->id }} • {{ $request->reported_at->format('M j, Y') }}
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">{{ $request->property->name }}</div>
                                <div class="text-sm text-gray-500">
                                    @if($request->unit)
                                        Unit: {{ $request->unit->unit_code }}
                                    @else
                                        Common Area
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-purple-100 text-purple-800">
                                    {{ $request->category }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                    {{ $request->priority == 'P1' ? 'bg-red-100 text-red-800' : 
                                       ($request->priority == 'P2' ? 'bg-yellow-100 text-yellow-800' : 'bg-green-100 text-green-800') }}">
                                    {{ $request->priority == 'P1' ? 'High' : ($request->priority == 'P2' ? 'Medium' : 'Low') }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                    {{ $request->status == 'REPORTED' ? 'bg-blue-100 text-blue-800' : 
                                       ($request->status == 'TRIAGED' ? 'bg-yellow-100 text-yellow-800' : 
                                       ($request->status == 'IN_PROGRESS' ? 'bg-orange-100 text-orange-800' : 
                                       ($request->status == 'COMPLETED' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800'))) }}">
                                    {{ $request->status }}
                                </span>
                                @if($request->is_overdue)
                                    <span class="ml-1 px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                        Overdue
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900 text-center">{{ $request->days_open }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <div class="flex space-x-2">
                                    <a href="{{ route('maintenance-requests.show', $request->id) }}" 
                                       class="text-blue-600 hover:text-blue-900 transition duration-200"
                                       title="View Details">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    @can('update', $request)
                                    <a href="{{ route('maintenance-requests.edit', $request->id) }}" 
                                       class="text-indigo-600 hover:text-indigo-900 transition duration-200"
                                       title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    @endcan
                                    @can('delete', $request)
                                    <form action="{{ route('maintenance-requests.destroy', $request->id) }}" method="POST" 
                                          onsubmit="return confirm('Are you sure you want to delete this maintenance request?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="text-red-600 hover:text-red-900 transition duration-200"
                                                title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-8 text-center">
                                <div class="flex flex-col items-center justify-center">
                                    <i class="fas fa-tools text-4xl text-gray-400 mb-4"></i>
                                    <h3 class="text-lg font-semibold text-gray-700 mb-2">No Maintenance Requests Found</h3>
                                    <p class="text-gray-500 mb-4">Get started by creating your first maintenance request.</p>
                                    @can('create', App\Models\MaintenanceRequest::class)
                                    <a href="{{ route('maintenance-requests.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition duration-200">
                                        Create New Request
                                    </a>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        // Filter functionality
        $('#statusFilter, #priorityFilter, #categoryFilter').change(function() {
            filterRequests();
        });

        $('#resetFilters').click(function() {
            $('#statusFilter, #priorityFilter, #categoryFilter').val('');
            filterRequests();
        });

        function filterRequests() {
            const status = $('#statusFilter').val();
            const priority = $('#priorityFilter').val();
            const category = $('#categoryFilter').val();

            $('.request-row').each(function() {
                const rowStatus = $(this).data('status');
                const rowPriority = $(this).data('priority');
                const rowCategory = $(this).data('category');

                const statusMatch = !status || rowStatus === status;
                const priorityMatch = !priority || rowPriority === priority;
                const categoryMatch = !category || rowCategory === category;

                if (statusMatch && priorityMatch && categoryMatch) {
                    $(this).show();
                } else {
                    $(this).hide();
                }
            });
        }
    });
</script>
@endpush