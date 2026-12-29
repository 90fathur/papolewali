<?php

namespace App\Models;

use CodeIgniter\Model;

class KategoriModel extends Model
{
    protected $table            = 'kategori_berita';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['nama_kategori', 'slug', 'deskripsi', 'warna_badge'];
    protected $useTimestamps    = false;

    public function getAllOrdered()
    {
        return $this->orderBy('nama_kategori', 'ASC')->findAll();
    }
}
