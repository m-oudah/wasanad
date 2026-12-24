<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ItemGovernorateStock extends Model
{
    protected $fillable = [
        'item_id',
        'governorate_id',
        'stock_quantity',
        'low_stock_threshold',
        'availability_status',
        'price_override_usd',
    ];

    protected $casts = [
        'stock_quantity' => 'integer',
        'low_stock_threshold' => 'integer',
        'price_override_usd' => 'decimal:2',
    ];

    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class);
    }

    public function governorate(): BelongsTo
    {
        return $this->belongsTo(Governorate::class);
    }

    public function syncAvailabilityStatus(): void
    {
        if ($this->stock_quantity <= 0) {
            $this->availability_status = 'out_of_stock';
        } elseif ($this->stock_quantity <= $this->low_stock_threshold) {
            $this->availability_status = 'limited';
        } else {
            $this->availability_status = 'available';
        }
    }
}
