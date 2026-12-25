<?php

namespace App\Models;

use App\Models\Concerns\HasBilingualAttributes;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Item extends Model
{
    use HasBilingualAttributes;

    protected $fillable = [
        'category_id',
        'slug',
        'type',
        'name_ar',
        'name_en',
        'unit_size_ar',
        'unit_size_en',
        'short_desc_ar',
        'short_desc_en',
        'description_ar',
        'description_en',
        'price_usd',
        'image_path',
        'image_alt_ar',
        'image_alt_en',
        'orders_count',
        'show_orders_count',
        'is_featured',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'price_usd' => 'decimal:2',
        'orders_count' => 'integer',
        'show_orders_count' => 'boolean',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function basketItems(): HasMany
    {
        return $this->hasMany(BasketItem::class, 'basket_id')->orderBy('sort_order');
    }

    public function governorateStocks(): HasMany
    {
        return $this->hasMany(ItemGovernorateStock::class);
    }

    public function stockForGovernorate(?int $governorateId): ?ItemGovernorateStock
    {
        if (!$governorateId) {
            return null;
        }

        if ($this->relationLoaded('governorateStocks')) {
            return $this->governorateStocks->firstWhere('governorate_id', $governorateId);
        }

        return $this->governorateStocks()->where('governorate_id', $governorateId)->first();
    }

    public function aggregateAvailability(?int $governorateId = null): string
    {
        if ($governorateId) {
            $stock = $this->stockForGovernorate($governorateId);
            return $stock ? $stock->availability_status : 'out_of_stock';
        }

        $stocks = $this->relationLoaded('governorateStocks')
            ? $this->governorateStocks
            : $this->governorateStocks()->get();

        if ($stocks->contains('availability_status', 'available')) {
            return 'available';
        }
        if ($stocks->contains('availability_status', 'limited')) {
            return 'limited';
        }

        return 'out_of_stock';
    }

    public function effectivePriceUsd(?int $governorateId = null): float
    {
        if ($governorateId) {
            $stock = $this->stockForGovernorate($governorateId);
            if ($stock && $stock->price_override_usd !== null) {
                return (float) $stock->price_override_usd;
            }
        }

        return (float) $this->price_usd;
    }

    public function imageUrl(): string
    {
        if ($this->image_path && file_exists(public_path($this->image_path))) {
            return asset($this->image_path);
        }

        return asset('images/fallback-basket.svg');
    }
}
