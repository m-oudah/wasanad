<?php

namespace App\Models;

use App\Models\Concerns\HasBilingualAttributes;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BasketItem extends Model
{
    use HasBilingualAttributes;

    protected $fillable = [
        'basket_id',
        'component_item_id',
        'label_ar',
        'label_en',
        'quantity_label_ar',
        'quantity_label_en',
        'sort_order',
    ];

    public function basket(): BelongsTo
    {
        return $this->belongsTo(Item::class, 'basket_id');
    }

    public function componentItem(): BelongsTo
    {
        return $this->belongsTo(Item::class, 'component_item_id');
    }
}
