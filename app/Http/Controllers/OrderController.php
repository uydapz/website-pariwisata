<?php

namespace App\Http\Controllers;

use App\Models\{Order, Package, User};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index()
    {
        return view('components.pages.Orders', [
            'title' => 'Data Orders',
            'orders' => Order::with(['user', 'package'])->latest()->get(),
            'users' => User::all(),
            'packages' => Package::all(),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'package_id' => 'required|exists:packages,id',
            'booking_date' => 'required|date',
            'total_person' => 'required|integer|min:1',
            'total_price' => 'required|numeric|min:0',
            'status' => 'required|in:pending,confirmed,cancelled',
        ]);

        Order::create($request->all());

        return redirect()->route('orders.index')->with('success', 'Order berhasil ditambahkan.');
    }

    public function update(Request $request, Order $order)
    {
        $request->validate([
            'package_id' => 'required|exists:packages,id',
            'booking_date' => 'required|date',
            'total_person' => 'required|integer|min:1',
            'total_price' => 'required|numeric|min:0',
            'status' => 'required|in:pending,confirmed,cancelled',
        ]);

        $order->update($request->all());

        return redirect()->route('orders.index')->with('success', 'Order berhasil diperbarui.');
    }

    public function destroy(Order $order)
    {
        $order->delete();
        return redirect()->route('orders.index')->with('success', 'Order berhasil dihapus.');
    }
}
