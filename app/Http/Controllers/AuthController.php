<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(LoginRequest $request)
    {
        if ($request->input('client') !== '100') {
            return back()->withInput()->with('error', 'Client '.$request->input('client').' tidak tersedia. Gunakan client 100.');
        }
        $credentials = ['username' => strtoupper($request->input('username')), 'password' => $request->input('password')];
        if (! Auth::attempt($credentials)) {
            return back()->withInput()->with('error', 'Nama atau password salah. Silakan coba lagi.');
        }
        $request->session()->regenerate();
        $request->session()->put('language', $request->input('language', 'ID'));

        return redirect()->intended(route('dashboard'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
