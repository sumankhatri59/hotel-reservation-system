<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    protected $fillable = [
        'room_number',
        'room_type',
        'price_per_night',
        'capacity',
        'status',
        'description',
        'image_path',
    ];
 public function reservations()
{
    return $this->hasMany(Reservation::class);
}   
}