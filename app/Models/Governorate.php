<?php

namespace App\Models;

use App\Models\Concerns\HasBilingualAttributes;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Governorate extends Model
{
    use HasBilingualAttributes;

    protected $fillable = [
        'code',
        'name_ar',
        'name_en',
        'base_delivery_fee_usd',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'base_delivery_fee_usd' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function cities(): HasMany
    {
        return $this->hasMany(City::class);
    }

    public function stocks(): HasMany
    {
        return $this->hasMany(ItemGovernorateStock::class);
    }

    public function beneficiaries(): HasMany
    {
        return $this->hasMany(BeneficiaryPool::class);
    }
}
