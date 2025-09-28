<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use MongoDB\Laravel\Eloquent\Model;

class Asset extends Model
{
    use HasFactory;

    protected $connection = 'mongodb';

    protected $fillable = [
        'property_id',
        'unit_id',
        'name',
        'category',
        'serial_no',
        'status',
    ];

    public function property()
    {
        return $this->belongsTo(Property::class);
    }

    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }

    public function maintenanceRequests()
    {
        return $this->hasMany(MaintenanceRequest::class);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'ACTIVE');
    }

    public function scopeRetired($query)
    {
        return $query->where('status', 'RETIRED');
    }

    public function scopeOfCategory($query, $category)
    {
        return $query->where('category', $category);
    }

    public function isActive()
    {
        return $this->status === 'ACTIVE';
    }

    public function isRetired()
    {
        return $this->status === 'RETIRED';
    }
}