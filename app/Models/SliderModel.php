<?php

namespace App\Models;

use CodeIgniter\Model;

class SliderModel extends Model
{
    protected $table            = 'sliders';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['title', 'subtitle', 'image', 'link_url', 'urutan', 'is_active'];
    protected $useTimestamps    = false;

    public function getActive()
    {
        return $this->where('is_active', 1)->orderBy('urutan', 'ASC')->findAll();
    }
}
