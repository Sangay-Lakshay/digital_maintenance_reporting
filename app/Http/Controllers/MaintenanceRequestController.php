<?php

namespace App\Http\Controllers;

use App\Models\MaintenanceRequest;
use App\Models\RequestAttachment;
use App\Models\Property;
use App\Models\Unit;
use App\Models\Asset;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MaintenanceRequestController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Role-based data filtering
        if ($user->role_id === 'Admin') {
            $maintenanceRequests = MaintenanceRequest::with(['tenant', 'property', 'unit', 'asset'])
                ->latest()
                ->get();
        } elseif ($user->role_id === 'Property Manager') {
            $maintenanceRequests = MaintenanceRequest::with(['tenant', 'property', 'unit', 'asset'])
                ->latest()
                ->get();
        } elseif ($user->role_id === 'Tenant') {
            $maintenanceRequests = MaintenanceRequest::with(['property', 'unit', 'asset'])
                ->where('tenant_id', $user->id)
                ->latest()
                ->get();
        } elseif ($user->role_id === 'Contractor') {
            $maintenanceRequests = MaintenanceRequest::with(['tenant', 'property', 'unit', 'asset'])
                ->where('assigned_to', $user->id)
                ->latest()
                ->get();
        } else {
            $maintenanceRequests = collect();
        }

        // Add calculated fields
        $maintenanceRequests->each(function ($request) {
            $request->is_overdue = $request->isOverdue();
            $request->days_open = $request->days_open;
        });

        return view('maintenance-requests.index', compact('maintenanceRequests'));
    }

    public function create()
    {
        $user = Auth::user();
        
        $properties = Property::all();
        $units = Unit::all();
        
        $assets = Asset::active()->get();
        $categories = [
            'Electrical', 'Plumbing', 'HVAC', 'Appliances', 
            'Structural', 'Pest Control', 'Cleaning', 'Other'
        ];
        $priorities = ['P1' => 'High', 'P2' => 'Medium', 'P3' => 'Low'];

        return view('maintenance-requests.create', compact('properties', 'units', 'assets', 'categories', 'priorities'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'property_id' => 'required|exists:properties,_id',
            'unit_id' => 'nullable|exists:units,_id',
            'asset_id' => 'nullable|exists:assets,_id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'category' => 'required|string|max:100',
            'priority' => 'required|in:P1,P2,P3',
            'attachments' => 'nullable|array|max:5',
            'attachments.*' => 'file|max:10240|mimes:jpg,jpeg,png,pdf,doc,docx,txt',
        ]);

        // Set SLA hours based on priority
        $slaHours = [
            'P1' => 24,
            'P2' => 72,
            'P3' => 168
        ];

        $maintenanceRequest = MaintenanceRequest::create([
            'tenant_id' => $user->role_id === 'Tenant' ? $user->id : null,
            'property_id' => $validated['property_id'],
            'unit_id' => $validated['unit_id'],
            'asset_id' => $validated['asset_id'],
            'title' => $validated['title'],
            'description' => $validated['description'],
            'category' => $validated['category'],
            'priority' => $validated['priority'],
            'sla_hours' => $slaHours[$validated['priority']],
            'reported_at' => now(),
            'status' => 'REPORTED',
        ]);

        // Handle file uploads
        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $this->storeAttachmentFile($maintenanceRequest, $file, $user->id);
            }
        }

        return redirect()->route('maintenance-requests.index')->with('success', 'Maintenance request created successfully.');
    }

    public function show(MaintenanceRequest $maintenanceRequest)
    {
        $this->authorizeView($maintenanceRequest);
        
        $maintenanceRequest->load(['tenant', 'property', 'unit', 'asset', 'assignedTo', 'triagedBy', 'attachments.uploader']);
        $maintenanceRequest->is_overdue = $maintenanceRequest->isOverdue();
        $maintenanceRequest->days_open = $maintenanceRequest->days_open;

        return view('maintenance-requests.show', compact('maintenanceRequest'));
    }

    public function edit(MaintenanceRequest $maintenanceRequest)
    {
        $this->authorizeEdit($maintenanceRequest);

        $user = Auth::user();
        
        $properties = Property::all();
        $units = Unit::all();
        
        $assets = Asset::active()->get();
        $categories = [
            'Electrical', 'Plumbing', 'HVAC', 'Appliances', 
            'Structural', 'Pest Control', 'Cleaning', 'Other'
        ];
        $priorities = ['P1' => 'High', 'P2' => 'Medium', 'P3' => 'Low'];
        $statuses = [
            'REPORTED' => 'Reported',
            'TRIAGED' => 'Triaged', 
            'IN_PROGRESS' => 'In Progress',
            'COMPLETED' => 'Completed',
            'CLOSED' => 'Closed'
        ];
        $technicians = User::where('role_id', 'Contractor')->get();

        return view('maintenance-requests.edit', compact(
            'maintenanceRequest', 'properties', 'units', 'assets', 
            'categories', 'priorities', 'statuses', 'technicians'
        ));
    }

    public function update(Request $request, MaintenanceRequest $maintenanceRequest)
    {
        $this->authorizeEdit($maintenanceRequest);

        $user = Auth::user();
        $rules = [
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'category' => 'required|string|max:100',
            'attachments' => 'nullable|array|max:5',
            'attachments.*' => 'file|max:10240|mimes:jpg,jpeg,png,pdf,doc,docx,txt',
        ];

        if ($user->role_id !== 'Tenant') {
            $rules = array_merge($rules, [
                'property_id' => 'required|exists:properties,_id',
                'unit_id' => 'nullable|exists:units,_id',
                'asset_id' => 'nullable|exists:assets,_id',
                'priority' => 'required|in:P1,P2,P3',
                'status' => 'required|in:REPORTED,TRIAGED,IN_PROGRESS,COMPLETED,CLOSED',
                'assigned_to' => 'nullable|exists:users,_id',
            ]);
        }

        $validated = $request->validate($rules);

        $updateData = [
            'title' => $validated['title'],
            'description' => $validated['description'],
            'category' => $validated['category'],
        ];

        if ($user->role_id !== 'Tenant') {
            $updateData = array_merge($updateData, [
                'property_id' => $validated['property_id'],
                'unit_id' => $validated['unit_id'],
                'asset_id' => $validated['asset_id'],
                'priority' => $validated['priority'],
                'status' => $validated['status'],
                'assigned_to' => $validated['assigned_to'],
            ]);

            if ($maintenanceRequest->priority != $validated['priority']) {
                $slaHours = ['P1' => 24, 'P2' => 72, 'P3' => 168];
                $updateData['sla_hours'] = $slaHours[$validated['priority']];
            }
        }
        
        $maintenanceRequest->update($updateData);

        // Handle new file uploads
        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $this->storeAttachmentFile($maintenanceRequest, $file, $user->id);
            }
        }

        return redirect()->route('maintenance-requests.show', $maintenanceRequest->id)->with('success', 'Maintenance request updated successfully.');
    }

    public function destroy(MaintenanceRequest $maintenanceRequest)
    {
        $this->authorizeEdit($maintenanceRequest);

        if (!$maintenanceRequest->canBeDeleted() && !Auth::user()->role_id === 'Admin') {
            return redirect()->route('maintenance-requests.index')->with('error', 'Cannot delete maintenance request in its current status.');
        }

        // Delete associated attachments
        foreach ($maintenanceRequest->attachments as $attachment) {
            $this->deleteAttachmentFile($attachment);
        }

        $maintenanceRequest->delete();

        return redirect()->route('maintenance-requests.index')->with('success', 'Maintenance request deleted successfully.');
    }

    // Attachment methods
    public function storeAttachment(Request $request, MaintenanceRequest $maintenanceRequest)
    {
        $this->authorizeEdit($maintenanceRequest);

        $request->validate([
            'attachments' => 'required|array|max:5',
            'attachments.*' => 'file|max:10240|mimes:jpg,jpeg,png,pdf,doc,docx,txt',
        ]);

        $uploadedFiles = [];
        foreach ($request->file('attachments') as $file) {
            $attachment = $this->storeAttachmentFile($maintenanceRequest, $file, Auth::id());
            $uploadedFiles[] = $attachment;
        }

        return response()->json([
            'success' => true,
            'message' => 'Files uploaded successfully',
            'attachments' => $uploadedFiles
        ]);
    }

    private function storeAttachmentFile($maintenanceRequest, $file, $uploaderId)
    {
        $filename = Str::random(20) . '_' . time() . '.' . $file->getClientOriginalExtension();
        $path = $file->storeAs('attachments', $filename, 'public');

        return RequestAttachment::create([
            'request_id' => $maintenanceRequest->id,
            'uploader_id' => $uploaderId,
            'file_url' => $path,
            'mime_type' => $file->getMimeType(),
            'size_bytes' => $file->getSize(),
            'malware_clean' => true, // Kept true no implementation yet
            'uploaded_at' => now(),
        ]);
    }

    public function destroyAttachment(RequestAttachment $attachment)
    {
        $this->authorizeEdit($attachment->maintenanceRequest);

        $this->deleteAttachmentFile($attachment);
        $attachment->delete();

        return response()->json(['success' => true, 'message' => 'Attachment deleted successfully']);
    }

    private function deleteAttachmentFile($attachment)
    {
        if (Storage::disk('public')->exists($attachment->file_url)) {
            Storage::disk('public')->delete($attachment->file_url);
        }
    }

    // Action methods
    public function markAsTriaged(MaintenanceRequest $maintenanceRequest)
    {
        if (!Auth::user()->role_id === 'Property Manager' && !Auth::user()->role_id === 'Admin') {
            abort(403, 'Unauthorized action.');
        }

        $maintenanceRequest->markAsTriaged(Auth::id());

        return redirect()->back()->with('success', 'Maintenance request marked as triaged.');
    }

    public function markAsCompleted(MaintenanceRequest $maintenanceRequest)
    {
        if (!Auth::user()->role_id === 'Property Manager' && !Auth::user()->role_id === 'Admin') {
            abort(403, 'Unauthorized action.');
        }

        $maintenanceRequest->markAsCompleted();

        return redirect()->back()->with('success', 'Maintenance request marked as completed.');
    }

    public function markAsClosed(MaintenanceRequest $maintenanceRequest)
    {
        if (!Auth::user()->role_id === 'Property Manager' && !Auth::user()->role_id === 'Admin') {
            abort(403, 'Unauthorized action.');
        }

        $maintenanceRequest->markAsClosed();

        return redirect()->back()->with('success', 'Maintenance request marked as closed.');
    }

    // AJAX methods
    public function getUnitsByProperty($propertyId)
    {
        try {
            $units = Unit::where('property_id', $propertyId)->get();
            return response()->json($units);
        } catch (\Exception $e) {
            return response()->json([], 500);
        }
    }

    public function getAssetsByUnit($unitId)
    {
        try {
            $assets = Asset::where('unit_id', $unitId)->active()->get();
            return response()->json($assets);
        } catch (\Exception $e) {
            return response()->json([], 500);
        }
    }

    // Authorization methods
    private function authorizeView(MaintenanceRequest $maintenanceRequest)
    {
        $user = Auth::user();

        if ($user->role_id === 'Admin' || $user->role_id === 'Property Manager') {
            return true;
        }

        if ($user->role_id === 'Tenant' && $maintenanceRequest->tenant_id != $user->id) {
            abort(403, 'Unauthorized to view this maintenance request.');
        }

        if ($user->role_id === 'Contractor' && $maintenanceRequest->assigned_to != $user->id) {
            abort(403, 'Unauthorized to view this maintenance request.');
        }

        return true;
    }

    private function authorizeEdit(MaintenanceRequest $maintenanceRequest)
    {
        $user = Auth::user();

        if ($user->role_id === 'Admin' || $user->role_id === 'Property Manager') {
            return true;
        }

        if ($user->role_id === 'Tenant' && $maintenanceRequest->tenant_id != $user->id) {
            abort(403, 'Unauthorized to edit this maintenance request.');
        }

        if ($user->role_id === 'Tenant' && $maintenanceRequest->status != 'REPORTED') {
            abort(403, 'Can only edit maintenance requests in REPORTED status.');
        }
        
        return true;
    }
}