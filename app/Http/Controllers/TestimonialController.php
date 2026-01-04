<?php

namespace App\Http\Controllers;

use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TestimonialController extends Controller
{
    public function index()
    {
        $testimonials = Testimonial::all();

        return view('components.pages.Testimonials', [
            'title' => 'Testimonials',
            'testimonials' => $testimonials,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'      => 'required|string|max:255',
            'pekerjaan' => 'required|string|max:255',
            'pesan'     => 'required|string',
            'gambar'    => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->only('nama', 'pekerjaan', 'pesan');

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('testimonials', 'public');
        }

        Testimonial::create($data);

        return redirect()->back()->with('success', 'Testimoni berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $testi = Testimonial::findOrFail($id);

        $request->validate([
            'nama'      => 'required|string|max:255',
            'pekerjaan' => 'required|string|max:255',
            'pesan'     => 'required|string',
            'gambar'    => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->only('nama', 'pekerjaan', 'pesan');

        if ($request->hasFile('gambar')) {
            if ($testi->gambar) {
                Storage::disk('public')->delete($testi->gambar);
            }

            $data['gambar'] = $request->file('gambar')->store('testimonials', 'public');
        }

        $testi->update($data);

        return redirect()->back()->with('success', 'Testimoni berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $testi = Testimonial::findOrFail($id);

        if ($testi->gambar) {
            Storage::disk('public')->delete($testi->gambar);
        }

        $testi->delete();

        return redirect()->back()->with('success', 'Testimoni berhasil dihapus!');
    }
}
