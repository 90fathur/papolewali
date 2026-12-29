<?php

namespace App\Models;

use CodeIgniter\Model;

class PengaduanModel extends Model
{
    protected $table            = 'pengaduan';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'nomor_tiket', 'inisial_pelapor', 'jenis_pelanggaran', 'deskripsi',
        'status', 'tindak_lanjut', 'hukuman_disiplin'
    ];
    protected $useTimestamps    = true;
}
