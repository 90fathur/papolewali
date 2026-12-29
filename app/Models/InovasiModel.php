<?php

namespace App\Models;

use CodeIgniter\Model;

class InovasiModel extends Model
{
    protected $table            = 'inovasi';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'nama_aplikasi', 'singkatan', 'deskripsi', 'icon', 'url_aplikasi', 'is_external', 'urutan'
    ];
    protected $useTimestamps    = false;

    public function getAllOrdered()
    {
        return $this->orderBy('urutan', 'ASC')->findAll();
    }
}
