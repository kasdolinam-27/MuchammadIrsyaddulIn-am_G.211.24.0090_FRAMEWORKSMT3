<?php

namespace App\Http\Controllers;

use Iluminate\Http\Request;

class infoController extends Controller
{
    public function infoMhs($kd)
    {
            return view('info', ['prodi'=> $kd]);
    }
}