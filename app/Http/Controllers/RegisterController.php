<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $validated = $request->validate([
            "name"=>"string|max:255|required",
            "email"=>"string|email|max:255|required|unique:users",
            "password"=>"string|confirmed|required|min:8"
        ]);
        $user = User::create([
            'name'=>$validated['name'],
            'email'=>$validated['email'],
            'password'=>Hash::make($validated['password']),
        ]);

        Auth::login($user);

        return redirect("/")->with('success', 'Welcome to Ligt SMS');
    }
}
