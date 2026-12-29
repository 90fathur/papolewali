<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PostModel;
use App\Models\JadwalSidangModel;
use App\Models\PanggilanGhaibModel;
use App\Models\DokumenSakipModel;
use App\Models\PpidModel;
use App\Models\PengaduanModel;
use App\Models\SurveiModel;

class Dashboard extends BaseController
{
    public function index(): string
    {
        $db = \Config\Database::connect();
        $postModel = new PostModel();
        $jadwalModel = new JadwalSidangModel();
        $ghaibModel = new PanggilanGhaibModel();
        $sakipModel = new DokumenSakipModel();
        $surveiModel = new SurveiModel();

        $data = [
            'title'            => 'Dashboard Manajemen - PA Polewali Kelas I B',
            'activeAdmin'      => 'dashboard',
            'adminUser'        => $this->session->get('nama'),
            'adminRole'        => $this->session->get('role'),
            'totalPosts'       => $postModel->countAllResults(),
            'totalJadwalHariIni' => count($jadwalModel->getToday()),
            'totalGhaibAktif'  => $ghaibModel->where('status', 'Aktif')->countAllResults(),
            'totalDokumenSakip'=> $sakipModel->countAllResults(),
            'totalPpid'        => $db->query("SELECT COUNT(*) as c FROM ppid_permohonan")->getRow()->c,
            'totalPengaduan'   => $db->query("SELECT COUNT(*) as c FROM pengaduan")->getRow()->c,
            'avgSkm'           => $surveiModel->getAverage('SKM'),
            'avgSpak'          => $surveiModel->getAverage('SPAK'),
            'recentPosts'      => $postModel->orderBy('published_at', 'DESC')->findAll(5),
            'recentJadwal'     => $jadwalModel->orderBy('id', 'DESC')->findAll(5),
            'visitorStats'     => $this->visitorModel->getStats(),
        ];

        return view('admin/dashboard', $data);
    }
}
