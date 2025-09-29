<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $credentials = $request->validate([
            'email'=>'string|email|required',
            'password'=>'required',
        ]);
        if(Auth::attempt($credentials, $request->boolean('remember'))){
            $request->session()->regenerate();

            return redirect("/")->with('success', "Welcome back!!");
        }
        return back()->withErrors(['email'=>'The provided credentials does not match our records.'])->onlyInput('email');
    }
}
