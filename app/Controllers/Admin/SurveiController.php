<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\SurveiModel;

class SurveiController extends BaseController
{
    public function index(): string
    {
        $surveiModel = new SurveiModel();
        $data = [
            'title'       => 'Rekapitulasi Survei Pelayanan (SKM & SPAK) - PA Polewali',
            'activeAdmin' => 'survei',
            'avgSkm'      => $surveiModel->getAverage('SKM'),
            'avgSpak'     => $surveiModel->getAverage('SPAK'),
            'avgSpkp'     => $surveiModel->getAverage('SPKP'),
            'responden'   => $surveiModel->orderBy('id', 'DESC')->findAll(30),
        ];
        return view('admin/layanan/survei', $data);
    }
}
