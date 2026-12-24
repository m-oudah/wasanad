<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id',
        'item_id',
        'item_name_ar_snapshot',
        'item_name_en_snapshot',
        'unit_price_usd_snapshot',
        'quantity',
        'line_total_usd_snapshot',
        'custom_components_json',
    ];

    protected $casts = [
        'unit_price_usd_snapshot' => 'decimal:2',
        'quantity' => 'integer',
        'line_total_usd_snapshot' => 'decimal:2',
        'custom_components_json' => 'array',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class);
    }

    public function localizedSnapshotName(): string
    {
        return app()->getLocale() === 'ar'
            ? $this->item_name_ar_snapshot
            : $this->item_name_en_snapshot;
    }
}
