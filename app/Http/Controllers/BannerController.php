<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BannerController extends Controller
{
    public function index()
    {
        $banners = Banner::all();

        return view('components.pages.Banners', [
            'title' => 'Banners',
            'banners' => $banners,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'desc'  => 'required|string',
            'link'  => 'required|url',
            'images' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->only('title', 'desc', 'link');

        if ($request->hasFile('images')) {
            $data['images'] = $request->file('images')->store('banners', 'public');
        }

        Banner::create($data);

        return redirect()->back()->with('success', 'Banner berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $banner = Banner::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'desc'  => 'required|string',
            'link'  => 'required|url',
            'images' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->only('title', 'desc', 'link');

        if ($request->hasFile('images')) {
            if ($banner->images) {
                Storage::disk('public')->delete($banner->images);
            }
            $data['images'] = $request->file('images')->store('banners', 'public');
        }

        $banner->update($data);

        return redirect()->back()->with('success', 'Banner berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $banner = Banner::findOrFail($id);

        if ($banner->images) {
            Storage::disk('public')->delete($banner->images);
        }

        $banner->delete();

        return redirect()->back()->with('success', 'Banner berhasil dihapus!');
    }
}
