<?php

namespace App\Models;

use App\Traits\BelongsToTenant;
use App\Traits\HasAuditFields;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Customer extends Model
{
    use HasFactory, SoftDeletes, BelongsToTenant, HasAuditFields;

    protected $fillable = [
        'tenant_id',
        'code',
        'name',
        'phone',
        'email',
        'address',
        'district',
        'city',
        'type',
        'tax_code',
        'total_spent',
        'total_orders',
        'metadata',
    ];

    protected $casts = [
        'metadata' => 'array',
        'total_spent' => 'decimal:2',
    ];

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function scopeIndividual($query)
    {
        return $query->where('type', 'individual');
    }

    public function scopeCompany($query)
    {
        return $query->where('type', 'company');
    }

    public function getFullAddressAttribute(): string
    {
        $parts = array_filter([$this->address, $this->district, $this->city]);

        return implode(', ', $parts);
    }
}

