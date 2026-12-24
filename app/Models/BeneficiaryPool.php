<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BeneficiaryPool extends Model
{
    protected $table = 'beneficiary_pool';

    protected $fillable = [
        'code',
        'governorate_id',
        'city_id',
        'full_name_encrypted',
        'phone_encrypted',
        'phone_hash',
        'national_id_encrypted',
        'address_encrypted',
        'family_size',
        'priority_score',
        'last_served_at',
        'cooldown_days',
        'is_verified',
        'is_active',
        'notes',
    ];

    protected $hidden = [
        'full_name_encrypted',
        'phone_encrypted',
        'national_id_encrypted',
        'address_encrypted',
        'phone_hash',
    ];

    protected $casts = [
        'full_name_encrypted' => 'encrypted',
        'phone_encrypted' => 'encrypted',
        'national_id_encrypted' => 'encrypted',
        'address_encrypted' => 'encrypted',
        'last_served_at' => 'datetime',
        'is_verified' => 'boolean',
        'is_active' => 'boolean',
        'family_size' => 'integer',
        'priority_score' => 'integer',
        'cooldown_days' => 'integer',
    ];

    public function governorate(): BelongsTo
    {
        return $this->belongsTo(Governorate::class);
    }

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'beneficiary_pool_id');
    }

    public function scopeEligibleForGovernorate(Builder $query, int $governorateId): Builder
    {
        return $query
            ->where('governorate_id', $governorateId)
            ->where('is_verified', true)
            ->where('is_active', true)
            ->where(function (Builder $q) {
                $q->whereNull('last_served_at')
                    ->orWhereRaw('DATE_ADD(last_served_at, INTERVAL cooldown_days DAY) <= ?', [now()]);
            })
            ->orderByDesc('priority_score')
            ->orderByRaw('last_served_at IS NOT NULL, last_served_at ASC');
    }

    public function isInCooldown(): bool
    {
        if (!$this->last_served_at) {
            return false;
        }

        return $this->last_served_at->copy()->addDays($this->cooldown_days)->isFuture();
    }

    public static function hashPhone(string $normalizedPhone): string
    {
        return hash_hmac('sha256', $normalizedPhone, (string) config('app.key'));
    }
}
