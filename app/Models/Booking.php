<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'user_id',
        'playstation_id',
        'booking_date',
        'start_time',
        'end_time',
        'total_price',
        'status'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function playstation()
    {
        return $this->belongsTo(Playstation::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }
}