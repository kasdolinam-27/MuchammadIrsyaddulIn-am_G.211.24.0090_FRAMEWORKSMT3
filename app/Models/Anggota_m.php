<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Anggota_m extends Model
{
    use HasFactory;

    protected $table = 'mst_anggota';
    protected $primaryKey = 'ID_Anggota';
    public $timestamps = false;

    /**
     *  ➤ FIX UTAMA untuk mengatasi MassAssignmentException
     */
    protected $fillable = [
        'nim',
        'nama',
        'progdi'
    ];

    /**
     * Insert (versi query builder lama, masih aman dipakai)
     */
    public function insert_record($data)
    {
        return DB::table($this->table)->insert($data);
    }

    /**
     * Update by ID (versi query builder lama)
     */
    public function update_by_id($data, $id)
    {
        return DB::table($this->table)
            ->where($this->primaryKey, $id)
            ->update($data);
    }

    /**
     * Delete by ID (versi query builder lama)
     */
    public function delete_by_id($id)
    {
        return DB::table($this->table)
            ->where($this->primaryKey, $id)
            ->delete();
    }

    /**
     * Untuk dropdown (versi lama — tetap dipertahankan)
     */
    public function get_anggota_for_dropdown()
    {
        return DB::table('mst_anggota')
            ->orderBy('Nama', 'asc')
            ->pluck('Nama', 'ID_Anggota')
            ->toArray();
    }

    /**
     * Dropdown versi baru (ID_Anggota ⇒ "NIM - Nama")
     */
    public function opt_Anggota()
    {
        $result = self::select('ID_Anggota', 'Nim', 'Nama')
            ->orderBy('Nama', 'asc')
            ->get();

        $rowAnggota = [];

        foreach ($result as $row) {
            $rowAnggota[$row->ID_Anggota] = "{$row->Nim} - {$row->Nama}";
        }

        return $rowAnggota;
    }
}
