<?php

namespace App\Http\Controllers;

use App\Models\Package;
use App\Models\Destination;
use Illuminate\Http\Request;

class PackageController extends Controller
{
    public function index()
    {
        $packages = Package::with('destination')->get();
        $destinations = Destination::all();

        return view('components.pages.packages', [
            'title' => 'Packages',
            'packages' => $packages,
            'destinations' => $destinations,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'destination_id' => 'required|exists:destinations,id',
            'details' => 'required|string',
            'price' => 'required|numeric|min:0',
        ]);

        Package::create($request->only('title', 'destination_id', 'details', 'price'));

        return redirect()->back()->with('success', 'Package berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $package = Package::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'destination_id' => 'required|exists:destinations,id',
            'details' => 'required|string',
            'price' => 'required|numeric|min:0',
        ]);

        $package->update($request->only('title', 'destination_id', 'details', 'price'));

        return redirect()->back()->with('success', 'Package berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $package = Package::findOrFail($id);
        $package->delete();

        return redirect()->back()->with('success', 'Package berhasil dihapus!');
    }
}
