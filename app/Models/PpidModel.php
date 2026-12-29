<?php

namespace App\Models;

use CodeIgniter\Model;

class PpidModel extends Model
{
    protected $table            = 'ppid_permohonan';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'nomor_registrasi', 'nama_pemohon', 'nik', 'email', 'no_telp',
        'pekerjaan', 'rincian_informasi', 'tujuan_penggunaan', 'status', 'alasan_penolakan'
    ];
    protected $useTimestamps    = true;
}
