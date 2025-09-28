<?php

namespace App\Http\Controllers\Contractor;

use App\Http\Controllers\Controller;
use App\Models\MaintenanceRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ContractorDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        $stats = [
            'assigned_requests' => MaintenanceRequest::where('assigned_to', $user->id)->count(),
            'in_progress_requests' => MaintenanceRequest::where('assigned_to', $user->id)
                ->where('status', 'IN_PROGRESS')->count(),
            'completed_this_month' => MaintenanceRequest::where('assigned_to', $user->id)
                ->where('status', 'COMPLETED')
                ->whereMonth('updated_at', now()->month)
                ->count(),
        ];

        $assigned_requests = MaintenanceRequest::where('assigned_to', $user->id)
            ->with(['tenant', 'property', 'unit'])
            ->latest()
            ->get();

        return view('contractor.dashboard', compact('stats', 'assigned_requests'));
    }
}