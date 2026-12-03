<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Table extends Model
{
    protected $fillable = ['number', 'seats', 'location'];

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}