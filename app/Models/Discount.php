<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Discount extends Model
{
    protected $fillable = ['code', 'type', 'value', 'valid_from', 'valid_until'];

    public function orders()
    {
        return $this->belongsToMany(Order::class, 'order_discount')
            ->withPivot('discounted_amount')
            ->withTimestamps();
    }
}
