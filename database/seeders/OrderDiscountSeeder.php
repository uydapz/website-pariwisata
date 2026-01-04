<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Order;
use App\Models\Discount;

class OrderDiscountSeeder extends Seeder
{
    public function run(): void
    {
        $discount = Discount::first();

        foreach (Order::all() as $order) {
            $order->discounts()->attach($discount->id, [
                'discounted_amount' => 64993.80,
            ]);
        }
    }
}
