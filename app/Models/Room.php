<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Room extends Model
{
    protected $fillable = ['name','type_id', 'number','is_fill'];

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }

    public function Roomtype(): BelongsTo
    {
        return $this->belongsTo(RoomType::class,'type_id');
    }
}
