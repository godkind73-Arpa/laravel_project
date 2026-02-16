<?php

   

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        // ১. ইনপুট ভ্যালিডেশন
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // ২. লগইন চেষ্টা
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // ৩. সফল হলে ড্যাশবোর্ডে রিডাইরেক্ট
            return redirect()->intended('dashboard');
        }

        // ৪. ব্যর্থ হলে এররসহ ব্যাক করা
        return back()->withErrors([
            'email' => 'আপনার দেওয়া ইমেইল বা পাসওয়ার্ডটি সঠিক নয়।',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}