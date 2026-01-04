<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Ticket;
use App\Models\Package;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class OrderTicketController extends Controller
{
    public function create()
    {
        return view('components.pages.BuyTickets', [
            'packages' => Package::all(),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'package_id' => 'required|exists:packages,id',
            'booking_date' => 'required|date|after_or_equal:today',
            'total_person' => 'required|integer|min:1',
        ]);

        $package = Package::findOrFail($request->package_id);
        $totalPrice = $package->price * $request->total_person;

        // Simpan data pesanan (Order)
        $order = Order::create([
            'user_id' => Auth::id(),
            'package_id' => $package->id,
            'booking_date' => $request->booking_date,
            'total_person' => $request->total_person,
            'total_price' => $totalPrice,
            'status' => 'pending',
        ]);

        // Simpan data tiket
        Ticket::create([
            'order_id' => $order->id,
            'ticket_code' => 'TKT-' . strtoupper(Str::random(6)),
            'quantity' => $request->total_person,
            'valid_until' => now()->addMonth(),
        ]);

        return redirect()->back()->with('success', 'Tiket berhasil dipesan!');
    }

    public function history()
    {
        $orders = Order::with(['package', 'ticket'])
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('components.pages.TicketHistory', compact('orders'));
    }
}
