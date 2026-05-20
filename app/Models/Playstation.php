<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Playstation extends Model
{
    protected $fillable = [
        'name',
        'type',
        'price_per_hour',
        'status',
        'room_category',
        'image',
        'specs',
        'services',
        ];
        
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}