<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Anggota_m; // Import model Anggota_m

class AnggotaController extends Controller
{
    protected $data;

    public function __construct()
    {
        // Mendefinisikan opsi Program Studi untuk dropdown
        $this->data['opt_progdi'] = [
            ''  => '-Pilih salah satu-',
            'TI' => 'Teknik Informatika',
            'SI' => 'Sistem Informasi',
            'IK' => 'Ilmu Komunikasi'
        ];
    }

    // LIST DATA (Menggunakan Dependency Injection untuk Model Anggota_m)
    public function index(Anggota_m $anggota)
    {
        $data = [
            // Menggunakan paginate() pada instance model
            'query' => $anggota->paginate(5),
            'optprogdi' => $this->data['opt_progdi']
        ];

        return view('anggota.list', $data);
    }

    // FORM TAMBAH
    public function add()
    {
        $data = [
            'is_update' => 0,
            'optprogdi' => $this->data['opt_progdi']
        ];

        return view('anggota.add', $data);
    }

    // SIMPAN DATA (Mengganti method kustom dengan Eloquent)
    public function save(Anggota_m $anggota, Request $request)
    {
        // Validasi input
        $request->validate([
            'nim'   => 'required|max:13',
            'nama'  => 'required|max:30',
            'progdi'=> 'required'
        ]);

        $data = [
            'nim' => $request->nim,
            'nama' => $request->nama,
            'progdi' => $request->progdi
        ];

        if ($request->is_update == 0) {
            // INSERT: Menggunakan Anggota_m::create()
            Anggota_m::create($data); 
            return redirect('anggota')->with('success', 'Data anggota berhasil ditambahkan.');
        } else {
            // UPDATE: Cari data berdasarkan ID, lalu gunakan update()
            $record = Anggota_m::find($request->id);
            if ($record) {
                $record->update($data); 
                return redirect('anggota')->with('success', 'Data anggota berhasil diperbarui.');
            }
            return redirect('anggota')->with('error', 'Data gagal diperbarui karena tidak ditemukan.');
        }
    }

    // EDIT FORM (Mengganti method kustom dengan Eloquent find/findOrFail)
    public function edit($id) // Hapus Anggota_m $anggota dari parameter agar $id bisa langsung digunakan
    {
        // Ambil satu data berdasarkan primary key (ID)
        $query = Anggota_m::find($id);

        if (!$query) {
            return redirect('anggota')->with('error', 'Data tidak ditemukan.');
        }

        $data = [
            'query' => $query,
            'is_update' => 1,
            'optprogdi' => $this->data['opt_progdi']
        ];

        // Menggunakan view yang sama untuk edit dan add (opsional, tergantung struktur view Anda)
        return view('anggota.add', $data); 
    }

    // DELETE (Mengganti method kustom dengan Eloquent delete)
    public function delete($id) // Hapus Anggota_m $anggota dari parameter
    {
        // Cari data berdasarkan ID, lalu panggil delete()
        $record = Anggota_m::find($id);
        
        if ($record) {
            $record->delete();
            return redirect('anggota')->with('success', 'Data anggota berhasil dihapus.');
        }

        return redirect('anggota')->with('error', 'Data anggota gagal dihapus karena tidak ditemukan.');
    }
}