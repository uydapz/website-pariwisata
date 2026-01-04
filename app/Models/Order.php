<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'package_id',
        'booking_date',
        'total_person',
        'total_price',
        'status',
    ];

    // Relasi: Order dimiliki oleh User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi: Order milik satu Package
    public function package()
    {
        return $this->belongsTo(Package::class);
    }

    // Relasi: Order punya satu Ticket
    public function ticket()
    {
        return $this->hasOne(Ticket::class);
    }

    // Relasi: Order punya satu Payment
    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    // Relasi: Order bisa punya banyak Discount (many-to-many)
    public function discounts()
    {
        return $this->belongsToMany(Discount::class, 'order_discount')
            ->withPivot('discounted_amount')
            ->withTimestamps();
    }
}
