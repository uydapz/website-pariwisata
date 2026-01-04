<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\Order;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function index()
    {
        $tickets = Ticket::with('order')->get();
        $orders = Order::all();

        return view('components.pages.Tickets', [
            'title' => 'Tickets',
            'tickets' => $tickets,
            'orders' => $orders,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'order_id'    => 'required|exists:orders,id',
            'ticket_code' => 'required|string|max:255|unique:tickets',
            'quantity'    => 'required|integer|min:1',
            'valid_until' => 'nullable|date',
        ]);

        Ticket::create($request->all());

        return redirect()->back()->with('success', 'Ticket berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $ticket = Ticket::findOrFail($id);

        $request->validate([
            'order_id'    => 'required|exists:orders,id',
            'ticket_code' => 'required|string|max:255|unique:tickets,ticket_code,' . $ticket->id,
            'quantity'    => 'required|integer|min:1',
            'valid_until' => 'nullable|date',
        ]);

        $ticket->update($request->all());

        return redirect()->back()->with('success', 'Ticket berhasil diperbarui!');
    }

    
    public function destroy($id)
    {
        Ticket::destroy($id);

        return redirect()->back()->with('success', 'Ticket berhasil dihapus!');
    }
}
