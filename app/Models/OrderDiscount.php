<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class OrderDiscount extends Pivot
{
    protected $table = 'order_discount';

    protected $fillable = ['order_id', 'discount_id', 'discounted_amount'];
}
