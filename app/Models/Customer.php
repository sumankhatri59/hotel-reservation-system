<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $fillable = [
        'full_name',
        'email',
        'phone',
        'address',
        'id_type',
        'license_state',
        'license_number',
        'card_number',
        'passport_number',
    ];
   public function reservations()
{
    return $this->hasMany(Reservation::class);
} 
}