<?php

namespace App\Models;

use App\Traits\BelongsToTenant;
use App\Traits\HasAuditFields;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use HasFactory, SoftDeletes, BelongsToTenant, HasAuditFields;

    protected $fillable = [
        'tenant_id',
        'order_number',
        'customer_id',
        'shipper_id',
        'status',
        'subtotal',
        'shipping_fee',
        'discount',
        'total',
        'shipping_address',
        'shipping_district',
        'shipping_city',
        'notes',
        'confirmed_at',
        'shipped_at',
        'delivered_at',
        'metadata',
    ];

    protected $casts = [
        'metadata' => 'array',
        'subtotal' => 'decimal:2',
        'shipping_fee' => 'decimal:2',
        'discount' => 'decimal:2',
        'total' => 'decimal:2',
        'confirmed_at' => 'datetime',
        'shipped_at' => 'datetime',
        'delivered_at' => 'datetime',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function shipper(): BelongsTo
    {
        return $this->belongsTo(Shipper::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function scopeByStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeDelivered($query)
    {
        return $query->where('status', 'delivered');
    }

    public function getFullShippingAddressAttribute(): string
    {
        $parts = array_filter([
            $this->shipping_address,
            $this->shipping_district,
            $this->shipping_city,
        ]);

        return implode(', ', $parts);
    }

    public function calculateTotal(): float
    {
        return $this->subtotal + $this->shipping_fee - $this->discount;
    }
}

