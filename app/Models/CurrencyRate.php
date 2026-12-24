<?php

namespace App\Models;

use App\Models\Concerns\HasBilingualAttributes;
use Illuminate\Database\Eloquent\Model;

class CurrencyRate extends Model
{
    use HasBilingualAttributes;

    protected $fillable = [
        'code',
        'symbol',
        'name_ar',
        'name_en',
        'rate_from_usd',
        'is_active',
    ];

    protected $casts = [
        'rate_from_usd' => 'decimal:6',
        'is_active' => 'boolean',
    ];
}
