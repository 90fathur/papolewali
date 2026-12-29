<?php

namespace App\Models;

use CodeIgniter\Model;

class LhkpnModel extends Model
{
    protected $table            = 'lhkpn';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'nama_pejabat', 'jabatan', 'tahun', 'file_url', 'status_verifikasi'
    ];
    protected $useTimestamps    = false;
}
