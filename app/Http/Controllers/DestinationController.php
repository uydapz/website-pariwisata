<?php

namespace App\Http\Controllers;

use App\Models\Destination;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class DestinationController extends Controller
{
    public function index()
    {
        $destinations = Destination::with('category')->get();
        $categories = Category::all();

        return view('components.pages.Destinations', [
            'title' => 'Destinations',
            'destinations' => $destinations,
            'categories' => $categories,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'         => 'required|string|max:255',
            'category_id'  => 'required|exists:categories,id',
            'description'  => 'required|string',
            'location'     => 'required|string',
            'price'        => 'nullable|numeric|min:0',
            'main_image'   => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $slug = Str::slug($request->name);

        $data = $request->only('name', 'category_id', 'description', 'location', 'price');
        $data['slug'] = $slug;

        if ($request->hasFile('main_image')) {
            $data['main_image'] = $request->file('main_image')->store('destinations', 'public');
        }

        Destination::create($data);

        return redirect()->back()->with('success', 'Destinasi berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $destination = Destination::findOrFail($id);

        $request->validate([
            'name'         => 'required|string|max:255',
            'category_id'  => 'required|exists:categories,id',
            'description'  => 'required|string',
            'location'     => 'required|string',
            'price'        => 'nullable|numeric|min:0',
            'main_image'   => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $slug = Str::slug($request->name);

        $data = $request->only('name', 'category_id', 'description', 'location', 'price');
        $data['slug'] = $slug;

        if ($request->hasFile('main_image')) {
            // Hapus gambar lama jika ada
            if ($destination->main_image) {
                Storage::disk('public')->delete($destination->main_image);
            }

            $data['main_image'] = $request->file('main_image')->store('destinations', 'public');
        }

        $destination->update($data);

        return redirect()->back()->with('success', 'Destinasi berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $destination = Destination::findOrFail($id);

        if ($destination->main_image) {
            Storage::disk('public')->delete($destination->main_image);
        }

        $destination->delete();

        return redirect()->back()->with('success', 'Destinasi berhasil dihapus!');
    }
}
