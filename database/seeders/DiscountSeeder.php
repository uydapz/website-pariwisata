<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Discount;

class DiscountSeeder extends Seeder
{
    public function run(): void
    {
        Discount::create([
            'code' => 'DISKON10',
            'type' => 'percent',
            'value' => 10,
            'valid_from' => now()->subDays(1),
            'valid_until' => now()->addDays(30),
        ]);
    }
}
