<?php

namespace App\Models;

use App\Models\Concerns\HasBilingualAttributes;
use Illuminate\Database\Eloquent\Model;

class SmsTemplate extends Model
{
    use HasBilingualAttributes;

    protected $fillable = [
        'code',
        'name_ar',
        'name_en',
        'body_ar',
        'body_en',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}
