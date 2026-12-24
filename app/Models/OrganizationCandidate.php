<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrganizationCandidate extends Model
{
    protected $fillable = [
        'organization_id',
        'governorate_id',
        'city_id',
        'full_name_encrypted',
        'phone_encrypted',
        'phone_hash',
        'address_encrypted',
        'family_size',
        'proposed_item_id',
        'vulnerability_note',
        'status',
        'reviewed_at',
    ];

    protected $hidden = [
        'full_name_encrypted',
        'phone_encrypted',
        'address_encrypted',
        'phone_hash',
    ];

    protected $casts = [
        'full_name_encrypted' => 'encrypted',
        'phone_encrypted' => 'encrypted',
        'address_encrypted' => 'encrypted',
        'family_size' => 'integer',
        'reviewed_at' => 'datetime',
    ];

    public function organization(): BelongsTo
    {
        return $this->belongsTo(User::class, 'organization_id');
    }

    public function governorate(): BelongsTo
    {
        return $this->belongsTo(Governorate::class);
    }

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }

    public function proposedItem(): BelongsTo
    {
        return $this->belongsTo(Item::class, 'proposed_item_id');
    }
}
