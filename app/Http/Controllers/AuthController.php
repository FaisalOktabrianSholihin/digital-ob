<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function form()
    {
        return view('auth.login');
    }

    public function proses(Request $request)
    {
        $data = $request->validate([
            'login' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        // Boleh masuk dengan username ATAU email; akun harus aktif.
        foreach (['username', 'email'] as $kolom) {
            if (Auth::attempt([$kolom => $data['login'], 'password' => $data['password'], 'aktif' => true], $request->boolean('remember'))) {
                $request->session()->regenerate();

                return redirect()->intended(route('beranda'));
            }
        }

        return back()->withInput($request->only('login'))
            ->withErrors(['login' => 'Username/email atau password salah, atau akun tidak aktif.']);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
