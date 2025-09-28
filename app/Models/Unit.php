<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use MongoDB\Laravel\Eloquent\Model;

class Unit extends Model
{
    use HasFactory;

    protected $connection = 'mongodb';

    protected $fillable = [
        'property_id',
        'unit_code',
        'level',
    ];

    public function property()
    {
        return $this->belongsTo(Property::class);
    }

    public function assets()
    {
        return $this->hasMany(Asset::class);
    }

    public function maintenanceRequests()
    {
        return $this->hasMany(MaintenanceRequest::class);
    }

    public function scopeOfProperty($query, $propertyId)
    {
        return $query->where('property_id', $propertyId);
    }

    public function getFullUnitCodeAttribute()
    {
        return $this->property->name . ' - ' . $this->unit_code;
    }
}