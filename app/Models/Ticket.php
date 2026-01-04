<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    protected $fillable = ['order_id', 'ticket_code', 'quantity', 'valid_until'];

    public function order() {
        return $this->belongsTo(Order::class);
    }
}

