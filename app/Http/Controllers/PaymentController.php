<?php

namespace App\Http\Controllers;

use App\Models\{Order, Payment, User};
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::with('order.user')->get();
        $orders = Order::with('user')->get();
        $users = User::all(); // perbaikan di sini

        return view('components.pages.payments', [
            'title' => 'Payments',
            'payments' => $payments,
            'orders' => $orders,
            'users' => $users,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'order_id' => 'required|exists:orders,id',
            'amount' => 'required|numeric',
            'method' => 'required|in:transfer,qris,credit_card,cash',
            'status' => 'required|in:pending,paid,failed',
            'proof' => 'nullable|image|max:2048'
        ]);

        $proofPath = $request->file('proof')?->store('proofs', 'public');

        Payment::create([
            'order_id' => $request->order_id,
            'amount' => $request->amount,
            'method' => $request->method,
            'status' => $request->status,
            'proof' => $proofPath
        ]);

        return redirect()->route('payments.index')->with('success', 'Pembayaran berhasil ditambahkan.');
    }

    public function update(Request $request, Payment $payment)
    {
        $request->validate([
            'order_id' => 'required|exists:orders,id',
            'amount' => 'required|numeric',
            'method' => 'required|in:transfer,qris,credit_card,cash',
            'status' => 'required|in:pending,paid,failed',
            'proof' => 'nullable|image|max:2048'
        ]);

        if ($request->hasFile('proof')) {
            $payment->proof = $request->file('proof')->store('proofs', 'public');
        }

        $payment->update($request->only(['order_id', 'amount', 'method', 'status', 'proof']));

        return redirect()->route('payments.index')->with('success', 'Data pembayaran diperbarui.');
    }

    public function destroy(Payment $payment)
    {
        $payment->delete();
        return redirect()->route('payments.index')->with('success', 'Data pembayaran berhasil dihapus.');
    }
}
