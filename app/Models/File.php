<?php

namespace App\Models;

use App\Models\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class File extends Model
{
    use SoftDeletes, BelongsToTenant;

    protected $fillable = [
        'tenant_id',
        'name',
        'original_name',
        'path',
        'disk',
        'size',
        'mime_type',
        'collection',
        'fileable_type',
        'fileable_id',
        'created_by',
        'deleted_by',
    ];

    protected $casts = [
        'size' => 'integer',
    ];

    // Polymorphic relationship - file can belong to any model
    public function fileable(): MorphTo
    {
        return $this->morphTo();
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function deletedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'deleted_by');
    }

    // Get full URL to the file
    public function getUrlAttribute(): string
    {
        return Storage::disk($this->disk)->url($this->path);
    }

    // Get human-readable file size
    public function getHumanSizeAttribute(): string
    {
        $bytes = $this->size;
        $units = ['B', 'KB', 'MB', 'GB'];
        $index = 0;

        while ($bytes >= 1024 && $index < count($units) - 1) {
            $bytes /= 1024;
            $index++;
        }

        return round($bytes, 2) . ' ' . $units[$index];
    }

    // Check if file is an image
    public function getIsImageAttribute(): bool
    {
        return str_starts_with($this->mime_type, 'image/');
    }

    // Get file extension
    public function getExtensionAttribute(): string
    {
        return pathinfo($this->name, PATHINFO_EXTENSION);
    }

    // Delete file from storage when model is force deleted
    protected static function booted(): void
    {
        static::forceDeleting(function (File $file) {
            Storage::disk($file->disk)->delete($file->path);
        });
    }

    // Scope to filter by collection
    public function scopeCollection($query, string $collection)
    {
        return $query->where('collection', $collection);
    }

    // Scope to filter by mime type
    public function scopeImages($query)
    {
        return $query->where('mime_type', 'like', 'image/%');
    }
}

