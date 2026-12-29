<?php

namespace App\Controllers;

use App\Models\DokumenSakipModel;
use App\Models\LhkpnModel;

class Transparansi extends BaseController
{
    public function sakip(): string
    {
        $this->visitorModel->logVisit('/transparansi/sakip');
        $sakipModel = new DokumenSakipModel();

        $data = $this->getCommonData();
        $data['title'] = 'Akuntabilitas Kinerja (SAKIP) - Pengadilan Agama Polewali';
        $data['activeMenu'] = 'transparansi';

        $data['renstra'] = $sakipModel->getByCategory('Renstra');
        $data['rkt'] = $sakipModel->getByCategory('RKT');
        $data['rencanaAksi'] = $sakipModel->getByCategory('Rencana Aksi');
        $data['pk'] = $sakipModel->getByCategory('PK');
        $data['iku'] = $sakipModel->getByCategory('IKU');
        $data['lkjip'] = $sakipModel->getByCategory('LKjIP');

        return view('frontend/transparansi/sakip', $data);
    }

    public function keuangan(): string
    {
        $this->visitorModel->logVisit('/transparansi/keuangan');
        $sakipModel = new DokumenSakipModel();

        $data = $this->getCommonData();
        $data['title'] = 'Transparansi Keuangan (DIPA, LRA, CALK) - PA Polewali';
        $data['activeMenu'] = 'transparansi';

        $data['dipa'] = $sakipModel->getByCategory('DIPA');
        $data['lra'] = $sakipModel->getByCategory('LRA');
        $data['calk'] = $sakipModel->getByCategory('CALK');

        return view('frontend/transparansi/keuangan', $data);
    }

    public function pbj(): string
    {
        $this->visitorModel->logVisit('/transparansi/pbj');
        $sakipModel = new DokumenSakipModel();

        $data = $this->getCommonData();
        $data['title'] = 'Pengadaan Barang dan Jasa (PBJ) - PA Polewali';
        $data['activeMenu'] = 'transparansi';
        $data['rup'] = $sakipModel->getByCategory('PBJ');

        return view('frontend/transparansi/pbj', $data);
    }

    public function lhkpn(): string
    {
        $this->visitorModel->logVisit('/transparansi/lhkpn');
        $lhkpnModel = new LhkpnModel();

        $data = $this->getCommonData();
        $data['title'] = 'Transparansi LHKPN & LHKASN Pejabat - PA Polewali';
        $data['activeMenu'] = 'transparansi';
        $data['pejabatLhkpn'] = $lhkpnModel->orderBy('tahun', 'DESC')->findAll();

        return view('frontend/transparansi/lhkpn', $data);
    }

    public function laporanTahunan(): string
    {
        $this->visitorModel->logVisit('/transparansi/laporan-tahunan');
        $sakipModel = new DokumenSakipModel();

        $data = $this->getCommonData();
        $data['title'] = 'Laporan Pelaksanaan Kegiatan (Laporan Tahunan) - PA Polewali';
        $data['activeMenu'] = 'transparansi';
        $data['laptah'] = $sakipModel->getByCategory('Laporan Tahunan');

        return view('frontend/transparansi/laporan_tahunan', $data);
    }
}
