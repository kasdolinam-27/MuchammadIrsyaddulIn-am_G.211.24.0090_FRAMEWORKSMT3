<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Buku_m extends Model
{
    protected $table = 'mst_buku';
    protected $primaryKey = 'ID_Buku';
    public $timestamps = false;

    protected $fillable = [
        'Judul',
        'Pengarang',
        'Penerbit',
        'Tahun_Terbit',
        'Kategori',
        'Jumlah'
    ];

    // =================================
    // FUNGSI YANG DICARI CONTROLLER
    // =================================
    public static function get_records()
    {
        return self::orderBy('ID_Buku', 'ASC')->get();
    }

    // Create data
    public static function add_buku($data)
    {
        return self::create($data);
    }

    // Read all
    public static function get_all()
    {
        return self::all();
    }

    // Read by ID
    public static function get_by_id($id)
    {
        return self::where('ID_Buku', $id)->first();
    }

    // Update by ID
    public static function update_by_id($data, $id)
    {
        return self::where('ID_Buku', $id)->update($data);
    }

    // Delete by ID
    public static function delete_by_id($id)
    {
        return self::where('ID_Buku', $id)->delete();
    }

    // ================================
    // Fungsi dropdown buku (versi lama)
    // ================================
    public static function opt_Buku()
    {
        $result = self::select('ID_Buku', 'Judul', 'Pengarang')->get();

        $rowBuku = [];
        foreach ($result as $row) {
            $rowBuku[$row->ID_Buku] = $row->Judul . " - " . $row->Pengarang;
        }

        return $rowBuku;
    }

    // ================================
    // Fungsi dropdown untuk PinjamController
    // ================================
    public static function get_buku_for_dropdown()
    {
        return self::select('ID_Buku', 'Judul')
            ->orderBy('Judul', 'asc')
            ->get();
    }
}
