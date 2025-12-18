<?php

namespace App\Models;

use App\Traits\BelongsToTenant;
use App\Traits\HasAuditFields;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Shipper extends Model
{
    use SoftDeletes, BelongsToTenant, HasAuditFields;

    protected $fillable = [
        'tenant_id',
        'user_id',
        'code',
        'name',
        'phone',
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

