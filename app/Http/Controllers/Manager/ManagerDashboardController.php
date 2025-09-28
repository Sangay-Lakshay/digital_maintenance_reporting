<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\MaintenanceRequest;
use App\Models\Property;
use App\Models\Asset;
use App\Models\User;
use Illuminate\Http\Request;

class ManagerDashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_properties' => Property::count(),
            'total_assets' => Asset::count(),
            'open_requests' => MaintenanceRequest::where('status', 'REPORTED')->count(),
            'in_progress_requests' => MaintenanceRequest::where('status', 'IN_PROGRESS')->count(),
            'assigned_requests' => MaintenanceRequest::whereNotNull('assigned_to')->count(),
        ];

        $recent_requests = MaintenanceRequest::with(['tenant', 'property', 'unit', 'assignedTo'])
            ->latest()
            ->take(10)
            ->get();

        $urgent_requests = MaintenanceRequest::where('priority', 'HIGH')
            ->whereIn('status', ['OPEN', 'IN_PROGRESS'])
            ->with(['tenant', 'property'])
            ->get();

        return view('manager.dashboard', compact('stats', 'recent_requests', 'urgent_requests'));
    }
}