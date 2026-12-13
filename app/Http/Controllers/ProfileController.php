<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function edit()
    {
        if (!auth()->check()) {
            return redirect('/login');
        }

        return view('profile', ['user' => auth()->user()]);
    }

    public function update(Request $request)
    {
        if (!auth()->check()) {
            return redirect('/login');
        }

        $user = auth()->user();

        $data = $request->validate([
            'username' => 'required|string|max:50',
            'email' => 'required|email|unique:users,email',
            'password' => 'nullable|string|min:3',
        ]);

        $user->username = $data['username'];
        $user->name = $data['username'];
        $user->email = $data['email'];
        if (!empty($data['password'])) {
            $user->password = Hash::make($data['password']);
        }
        $user->save();

        return redirect('/profile')->with('success', 'Profile updated successfully.');
    }
}

