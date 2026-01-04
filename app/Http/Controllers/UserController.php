<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('components.pages.User', [
            'title' => 'User Setting',
            'users' => User::latest()->get(),
        ]);
    }

   public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6'
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password)
        ]);

        return back()->with('success', 'User created successfully!');
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required',
            'email' => "required|email|unique:users,email,{$user->id}"
        ]);

        $user->update($request->only(['name', 'email']));

        return back()->with('success', 'User updated!');
    }

    public function destroy(User $user)
    {
        $user->delete();

        return back()->with('success', 'User deleted!');
    }
}
