<?php

namespace App\Models;

use App\Traits\BelongsToTenant;
use App\Traits\HasAuditFields;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Shipper extends Model
{
    use HasFactory, SoftDeletes, BelongsToTenant, HasAuditFields;

    protected $fillable = [
        'tenant_id',
        'user_id',
        'code',
        'name',
        'phone',
        'avatar_id',
        'email',
        'address',
        'license_plate',
        'vehicle_type',
        'status',
        'rating',
        'total_orders',
        'working_areas',
        'metadata',
    ];

    protected $casts = [
        'working_areas' => 'array',
        'metadata' => 'array',
        'rating' => 'decimal:2',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    // Avatar relationship
    public function avatarFile(): BelongsTo
    {
        return $this->belongsTo(File::class, 'avatar_id');
    }

    // All files attached to this shipper
    public function files(): MorphMany
    {
        return $this->morphMany(File::class, 'fileable');
    }

    // Get avatar URL (from File model or fallback to DiceBear)
    public function getAvatarUrlAttribute(): string
    {
        if ($this->avatarFile) {
            return $this->avatarFile->url;
        }

        // Fallback to DiceBear avatar
        return 'https://api.dicebear.com/7.x/avataaars/svg?seed=' . urlencode($this->code ?? $this->name);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeAvailable($query)
    {
        return $query->whereIn('status', ['active']);
    }

    public function scopeByStatus($query, string $status)
    {
        return $query->where('status', $status);
    }
}

