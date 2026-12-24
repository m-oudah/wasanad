<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderPackaging extends Model
{
    protected $table = 'order_packaging';

    protected $fillable = [
        'order_id',
        'packaging_type_id',
        'packaging_name_ar_snapshot',
        'packaging_name_en_snapshot',
        'price_usd_snapshot',
        'gift_card_message',
        'hide_sender',
    ];

    protected $casts = [
        'price_usd_snapshot' => 'decimal:2',
        'hide_sender' => 'boolean',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function packagingType(): BelongsTo
    {
        return $this->belongsTo(PackagingType::class);
    }
}
