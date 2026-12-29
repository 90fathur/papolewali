<?php

namespace App\Controllers;

use App\Models\PegawaiModel;

class Profil extends BaseController
{
    public function visiMisi(): string
    {
        $this->visitorModel->logVisit('/profil/visi-misi');
        $data = $this->getCommonData();
        $data['title'] = 'Visi dan Misi - Pengadilan Agama Polewali Kelas I B';
        $data['activeMenu'] = 'profil';
        return view('frontend/profil/visi_misi', $data);
    }

    public function tugasFungsi(): string
    {
        $this->visitorModel->logVisit('/profil/tugas-fungsi');
        $data = $this->getCommonData();
        $data['title'] = 'Tugas Pokok dan Fungsi - Pengadilan Agama Polewali Kelas I B';
        $data['activeMenu'] = 'profil';
        return view('frontend/profil/tugas_fungsi', $data);
    }

    public function wilayahYurisdiksi(): string
    {
        $this->visitorModel->logVisit('/profil/wilayah-yurisdiksi');
        $data = $this->getCommonData();
        $data['title'] = 'Wilayah Yurisdiksi - Pengadilan Agama Polewali Kelas I B';
        $data['activeMenu'] = 'profil';

        // 16 Kecamatan di Kabupaten Polewali Mandar
        $data['kecamatan'] = [
            ['nama' => 'Polewali', 'luas' => '25.95 km²', 'desa' => '9 Kelurahan', 'jarak' => '0 km (Ibukota)', 'radius' => 'Radius I'],
            ['nama' => 'Wonomulyo', 'luas' => '75.26 km²', 'desa' => '13 Desa / 1 Kelurahan', 'jarak' => '17 km', 'radius' => 'Radius I'],
            ['nama' => 'Tinambung', 'luas' => '22.02 km²', 'desa' => '7 Desa / 1 Kelurahan', 'jarak' => '32 km', 'radius' => 'Radius II'],
            ['nama' => 'Campalagian', 'luas' => '116.01 km²', 'desa' => '17 Desa / 1 Kelurahan', 'jarak' => '24 km', 'radius' => 'Radius II'],
            ['nama' => 'Balanipa', 'luas' => '34.20 km²', 'desa' => '10 Desa / 1 Kelurahan', 'jarak' => '36 km', 'radius' => 'Radius II'],
            ['nama' => 'Luyo', 'luas' => '123.71 km²', 'desa' => '10 Desa / 1 Kelurahan', 'jarak' => '28 km', 'radius' => 'Radius II'],
            ['nama' => 'Mapilli', 'luas' => '101.44 km²', 'desa' => '11 Desa / 1 Kelurahan', 'jarak' => '20 km', 'radius' => 'Radius I'],
            ['nama' => 'Matakali', 'luas' => '62.24 km²', 'desa' => '6 Desa / 1 Kelurahan', 'jarak' => '6 km', 'radius' => 'Radius I'],
            ['nama' => 'Alu', 'luas' => '156.40 km²', 'desa' => '7 Desa / 1 Kelurahan', 'jarak' => '42 km', 'radius' => 'Radius III'],
            ['nama' => 'Limboro', 'luas' => '65.11 km²', 'desa' => '10 Desa / 1 Kelurahan', 'jarak' => '38 km', 'radius' => 'Radius II'],
            ['nama' => 'Tapango', 'luas' => '126.39 km²', 'desa' => '13 Desa / 1 Kelurahan', 'jarak' => '25 km', 'radius' => 'Radius II'],
            ['nama' => 'Anreapi', 'luas' => '92.73 km²', 'desa' => '4 Desa / 1 Kelurahan', 'jarak' => '12 km', 'radius' => 'Radius I'],
            ['nama' => 'Matangnga', 'luas' => '233.60 km²', 'desa' => '6 Desa / 1 Kelurahan', 'jarak' => '65 km', 'radius' => 'Radius III'],
            ['nama' => 'Binuang', 'luas' => '142.12 km²', 'desa' => '9 Desa / 1 Kelurahan', 'jarak' => '14 km', 'radius' => 'Radius I'],
            ['nama' => 'Tubbi Taramanu (Tutar)', 'luas' => '430.56 km²', 'desa' => '12 Desa / 1 Kelurahan', 'jarak' => '78 km', 'radius' => 'Radius Khusus / IV'],
            ['nama' => 'Bulo', 'luas' => '228.38 km²', 'desa' => '8 Desa / 1 Kelurahan', 'jarak' => '52 km', 'radius' => 'Radius III'],
        ];

        return view('frontend/profil/wilayah_yurisdiksi', $data);
    }

    public function strukturOrganisasi(): string
    {
        $this->visitorModel->logVisit('/profil/struktur-organisasi');
        $data = $this->getCommonData();
        $data['title'] = 'Struktur Organisasi - Pengadilan Agama Polewali Kelas I B';
        $data['activeMenu'] = 'profil';
        return view('frontend/profil/struktur_organisasi', $data);
    }

    public function pegawai(): string
    {
        $this->visitorModel->logVisit('/profil/pegawai');
        $pegawaiModel = new PegawaiModel();
        $data = $this->getCommonData();
        $data['title'] = 'Profil Aparatur & Pimpinan - Pengadilan Agama Polewali Kelas I B';
        $data['activeMenu'] = 'profil';

        $data['pimpinan'] = $pegawaiModel->getByKategori('Pimpinan');
        $data['hakim'] = $pegawaiModel->getByKategori('Hakim');
        $data['kepaniteraan'] = $pegawaiModel->getByKategori('Kepaniteraan');
        $data['kesekretariatan'] = $pegawaiModel->getByKategori('Kesekretariatan');

        return view('frontend/profil/pegawai', $data);
    }

    public function kontak(): string
    {
        $this->visitorModel->logVisit('/profil/kontak');
        $data = $this->getCommonData();
        $data['title'] = 'Alamat dan Kontak - Pengadilan Agama Polewali Kelas I B';
        $data['activeMenu'] = 'profil';
        return view('frontend/profil/kontak', $data);
    }
}
