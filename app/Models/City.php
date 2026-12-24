<?php

namespace App\Models;

use App\Models\Concerns\HasBilingualAttributes;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class City extends Model
{
    use HasBilingualAttributes;

    protected $fillable = [
        'governorate_id',
        'name_ar',
        'name_en',
        'delivery_fee_override_usd',
        'is_active',
    ];

    protected $casts = [
        'delivery_fee_override_usd' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function governorate(): BelongsTo
    {
        return $this->belongsTo(Governorate::class);
    }

    public function pickupPoints(): HasMany
    {
        return $this->hasMany(PickupPoint::class);
    }
}
