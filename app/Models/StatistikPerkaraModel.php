<?php

namespace App\Models;

use CodeIgniter\Model;

class StatistikPerkaraModel extends Model
{
    protected $table            = 'statistik_perkara';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'tahun', 'bulan', 'sisa_lalu', 'masuk', 'putus', 'sisa_sekarang', 'rasio_penyelesaian'
    ];
    protected $useTimestamps    = false;

    public function getByYear(int $year)
    {
        return $this->where('tahun', $year)->orderBy('id', 'ASC')->findAll();
    }
}
