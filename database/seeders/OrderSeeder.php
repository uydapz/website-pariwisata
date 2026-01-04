<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Order;
use App\Models\User;
use App\Models\Package;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        foreach (Package::all() as $pkg) {
            Order::create([
                'user_id' => User::inRandomOrder()->first()->id,
                'package_id' => $pkg->id,
                'booking_date' => now(),
                'total_person' => rand(1, 5),
                'total_price' => $pkg->price * rand(1, 5),
                'status' => 'confirmed',
            ]);
        }
    }
}