<?php

namespace App\Models;

use App\Models\Concerns\HasBilingualAttributes;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PickupPoint extends Model
{
    use HasBilingualAttributes;

    protected $fillable = [
        'city_id',
        'name_ar',
        'name_en',
        'address_ar',
        'address_en',
        'delivery_fee_override_usd',
        'is_active',
    ];

    protected $casts = [
        'delivery_fee_override_usd' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }
}
