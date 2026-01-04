<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    protected $fillable = ['title', 'destination_id', 'details', 'price'];

    public function destination() {
        return $this->belongsTo(Destination::class);
    }

    public function orders() {
        return $this->hasMany(Order::class);
    }

    public function itineraries() {
        return $this->hasMany(Itinerary::class);
    }
}

