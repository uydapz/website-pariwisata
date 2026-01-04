<?php

namespace App\Http\Controllers;

use App\Models\Discount;
use Illuminate\Http\Request;

class DiscountController extends Controller
{
    public function index()
    {
        $discounts = Discount::all();

        return view('components.pages.Discounts', [
            'title' => 'Discounts',
            'discounts' => $discounts,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'code'        => 'required|unique:discounts,code|max:255',
            'type'        => 'required|in:percent,fixed',
            'value'       => 'required|numeric|min:0',
            'valid_from'  => 'required|date',
            'valid_until' => 'required|date|after_or_equal:valid_from',
        ]);

        Discount::create($request->all());

        return redirect()->back()->with('success', 'Diskon berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $discount = Discount::findOrFail($id);

        $request->validate([
            'code'        => 'required|max:255|unique:discounts,code,' . $discount->id,
            'type'        => 'required|in:percent,fixed',
            'value'       => 'required|numeric|min:0',
            'valid_from'  => 'required|date',
            'valid_until' => 'required|date|after_or_equal:valid_from',
        ]);

        $discount->update($request->all());

        return redirect()->back()->with('success', 'Diskon berhasil diperbarui!');
    }

    public function destroy($id)
    {
        Discount::destroy($id);

        return redirect()->back()->with('success', 'Diskon berhasil dihapus!');
    }
}
