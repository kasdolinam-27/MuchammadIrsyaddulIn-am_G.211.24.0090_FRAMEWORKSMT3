<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Import Facade Auth

class LoginController extends Controller
{
    // Fungsi untuk proses login
    public function authenticate(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required'],
            'password' => ['required'],
        ]);

        // Coba proses otentikasi
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate(); // Regenerasi session

            // Redirect ke halaman dashboard (RouteServiceProvider::HOME = /perpus)
            return redirect()->intended('/perpus');
        }

        // Jika gagal, kembali ke halaman login dengan pesan error
        return back()->withErrors([
            'loginError' => 'Login gagal! Username atau Password salah.',
        ]);
    }

    // Fungsi untuk proses logout
    public function logout(Request $request)
    {
        Auth::logout(); // Logout user saat ini

        $request->session()->invalidate(); // Invalidasi session saat ini
        $request->session()->regenerateToken(); // Regenerasi CSRF token

        // Redirect ke halaman utama atau halaman login
        return redirect('/');
    }
}