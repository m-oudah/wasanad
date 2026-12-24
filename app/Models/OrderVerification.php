<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderVerification extends Model
{
    protected $fillable = [
        'order_id',
        'otp_hash',
        'otp_sent_at',
        'otp_expires_at',
        'attempts_count',
        'locked_until',
        'verified_at',
        'verified_by_distributor_id',
        'verification_method',
        'exception_reason',
        'exception_approved_by_id',
        'sms_provider_message_id',
    ];

    /**
     * Security guarantee: otp_hash must NEVER be exposed in arrays, JSON, or Livewire state.
     */
    protected $hidden = [
        'otp_hash',
    ];

    protected $casts = [
        'otp_sent_at' => 'datetime',
        'otp_expires_at' => 'datetime',
        'locked_until' => 'datetime',
        'verified_at' => 'datetime',
        'attempts_count' => 'integer',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function verifiedByDistributor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by_distributor_id');
    }

    public function exceptionApprovedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'exception_approved_by_id');
    }

    public function isVerified(): bool
    {
        return $this->verified_at !== null;
    }

    public function isLocked(): bool
    {
        return $this->locked_until !== null && $this->locked_until->isFuture();
    }
}
