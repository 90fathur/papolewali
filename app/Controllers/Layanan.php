<?php

namespace App\Controllers;

use App\Models\JadwalSidangModel;
use App\Models\StatistikPerkaraModel;
use App\Models\PanggilanGhaibModel;

class Layanan extends BaseController
{
    public function sipp(): string
    {
        $this->visitorModel->logVisit('/layanan/sipp');
        $data = $this->getCommonData();
        $data['title'] = 'Sistem Informasi Penelusuran Perkara (SIPP) - PA Polewali';
        $data['activeMenu'] = 'layanan';
        return view('frontend/layanan/sipp', $data);
    }

    public function jadwalSidang(): string
    {
        $this->visitorModel->logVisit('/layanan/jadwal-sidang');
        $jadwalModel = new JadwalSidangModel();
        $tanggal = $this->request->getGet('tanggal') ?: date('Y-m-d');
        $ruang = $this->request->getGet('ruang');

        $builder = $jadwalModel->where('tanggal_sidang', $tanggal);
        if (!empty($ruang)) {
            $builder->where('ruang_sidang', $ruang);
        }
        $jadwal = $builder->findAll();

        $data = $this->getCommonData();
        $data['title'] = 'Jadwal Persidangan - Pengadilan Agama Polewali Kelas I B';
        $data['activeMenu'] = 'layanan';
        $data['jadwal'] = $jadwal;
        $data['filterTanggal'] = $tanggal;
        $data['filterRuang'] = $ruang;

        return view('frontend/layanan/jadwal_sidang', $data);
    }

    public function statistikPerkara(): string
    {
        $this->visitorModel->logVisit('/layanan/statistik-perkara');
        $statModel = new StatistikPerkaraModel();
        $tahunList = $statModel->getAvailableYears();
        $reqTahun  = (int) $this->request->getGet('tahun');
        $tahun     = $reqTahun > 0 ? $reqTahun : $tahunList[0];
        $statistik = $statModel->getByYear($tahun);

        $data = $this->getCommonData();
        $data['title']      = 'Statistik Perkara Bulanan - Pengadilan Agama Polewali';
        $data['activeMenu'] = 'layanan';
        $data['tahun']      = $tahun;
        $data['tahunList']  = $tahunList;
        $data['statistik']  = $statistik;
        $data['ringkasan']  = StatistikPerkaraModel::hitungRingkasan($statistik);

        return view('frontend/layanan/statistik_perkara', $data);
    }

    public function panggilanGhaib(): string
    {
        $this->visitorModel->logVisit('/layanan/panggilan-ghaib');
        $ghaibModel = new PanggilanGhaibModel();

        $data = $this->getCommonData();
        $data['title'] = 'Pengumuman Panggilan Ghaib (Relaas) - PA Polewali';
        $data['activeMenu'] = 'layanan';
        $data['panggilanList'] = $ghaibModel->orderBy('tanggal_sidang', 'DESC')->findAll();

        return view('frontend/layanan/panggilan_ghaib', $data);
    }

    public function biayaPanjar(): string
    {
        $this->visitorModel->logVisit('/layanan/biaya-panjar');
        $data = $this->getCommonData();
        $data['title'] = 'Rincian Panjar Biaya Perkara & Radius - PA Polewali';
        $data['activeMenu'] = 'layanan';
        return view('frontend/layanan/biaya_panjar', $data);
    }

    public function prosedur(): string
    {
        $this->visitorModel->logVisit('/layanan/prosedur');
        $data = $this->getCommonData();
        $data['title'] = 'Prosedur Berperkara - Pengadilan Agama Polewali Kelas I B';
        $data['activeMenu'] = 'layanan';
        return view('frontend/layanan/prosedur', $data);
    }

    public function posbakumProdeo(): string
    {
        $this->visitorModel->logVisit('/layanan/posbakum-prodeo');
        $data = $this->getCommonData();
        $data['title'] = 'Hak Pencari Keadilan (Posbakum & Prodeo) - PA Polewali';
        $data['activeMenu'] = 'layanan';
        return view('frontend/layanan/posbakum_prodeo', $data);
    }

    public function mediasi(): string
    {
        $this->visitorModel->logVisit('/layanan/mediasi');
        $data = $this->getCommonData();
        $data['title'] = 'Layanan Mediasi di Pengadilan - PA Polewali';
        $data['activeMenu'] = 'layanan';
        return view('frontend/layanan/mediasi', $data);
    }

    public function laporanBiaya(): string
    {
        $this->visitorModel->logVisit('/layanan/laporan-biaya');
        $data = $this->getCommonData();
        $data['title'] = 'Laporan Biaya Perkara & Pengembalian Sisa Panjar - PA Polewali';
        $data['activeMenu'] = 'layanan';
        return view('frontend/layanan/laporan_biaya', $data);
    }

    public function ecourt(): string
    {
        $this->visitorModel->logVisit('/layanan/ecourt');
        $data = $this->getCommonData();
        $data['title'] = 'Layanan Peradilan Elektronik (e-Court MA RI) - PA Polewali';
        $data['activeMenu'] = 'layanan';
        return view('frontend/layanan/ecourt', $data);
    }

    public function putusan(): string
    {
        $this->visitorModel->logVisit('/layanan/putusan');
        $data = $this->getCommonData();
        $data['title'] = 'Direktori Putusan Mahkamah Agung RI - PA Polewali';
        $data['activeMenu'] = 'layanan';
        return view('frontend/layanan/putusan', $data);
    }
}
