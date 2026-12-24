<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    public const ROLE_CUSTOMER = 'customer';         // زبون / مشتري (اختياري لحفظ المشتريات)
    public const ROLE_ORGANIZATION = 'organization'; // المؤسسة أو المبادر
    public const ROLE_DISTRIBUTOR = 'distributor';
    public const ROLE_ADMIN = 'admin';

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'organization_name',
        'governorate_id',
        'locale',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'is_active' => 'boolean',
    ];

    public function governorate(): BelongsTo
    {
        return $this->belongsTo(Governorate::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'donor_id');
    }

    public function assignedDeliveries(): HasMany
    {
        return $this->hasMany(Order::class, 'distributor_id');
    }

    public function organizationBatches(): HasMany
    {
        return $this->hasMany(OrganizationBatch::class, 'organization_id');
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isOrganization(): bool
    {
        return $this->role === self::ROLE_ORGANIZATION;
    }

    public function isDistributor(): bool
    {
        return $this->role === self::ROLE_DISTRIBUTOR;
    }

    public function isCustomer(): bool
    {
        return $this->role === self::ROLE_CUSTOMER;
    }
}
