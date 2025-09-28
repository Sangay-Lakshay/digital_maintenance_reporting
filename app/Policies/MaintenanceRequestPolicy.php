<?php

namespace App\Policies;

use App\Models\MaintenanceRequest;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class MaintenanceRequestPolicy
{
    public function viewAny(User $user)
    {
        return true; // All authenticated users can view index
    }

    public function view(User $user, MaintenanceRequest $maintenanceRequest)
    {
        // Admin and Property Managers can view all
        if ($user->role_id === 'Admin' || $user->role_id === 'Property Manager') {
            return true;
        }

        if ($user->role_id === 'Contractor') {
            // Contractors can only view requests assigned to them
            return $maintenanceRequest->assigned_to == $user->id;
        }
        // Tenants can only view their own requests
        return $user->role_id === 'Tenant' && $maintenanceRequest->tenant_id == $user->id;
    }

    public function create(User $user)
    {
        // Only Tenants can create maintenance requests
        if ($user->role_id === 'Tenant') {
            return true;
        }
    }

    public function update(User $user, MaintenanceRequest $maintenanceRequest)
    {
        // Admin and Property Managers can update anything
        if ($user->role_id === 'Admin' || $user->role_id === 'Property Manager') {
            return true;
        }

        if ($user->role_id === 'Contractor') {
            // Contractors can only update requests assigned to them and in IN_PROGRESS status
            return $maintenanceRequest->assigned_to == $user->id
                && $maintenanceRequest->status === 'IN_PROGRESS';
        }
        
        // Tenants can only update their own requests in REPORTED status
        return $user->role_id === 'Tenant'
            && $maintenanceRequest->tenant_id == $user->id
            && $maintenanceRequest->status === 'REPORTED';
    }

    public function delete(User $user, MaintenanceRequest $maintenanceRequest)
    {
        // Admin can delete anything
        if ($user->role_id === 'Admin') {
            return true;
        }

        // Property Managers and Tenants can only delete in certain statuses
        $allowedStatuses = ['REPORTED', 'TRIAGED'];

        if ($user->role_id === 'Property Manager') {
            return in_array($maintenanceRequest->status, $allowedStatuses);
        }

        if ($user->role_id === 'Tenant') {
            return $maintenanceRequest->tenant_id == $user->id
                && in_array($maintenanceRequest->status, $allowedStatuses);
        }

        return false;
    }

    public function restore(User $user, MaintenanceRequest $maintenanceRequest)
    {
        return $user->role_id === 'Admin';
    }

    public function forceDelete(User $user, MaintenanceRequest $maintenanceRequest)
    {
        return $user->role_id === 'Admin';
    }
}