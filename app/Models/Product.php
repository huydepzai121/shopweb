<?php

namespace App\Models;

use App\Traits\BelongsToTenant;
use App\Traits\HasAuditFields;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use SoftDeletes, BelongsToTenant, HasAuditFields;

    protected $fillable = [
        'tenant_id',
        'sku',
        'name',
        'description',
        'price',
        'cost',
        'quantity',
        'unit',
        'category',
        'image',
        'is_active',
        'metadata',
    ];

    protected $casts = [
        'metadata' => 'array',
        'price' => 'decimal:2',
        'cost' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeInStock($query)
    {
        return $query->where('quantity', '>', 0);
    }

    public function scopeByCategory($query, string $category)
    {
        return $query->where('category', $category);
    }

    public function getProfitMarginAttribute(): float
    {
        if ($this->cost <= 0) {
            return 100;
        }

        return round((($this->price - $this->cost) / $this->cost) * 100, 2);
    }
}

