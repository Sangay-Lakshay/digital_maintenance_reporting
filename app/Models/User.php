<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Auth\Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Contracts\Auth\Authenticatable as AuthenticatableContract;
use MongoDB\Laravel\Eloquent\Model;

class User extends Model implements AuthenticatableContract
{
    use Authenticatable, HasApiTokens, HasFactory, Notifiable;

    protected $connection = 'mongodb';

    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'status',
        'role_id'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function maintenanceRequests()
    {
        return $this->hasMany(MaintenanceRequest::class, 'tenant_id');
    }

    public function triagedRequests()
    {
        return $this->hasMany(MaintenanceRequest::class, 'triaged_by');
    }

    public function attachments()
    {
        return $this->hasMany(RequestAttachment::class, 'uploader_id');
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'ACTIVE');
    }

    public function scopeDisabled($query)
    {
        return $query->where('status', 'DISABLED');
    }

    public function hasRole($roleName)
    {
        return $this->role()->where('name', $roleName)->exists();
    }

    public function isAdmin()
    {
        return $this->hasRole('Admin');
    }

    public function isTenant()
    {
        return $this->hasRole('Tenant');
    }

    public function isPropertyManager()
    {
        return $this->hasRole('Property Manager');
    }

    public function isMaintenanceTechnician()
    {
        return $this->hasRole('Maintenance Technician');
    }
}