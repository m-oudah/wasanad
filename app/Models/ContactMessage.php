<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    protected $fillable = [
        'ticket_number',
        'name',
        'email',
        'phone',
        'inquiry_type',
        'order_number',
        'subject',
        'message',
        'status',
    ];

    public static function generateTicketNumber(): string
    {
        return 'TKT-' . now()->format('Ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(2)), 0, 4));
    }
}
