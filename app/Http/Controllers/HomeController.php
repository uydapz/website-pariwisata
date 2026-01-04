<?php

namespace App\Http\Controllers;

use App\Models\{Article, Banner, Destination, Gallery, Package, Testimonial};
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $query = $request->input('search');

        $destinationSearch = Destination::when($query, function ($q) use ($query) {
            $q->where('name', 'like', "%{$query}%");
        })->get();

        return view('components.pages.Home', [
            'title' => 'Beranda',
            'packages' => Package::latest()->get(),
            'destinations' => Destination::latest()->take(6)->get(),
            'query' => $query,
            'destinationSearch' => $destinationSearch,
            'articles' => Article::latest()->take(3)->get(),
            'testimonials' => Testimonial::latest()->take(3)->get(),
            'galleries' => Gallery::latest()->take(8)->get(),
            'banners' => Banner::latest()->get(),
        ]);
    }
}
