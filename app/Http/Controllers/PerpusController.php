<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PerpusController extends Controller
{
    public function index()
    {
        return view('perpus.main');
    }

    // Tambah fungsi untuk menampilkan form login
    public function login()
    {
        // Pastikan tidak ada karakter atau teks lain setelah titik koma (;)
        return view('perpus.login');
    }
}