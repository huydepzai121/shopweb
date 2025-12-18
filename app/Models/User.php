<?php

namespace App\Models;

use App\Traits\HasAuditFields;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes, HasRoles, HasAuditFields;

    protected $fillable = [
        'tenant_id',
        'name',
        'email',
        'password',
        'phone',
        'address',
        'avatar',
        'avatar_id',
        'role',
        'is_active',
        'last_login_at',
        'locale',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_login_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function shipper(): HasMany
    {
        return $this->hasMany(Shipper::class);
    }

    public function auditLogs(): HasMany
    {
        return $this->hasMany(AuditLog::class);
    }

    public function createdRecords(): HasMany
    {
        return $this->hasMany(User::class, 'created_by');
    }

    public function updatedRecords(): HasMany
    {
        return $this->hasMany(User::class, 'updated_by');
    }

    // Avatar relationship
    public function avatarFile(): BelongsTo
    {
        return $this->belongsTo(File::class, 'avatar_id');
    }

    // All files attached to this user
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
        return 'https://api.dicebear.com/7.x/avataaars/svg?seed=' . urlencode($this->email);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeForTenant($query, string $tenantId)
    {
        return $query->where('tenant_id', $tenantId);
    }

    public function isActive(): bool
    {
        return $this->is_active === true;
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isManager(): bool
    {
        return $this->role === 'manager';
    }

    public function isStaff(): bool
    {
        return $this->role === 'staff';
    }
}
