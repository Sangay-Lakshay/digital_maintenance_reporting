<?php

namespace App\Http\Controllers;

use App\Models\RequestAttachment;
use App\Models\MaintenanceRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class RequestAttachmentController extends Controller
{
    /**
     * Display a listing of the attachments.
     */
    public function index(Request $request)
    {
        $query = RequestAttachment::with(['maintenanceRequest', 'uploader']);
        
        if ($request->has('request_id')) {
            $query->where('request_id', $request->request_id);
        }
        
        if ($request->has('malware_clean')) {
            $query->where('malware_clean', $request->malware_clean);
        }
        
        $attachments = $query->latest()->paginate(10);
        
        return response()->json($attachments);
    }

    /**
     * Store a newly created attachment.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'request_id' => 'required|exists:maintenance_requests,id',
            'file' => 'required|file|max:10240', // 10MB max
            'malware_clean' => 'boolean',
        ]);

        $file = $request->file('file');
        $path = $file->store('attachments', 'public');

        $attachment = RequestAttachment::create([
            'request_id' => $validated['request_id'],
            'uploader_id' => auth()->id(),
            'file_url' => Storage::url($path),
            'mime_type' => $file->getMimeType(),
            'size_bytes' => $file->getSize(),
            'malware_clean' => $validated['malware_clean'] ?? false,
            'uploaded_at' => now(),
        ]);

        return response()->json([
            'message' => 'Attachment uploaded successfully',
            'attachment' => $attachment->load(['maintenanceRequest', 'uploader'])
        ], 201);
    }

    /**
     * Display the specified attachment.
     */
    public function show(RequestAttachment $requestAttachment)
    {
        return response()->json($requestAttachment->load(['maintenanceRequest', 'uploader']));
    }

    /**
     * Update the specified attachment.
     */
    public function update(Request $request, RequestAttachment $requestAttachment)
    {
        $validated = $request->validate([
            'malware_clean' => 'required|boolean',
        ]);

        $requestAttachment->update($validated);

        return response()->json([
            'message' => 'Attachment updated successfully',
            'attachment' => $requestAttachment
        ]);
    }

    /**
     * Remove the specified attachment.
     */
    public function destroy(RequestAttachment $requestAttachment)
    {
        // Delete the actual file
        $filePath = str_replace('/storage/', '', $requestAttachment->file_url);
        Storage::disk('public')->delete($filePath);

        $requestAttachment->delete();

        return response()->json(['message' => 'Attachment deleted successfully']);
    }

    /**
     * Mark attachment as clean.
     */
    public function markClean(RequestAttachment $requestAttachment)
    {
        $requestAttachment->update(['malware_clean' => true]);

        return response()->json([
            'message' => 'Attachment marked as clean',
            'attachment' => $requestAttachment
        ]);
    }

    /**
     * Get attachments for a specific request.
     */
    public function forRequest(MaintenanceRequest $maintenanceRequest)
    {
        $attachments = $maintenanceRequest->attachments()
            ->with('uploader')
            ->latest()
            ->paginate(10);
            
        return response()->json($attachments);
    }
}