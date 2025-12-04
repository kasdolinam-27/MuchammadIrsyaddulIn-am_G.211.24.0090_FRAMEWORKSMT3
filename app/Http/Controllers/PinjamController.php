<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pinjam_m;
use App\Models\Anggota_m;
use App\Models\Buku_m;

class PinjamController extends Controller
{
    /**
     * Menampilkan daftar pinjaman (paginated)
     */
    public function index()
    {
        $Pinjam_m = new Pinjam_m();

        return view('pinjam.list_pinjam', [
            'data'         => $Pinjam_m->get_records()->paginate(5),
            'list_anggota' => (new Anggota_m())->get_anggota_for_dropdown(),
            'list_buku'    => (new Buku_m())->get_buku_for_dropdown(),
        ]);
    }

    /**
     * Form tambah data pinjam
     */
    public function add()
    {
        return view('pinjam.add_pinjam', [
            'list_anggota' => (new Anggota_m())->get_anggota_for_dropdown(),
            'list_buku'    => (new Buku_m())->get_buku_for_dropdown(),
        ]);
    }

    /**
     * Simpan data baru
     */
    public function save(Request $request)
    {
        $request->validate([
            'ID_Anggota'  => 'required',
            'ID_Buku'     => 'required',
            'tgl_pinjam'  => 'required|date',
            'tgl_kembali' => 'required|date|after_or_equal:tgl_pinjam',
        ]);

        (new Pinjam_m())->insert_record($request->only([
            'ID_Anggota', 'ID_Buku', 'tgl_pinjam', 'tgl_kembali'
        ]));

        return redirect('/pinjam')->with('success', 'Data pinjaman berhasil disimpan.');
    }

    /**
     * Form edit
     */
    public function edit($id)
    {
        $Pinjam_m = new Pinjam_m();
        
        // Mengambil data pinjam berdasarkan ID
        $data_for_view = $Pinjam_m->get_records($id);

        if (!$data_for_view) {
            return redirect('/pinjam')->with('error', 'Data pinjaman tidak ditemukan.');
        }

        return view('pinjam.edit_pinjam', [
            // MEMPERBAIKI MASALAH: Kirim data dengan nama 'data'
            'data'         => $data_for_view, 
            'list_anggota' => (new Anggota_m())->get_anggota_for_dropdown(),
            'list_buku'    => (new Buku_m())->get_buku_for_dropdown(),
        ]);
    }

    /**
     * Update data pinjaman
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'ID_Anggota'  => 'required',
            'ID_Buku'     => 'required',
            'tgl_pinjam'  => 'required|date',
            'tgl_kembali' => 'required|date|after_or_equal:tgl_pinjam',
        ]);

        (new Pinjam_m())->update_by_id($request->only([
            'ID_Anggota', 'ID_Buku', 'tgl_pinjam', 'tgl_kembali'
        ]), $id);

        return redirect('/pinjam')->with('success', 'Data pinjaman berhasil diperbarui.');
    }

    /**
     * Hapus data
     */
    public function delete($id)
    {
        (new Pinjam_m())->delete_by_id($id);

        return redirect('/pinjam')->with('success', 'Data pinjaman berhasil dihapus.');
    }
}