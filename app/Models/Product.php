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

class Product extends Model
{
    use HasFactory, SoftDeletes, BelongsToTenant, HasAuditFields;

    protected $fillable = [
        'tenant_id',
        'sku',
        'name',
        'description',
        'image_id',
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

    // Main product image relationship
    public function imageFile(): BelongsTo
    {
        return $this->belongsTo(File::class, 'image_id');
    }

    // All files attached to this product (gallery)
    public function files(): MorphMany
    {
        return $this->morphMany(File::class, 'fileable');
    }

    // Get product image URL (from File model or fallback to placeholder)
    public function getImageUrlAttribute(): string
    {
        if ($this->imageFile) {
            return $this->imageFile->url;
        }

        // Fallback to placeholder
        return 'https://via.placeholder.com/200x200?text=' . urlencode($this->name);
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

