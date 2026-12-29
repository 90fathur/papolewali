<?php

namespace App\Models;

use CodeIgniter\Model;

class PanggilanGhaibModel extends Model
{
    protected $table            = 'panggilan_ghaib';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'nomor_perkara', 'nama_tergugat', 'nama_penggugat', 'alamat_terakhir',
        'tanggal_sidang', 'dokumen_relaas', 'keterangan', 'status'
    ];
    protected $useTimestamps    = false;

    public function getActive()
    {
        return $this->where('status', 'Aktif')->orderBy('tanggal_sidang', 'ASC')->findAll();
    }
}
