<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Role;
use App\Models\MaintenanceRequest;
use App\Models\Property;
use App\Models\Asset;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_users' => User::count(),
            'total_roles' => Role::count(),
            'total_properties' => Property::count(),
            'total_assets' => Asset::count(),
            'total_requests' => MaintenanceRequest::count(),
            'open_requests' => MaintenanceRequest::where('status', 'REPORTED')->count(),
        ];

        $recent_users = User::with('role')->latest()->take(5)->get();
        $recent_requests = MaintenanceRequest::with(['tenant', 'property'])->latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recent_users', 'recent_requests'));
    }
}