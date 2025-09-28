<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use MongoDB\Laravel\Eloquent\Model;

class RequestAttachment extends Model
{
    use HasFactory;

    protected $connection = 'mongodb';

    protected $fillable = [
        'request_id',
        'uploader_id',
        'file_url',
        'mime_type',
        'size_bytes',
        'malware_clean',
        'uploaded_at',
    ];

    protected $casts = [
        'uploaded_at' => 'datetime',
        'malware_clean' => 'boolean',
        'size_bytes' => 'integer',
    ];

    public function maintenanceRequest()
    {
        return $this->belongsTo(MaintenanceRequest::class, 'request_id');
    }

    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploader_id');
    }

    public function scopeCleaned($query)
    {
        return $query->where('malware_clean', true);
    }

    public function scopeUncleaned($query)
    {
        return $query->where('malware_clean', false);
    }

    public function scopeImages($query)
    {
        return $query->where('mime_type', 'like', 'image/%');
    }

    public function scopeDocuments($query)
    {
        return $query->where('mime_type', 'like', 'application/%');
    }

    public function getFileSizeAttribute()
    {
        $bytes = $this->size_bytes;
        $units = ['B', 'KB', 'MB', 'GB'];

        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }

        return round($bytes, 2) . ' ' . $units[$i];
    }

    public function isImage()
    {
        return str_starts_with($this->mime_type, 'image/');
    }

    public function isDocument()
    {
        return str_starts_with($this->mime_type, 'application/');
    }
}