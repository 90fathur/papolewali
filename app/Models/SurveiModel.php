<?php

namespace App\Models;

use CodeIgniter\Model;

class SurveiModel extends Model
{
    protected $table            = 'survei';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'jenis_survei', 'nama_responden', 'jenis_kelamin', 'pendidikan',
        'pekerjaan', 'q1', 'q2', 'q3', 'q4', 'q5', 'q6', 'saran'
    ];
    protected $useTimestamps    = false;

    public function getAverage(string $jenis = 'SKM')
    {
        $db = \Config\Database::connect();
        $query = $db->query("SELECT 
            AVG((q1 + q2 + q3 + q4 + q5 + q6)/6) as rata_rata,
            COUNT(*) as total_responden
            FROM survei WHERE jenis_survei = ?", [$jenis]);
        return $query->getRowArray();
    }
}
