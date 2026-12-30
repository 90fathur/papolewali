<?php

namespace App\Controllers;

use App\Models\SliderModel;
use App\Models\PostModel;
use App\Models\JadwalSidangModel;
use App\Models\StatistikPerkaraModel;
use App\Models\InovasiModel;
use App\Models\PanggilanGhaibModel;
use App\Models\PegawaiModel;

class Home extends BaseController
{
    public function index(): string
    {
        $this->visitorModel->logVisit('/');

        $sliderModel = new SliderModel();
        $postModel = new PostModel();
        $jadwalModel = new JadwalSidangModel();
        $statModel = new StatistikPerkaraModel();
        $inovasiModel = new InovasiModel();
        $ghaibModel = new PanggilanGhaibModel();
        $pegawaiModel = new PegawaiModel();

        $data = $this->getCommonData();
        $data['title'] = 'Pengadilan Agama Polewali Kelas I B - Beranda';
        $data['activeMenu'] = 'beranda';

        $tahunList = $statModel->getAvailableYears();
        $tahunAktif = (int) date('Y');
        $statistik = $statModel->getByYear($tahunAktif);
        if (empty($statistik) && !empty($tahunList)) {
            $tahunAktif = $tahunList[0];
            $statistik = $statModel->getByYear($tahunAktif);
        }

        $data['sliders'] = $sliderModel->getActive();
        $data['beritaTerkini'] = $postModel->getPublished(4, 'Berita');
        $data['pengumumanTerkini'] = $postModel->getPublished(3, 'Pengumuman');
        $data['jadwalHariIni'] = $jadwalModel->getToday();
        $data['statistikTahun'] = $tahunAktif;
        $data['statistikPerkara'] = $statistik;
        $data['statistikRingkasan'] = StatistikPerkaraModel::hitungRingkasan($statistik);
        $data['inovasiList'] = $inovasiModel->getAllOrdered();
        $data['panggilanGhaib'] = $ghaibModel->getActive();
        $data['pegawaiList'] = $pegawaiModel->orderBy('urutan', 'ASC')->findAll();

        return view('frontend/home', $data);
    }
}
