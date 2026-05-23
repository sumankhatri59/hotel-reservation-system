<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    protected $fillable = [
    'customer_id',
    'room_id',
    'check_in_date',
    'check_out_date',
    'total_nights',
    'total_price',
    'status',
    'special_request',
    'payment_method',
    'payment_status',
    'amount_paid',
];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function room()
    {
        return $this->belongsTo(Room::class);
    }
}