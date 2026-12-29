<?php

namespace App\Models;

use CodeIgniter\Model;

class DokumenSakipModel extends Model
{
    protected $table            = 'dokumen_sakip';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'kategori', 'judul', 'tahun', 'file_url', 'keterangan', 'urutan'
    ];
    protected $useTimestamps    = false;

    public function getByCategory(string $category)
    {
        return $this->where('kategori', $category)->orderBy('tahun', 'DESC')->findAll();
    }
}
