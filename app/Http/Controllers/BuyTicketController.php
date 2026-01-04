<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Ticket;
use App\Models\Package;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class BuyTicketController extends Controller
{
    public function create()
    {
        $packages = Package::all();
        return view('components.pages.BuyTickets', compact('packages'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'package_id' => 'required|exists:packages,id',
            'total_person' => 'required|integer|min:1',
            'booking_date' => 'required|date',
        ]);

        $package = Package::findOrFail($request->package_id);
        $totalPrice = $package->price * $request->total_person;

        // Buat order terlebih dahulu
        $order = Order::create([
            'user_id' => Auth::id(),
            'package_id' => $request->package_id,
            'booking_date' => $request->booking_date,
            'total_person' => $request->total_person,
            'total_price' => $totalPrice,
            'status' => 'pending',
        ]);

        // Buat tiket
        Ticket::create([
            'order_id' => $order->id,
            'ticket_code' => 'TKT-' . strtoupper(Str::random(5)),
            'quantity' => $request->total_person,
            'valid_until' => now()->addMonth(),
        ]);

        return redirect()->route('tickets.create')->with('success', 'Tiket berhasil dipesan!');
    }
}