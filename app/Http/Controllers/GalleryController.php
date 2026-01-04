<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use App\Models\Destination;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GalleryController extends Controller
{
    public function index()
    {
        $galleries = Gallery::with('destination')->get();
        $destinations = Destination::all();

        return view('components.pages.Galleries', [
            'title' => 'Gallery',
            'galleries' => $galleries,
            'destinations' => $destinations,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'destination_id' => 'required|exists:destinations,id',
            'image' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data['destination_id'] = $request->destination_id;
        $data['image'] = $request->file('image')->store('gallery', 'public');

        Gallery::create($data);

        return redirect()->back()->with('success', 'Gambar berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $gallery = Gallery::findOrFail($id);

        $request->validate([
            'destination_id' => 'required|exists:destinations,id',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $gallery->destination_id = $request->destination_id;

        if ($request->hasFile('image')) {
            if ($gallery->image) {
                Storage::disk('public')->delete($gallery->image);
            }
            $gallery->image = $request->file('image')->store('gallery', 'public');
        }

        $gallery->save();

        return redirect()->back()->with('success', 'Gambar berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $gallery = Gallery::findOrFail($id);

        if ($gallery->image) {
            Storage::disk('public')->delete($gallery->image);
        }

        $gallery->delete();

        return redirect()->back()->with('success', 'Gambar berhasil dihapus!');
    }
}
