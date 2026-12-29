<?php

namespace App\Models;

use CodeIgniter\Model;

class JadwalSidangModel extends Model
{
    protected $table            = 'jadwal_sidang';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'tanggal_sidang', 'nomor_perkara', 'ruang_sidang', 'majelis_hakim',
        'panitera_pengganti', 'jenis_perkara', 'agenda', 'status'
    ];
    protected $useTimestamps    = false;

    public function getToday(string $date = '')
    {
        if (empty($date)) {
            $date = date('Y-m-d');
        }
        return $this->where('tanggal_sidang', $date)->orderBy('id', 'ASC')->findAll();
    }
}
