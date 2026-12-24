<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ExcelImport extends Model
{
    protected $fillable = [
        'organization_id',
        'organization_batch_id',
        'original_filename',
        'stored_path',
        'status',
        'total_rows',
        'valid_rows',
        'invalid_rows',
        'errors_json',
        'processed_at',
    ];

    protected $casts = [
        'errors_json' => 'array',
        'processed_at' => 'datetime',
    ];

    public function organization(): BelongsTo
    {
        return $this->belongsTo(User::class, 'organization_id');
    }

    public function batch(): BelongsTo
    {
        return $this->belongsTo(OrganizationBatch::class, 'organization_batch_id');
    }
}
