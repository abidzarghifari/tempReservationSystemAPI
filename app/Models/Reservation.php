<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Reservation extends Model
{
    protected $fillable = ['guest_id','room_id','payment_methode','total_payment','payment_status','special_request',
    'reservation_date','checkin_date','checkout_date','invoice_code','status', 'expired_at', 'snap_token', 'payment_url', 'payment_channel', 'paid_at', 'is_checked_in', 'is_completed' ];
 
    public function guest(): BelongsTo
    {
        return $this->belongsTo(Guest::class, 'guest_id');
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class, 'room_id');
    }
}
