<?php

namespace App\Http\Controllers;

use App\Models\MaintenanceRequest;
use App\Models\Property;
use App\Models\Asset;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_properties' => Property::count(),
            'total_assets' => Asset::count(),
            'open_requests' => MaintenanceRequest::where('status', 'OPEN')->count(),
            'total_users' => User::count(),
        ];

        $recent_requests = MaintenanceRequest::with(['tenant', 'property', 'unit'])
            ->latest()
            ->take(10)
            ->get();

        return view('dashboard.index', compact('stats', 'recent_requests'));
    }
}