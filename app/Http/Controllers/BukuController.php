<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Buku_m as Buku; // Menggunakan alias untuk Model

class BukuController extends Controller
{
    var $data;

    public function __construct()
    {
        // Data untuk dropdown/select Kategori
        $this->data['opt_kategori'] = [
            '' => '-Pilih salah satu-',
            'novel' => 'Novel',
            'komik' => 'Komik',
            'kamus' => 'Kamus',
            'program' => 'Pemrograman'
        ];
    }

    // TAMPILKAN TABEL DATA BUKU (Menggunakan list.blade.php)
    public function index(Buku $buku)
    {
        $data = [
            // Panggil method statis dari Model
            'query' => $buku->paginate(5),
            'optkategori' => $this->data['opt_kategori']
        ];
        
        return view('buku.list', $data); 
    }

    // TAMPILKAN FORM TAMBAH (Menggunakan add.blade.php)
    public function add_new()
    {
        return view('buku.add', [
            'is_update' => 0,
            'optkategori' => $this->data['opt_kategori'],
            'query' => null // Diperlukan agar view 'add' tidak error
        ]);
    }

    // PROSES SIMPAN/UPDATE DATA (DENGAN VALIDASI)
    public function save(Buku $buku, Request $request)
    {
        // 1. VALIDASI DATA SESUAI DENGAN GAMBAR YANG DIBERIKAN
        $validated = $request->validate([
            'Judul' => 'required|string|max:255',
            'Pengarang' => 'required|string|max:100',
            'Kategori' => 'required|in:novel,komik,kamus,program', 
            // Catatan: Jika form Anda memiliki field 'Penerbit', 'Tahun_Terbit', 'Jumlah',
            // Anda juga perlu menambahkan validasi untuk field tersebut di sini.
        ]);

        $data = $validated;
        
        $is_update = $request->input('is_update');
        $success = false;

        if ($is_update == 0) {
            // INSERT
            // Perbaikan ada di sini: Mengganti insert_record dengan add_buku
            $success = Buku::add_buku($data);
        } else {
            // UPDATE
            $id = $request->input('id');
            $success = Buku::update_by_id($data, $id);
        }
        
        if ($success) {
            return redirect('buku')->with('success', 'Data berhasil disimpan.');
        } else {
            // Jika operasi database gagal (walaupun validasi berhasil)
            return redirect('buku')->with('error', 'Operasi Gagal!');
        }
    }

    // TAMPILKAN FORM EDIT (Menggunakan edit.blade.php)
    public function edit($id, Buku $buku)
    {
        $data = [
            // Perbaikan ada di sini: Menggunakan get_by_id()
            'query' => Buku::get_by_id($id), 
            'is_update' => 1,
            'optkategori' => $this->data['opt_kategori']
        ];
        
        return view('buku.edit', $data); 
    }

    // PROSES HAPUS DATA
    public function delete($id, Buku $buku)
    {
        if (Buku::delete_by_id($id)) {
            return redirect('buku')->with('success', 'Data berhasil dihapus.');
        }
        return redirect('buku')->with('error', 'Hapus Gagal!');
    }
}