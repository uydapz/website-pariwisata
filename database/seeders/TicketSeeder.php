<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Order;
use App\Models\Ticket;
use Illuminate\Support\Str;

class TicketSeeder extends Seeder
{
    public function run(): void
    {
        foreach (Order::all() as $order) {
            Ticket::create([
                'order_id' => $order->id,
                'ticket_code' => 'TKT-' . Str::upper(Str::random(5)),
                'quantity' => $order->total_person,
                'valid_until' => now()->addDays(30),
            ]);
        }
    }
}
