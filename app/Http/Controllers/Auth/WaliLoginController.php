<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WaliLoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login-wali');
    }

    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (Auth::guard('wali')->attempt($credentials, $request->filled('remember'))) {
            return redirect()->route('wali.dashboard');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.'
        ]);
    }

    public function logout(Request $request)
    {
        Auth::guard('wali')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login/wali');
    }
}
