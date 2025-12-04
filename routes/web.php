<?php

use Illuminate\Support\Facades\Route;
// Konsolidasi semua Controller imports di bagian atas
use App\Http\Controllers\InfoController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\AnggotaController; 
use App\Http\Controllers\PinjamController; 
use App\Http\Controllers\PerpusController; 
use App\Http\Controllers\LoginController; 

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Rute default - Redirect ke /perpus (dashboard)
Route::get('/', function () {
 return redirect('perpus');
});

// Rute info (Tidak memerlukan autentikasi)
Route::get('/info', function () {
 return view('info', ['progdi'=>'TI']);
});
Route::get('/info/{kd}', [InfoController::class, 'infoMhs']);


// =========================================================================
// Rute untuk Modul 8: AUTENTIKASI (LOGIN/LOGOUT)
// =========================================================================

// Rute untuk menampilkan form login (Middleware: GUEST)
Route::get('login', [PerpusController::class, 'login'])->name('login')->middleware('guest');

// Rute untuk memproses login (Middleware: GUEST)
Route::post('login', [LoginController::class, 'authenticate'])->middleware('guest');

// Rute untuk proses logout (Middleware: AUTH)
Route::get('logout', [LoginController::class, 'logout'])->middleware('auth');


// =========================================================================
// Rute yang Memerlukan Autentikasi (MIDDLEWARE: AUTH)
// =========================================================================

// Rute untuk dashboard perpus
Route::get('/perpus', [PerpusController::class, 'index'])->middleware('auth');


// Rute untuk Modul BUKU
Route::get('/buku', [BukuController::class, 'index'])->middleware('auth');
Route::get('/buku/add', [BukuController::class, 'add_new'])->middleware('auth'); 
Route::post('/buku/save', [BukuController::class, 'save'])->middleware('auth');
Route::get('/buku/edit/{id}', [BukuController::class, 'edit'])->middleware('auth');
Route::get('/buku/delete/{id}', [BukuController::class, 'delete'])->middleware('auth');


// Rute untuk Modul ANGGOTA
Route::get('/anggota', [AnggotaController::class, 'index'])->middleware('auth'); 
Route::get('/anggota/add', [AnggotaController::class, 'add'])->middleware('auth'); 
Route::post('/anggota/save', [AnggotaController::class, 'save'])->middleware('auth'); 
Route::get('/anggota/edit/{id}', [AnggotaController::class, 'edit'])->middleware('auth'); 
Route::get('/anggota/delete/{id}', [AnggotaController::class, 'delete'])->middleware('auth'); 


// Rute untuk Modul PINJAM (LENGKAP DAN SUDAH DIPERBAIKI)
Route::get('/pinjam', [PinjamController::class, 'index'])->middleware('auth');
Route::get('/pinjam/add', [PinjamController::class, 'add'])->middleware('auth');
Route::post('/pinjam/save', [PinjamController::class, 'save'])->middleware('auth');  // ✅ Diperbaiki dari '/pin\njam/save'
Route::get('/pinjam/edit/{id}', [PinjamController::class, 'edit'])->middleware('auth'); // ✅ Ditambahkan: Menampilkan form edit
Route::post('/pinjam/update/{id}', [PinjamController::class, 'update'])->middleware('auth'); // ✅ Ditambahkan: Memproses update data
Route::get('/pinjam/delete/{id}', [PinjamController::class, 'delete'])->middleware('auth');  // ✅ Ditambahkan: Menghapus data