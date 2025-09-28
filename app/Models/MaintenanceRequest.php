<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use MongoDB\Laravel\Eloquent\Model;

class MaintenanceRequest extends Model
{
    use HasFactory;

    protected $connection = 'mongodb';

    protected $fillable = [
        'tenant_id',
        'property_id',
        'unit_id',
        'asset_id',
        'title',
        'description',
        'category',
        'sla_hours',
        'reported_at',
        'triaged_by',
        'triaged_at',
        'approved_quote_id',
        'closed_at',
        'priority',
        'status',
        'assigned_to',
    ];

    protected $casts = [
        'reported_at' => 'datetime',
        'triaged_at' => 'datetime',
        'closed_at' => 'datetime',
    ];

    public function canBeDeleted()
    {
        return in_array($this->status, ['REPORTED', 'TRIAGED']);
    }

    public function assignedTo()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function tenant()
    {
        return $this->belongsTo(User::class, 'tenant_id');
    }

    public function property()
    {
        return $this->belongsTo(Property::class);
    }

    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }

    public function asset()
    {
        return $this->belongsTo(Asset::class);
    }

    public function triagedBy()
    {
        return $this->belongsTo(User::class, 'triaged_by');
    }

    public function attachments()
    {
        return $this->hasMany(RequestAttachment::class, 'request_id');
    }

    public function scopeReported($query)
    {
        return $query->where('status', 'REPORTED');
    }

    public function scopeTriaged($query)
    {
        return $query->where('status', 'TRIAGED');
    }

    public function scopeInProgress($query)
    {
        return $query->where('status', 'IN_PROGRESS');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'COMPLETED');
    }

    public function scopeClosed($query)
    {
        return $query->where('status', 'CLOSED');
    }

    public function scopePriority($query, $priority)
    {
        return $query->where('priority', $priority);
    }

    public function scopeHighPriority($query)
    {
        return $query->where('priority', 'P1');
    }

    public function scopeOverdue($query)
    {
        return $query->where('reported_at', '<', now()->subHours($this->sla_hours))
                    ->whereNotIn('status', ['COMPLETED', 'CLOSED']);
    }

    public function isOverdue()
    {
        if (in_array($this->status, ['COMPLETED', 'CLOSED'])) {
            return false;
        }

        return $this->reported_at->addHours($this->sla_hours)->isPast();
    }

    public function getDaysOpenAttribute()
    {
        return $this->reported_at->diffInDays(now());
    }

    public function canBeTriaged()
    {
        return $this->status === 'REPORTED';
    }

    public function canBeClosed()
    {
        return in_array($this->status, ['COMPLETED', 'APPROVED']);
    }

    public function markAsTriaged($userId)
    {
        $this->update([
            'status' => 'TRIAGED',
            'triaged_by' => $userId,
            'triaged_at' => now(),
        ]);
    }

    public function markAsCompleted()
    {
        $this->update([
            'status' => 'COMPLETED',
            'closed_at' => now(),
        ]);
    }

    public function markAsClosed()
    {
        $this->update([
            'status' => 'CLOSED',
            'closed_at' => now(),
        ]);
    }
}