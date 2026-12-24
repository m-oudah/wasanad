<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    protected $fillable = [
        'order_number',
        'donor_id',
        'organization_batch_id',
        'distributor_id',
        'order_type',
        'fulfillment_mode',
        'beneficiary_pool_id',
        'governorate_id',
        'city_id',
        'pickup_point_id',
        'recipient_name_encrypted',
        'recipient_phone_encrypted',
        'recipient_address_encrypted',
        'donor_name',
        'donor_email',
        'hide_sender',
        'gift_message',
        'currency',
        'fx_rate_snapshot',
        'subtotal_usd',
        'packaging_fee_usd',
        'delivery_fee_usd',
        'total_usd',
        'total_charged',
        'payment_gateway',
        'payment_reference',
        'payment_status',
        'paid_at',
        'refunded_at',
        'orders_counted_at',
        'delivery_status',
        'delivered_at',
    ];

    protected $hidden = [
        'recipient_name_encrypted',
        'recipient_phone_encrypted',
        'recipient_address_encrypted',
    ];

    protected $casts = [
        'recipient_name_encrypted' => 'encrypted',
        'recipient_phone_encrypted' => 'encrypted',
        'recipient_address_encrypted' => 'encrypted',
        'hide_sender' => 'boolean',
        'fx_rate_snapshot' => 'decimal:6',
        'subtotal_usd' => 'decimal:2',
        'packaging_fee_usd' => 'decimal:2',
        'delivery_fee_usd' => 'decimal:2',
        'total_usd' => 'decimal:2',
        'total_charged' => 'decimal:2',
        'paid_at' => 'datetime',
        'refunded_at' => 'datetime',
        'orders_counted_at' => 'datetime',
        'delivered_at' => 'datetime',
    ];

    public function donor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'donor_id');
    }

    public function distributor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'distributor_id');
    }

    public function batch(): BelongsTo
    {
        return $this->belongsTo(OrganizationBatch::class, 'organization_batch_id');
    }

    public function beneficiary(): BelongsTo
    {
        return $this->belongsTo(BeneficiaryPool::class, 'beneficiary_pool_id');
    }

    public function governorate(): BelongsTo
    {
        return $this->belongsTo(Governorate::class);
    }

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }

    public function pickupPoint(): BelongsTo
    {
        return $this->belongsTo(PickupPoint::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function packaging(): HasOne
    {
        return $this->hasOne(OrderPackaging::class);
    }

    public function verification(): HasOne
    {
        return $this->hasOne(OrderVerification::class);
    }

    public function isBlindPool(): bool
    {
        return $this->fulfillment_mode === 'blind_pool';
    }

    public function resolveRecipientPhoneForSms(): ?string
    {
        if ($this->isBlindPool()) {
            return $this->beneficiary?->phone_encrypted;
        }

        return $this->recipient_phone_encrypted;
    }

    /**
     * Privacy-safe recipient label for donor views (never exposes blind pool PII).
     */
    public function donorSafeRecipientLabel(): string
    {
        if ($this->isBlindPool()) {
            return app()->getLocale() === 'ar'
                ? 'أسرة موثقة (محمية الخصوصية — ' . ($this->beneficiary?->code ?? 'أهل وسند') . ')'
                : 'Verified Family (Privacy Protected — ' . ($this->beneficiary?->code ?? 'Wa Sanad') . ')';
        }

        return (string) $this->recipient_name_encrypted;
    }

    public static function generateOrderNumber(): string
    {
        return 'WS-' . now()->format('Ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 6));
    }
}
