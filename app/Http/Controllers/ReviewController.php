<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\User;
use App\Models\Destination;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index()
    {
        $reviews = Review::with(['user', 'destination'])->get();
        $users = User::all();
        $destinations = Destination::all();

        return view('components.pages.Reviews', [
            'title' => 'Reviews',
            'reviews' => $reviews,
            'users' => $users,
            'destinations' => $destinations,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'destination_id' => 'required|exists:destinations,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string',
        ]);

        Review::create($request->all());

        return redirect()->back()->with('success', 'Review berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $review = Review::findOrFail($id);

        $request->validate([
            'user_id' => 'required|exists:users,id',
            'destination_id' => 'required|exists:destinations,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string',
        ]);

        $review->update($request->all());

        return redirect()->back()->with('success', 'Review berhasil diperbarui!');
    }

    public function destroy($id)
    {
        Review::destroy($id);

        return redirect()->back()->with('success', 'Review berhasil dihapus!');
    }
}
