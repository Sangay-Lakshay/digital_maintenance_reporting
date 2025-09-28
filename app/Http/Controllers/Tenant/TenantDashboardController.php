<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\MaintenanceRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TenantDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        $stats = [
            'total_requests' => MaintenanceRequest::where('tenant_id', $user->id)->count(),
            'open_requests' => MaintenanceRequest::where('tenant_id', $user->id)
                ->where('status', 'REPORTED')->count(),
            'in_progress_requests' => MaintenanceRequest::where('tenant_id', $user->id)
                ->where('status', 'IN_PROGRESS')->count(),
            'completed_requests' => MaintenanceRequest::where('tenant_id', $user->id)
                ->where('status', 'COMPLETED')->count(),
        ];

        $my_requests = MaintenanceRequest::where('tenant_id', $user->id)
            ->with(['property', 'unit'])
            ->latest()
            ->get();

        return view('tenant.dashboard', compact('stats', 'my_requests'));
    }

    public function createRequest()
    {
        // You'll need to pass properties and units that the tenant has access to
        return view('tenant.create-request');
    }
}