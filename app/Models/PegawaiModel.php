<?php

namespace App\Models;

use CodeIgniter\Model;

class PegawaiModel extends Model
{
    protected $table            = 'pegawai';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'nama', 'nip', 'jabatan', 'kategori', 'pangkat_gol', 'tmt_jabatan',
        'tmt_bekerja', 'pendidikan_terakhir', 'riwayat_jabatan', 'foto', 'urutan'
    ];
    protected $useTimestamps    = false;

    public function getByKategori(string $kategori)
    {
        return $this->where('kategori', $kategori)->orderBy('urutan', 'ASC')->findAll();
    }
}
