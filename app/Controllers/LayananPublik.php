<?php

namespace App\Controllers;

use App\Models\PpidModel;
use App\Models\PengaduanModel;
use App\Models\SurveiModel;

class LayananPublik extends BaseController
{
    public function maklumat(): string
    {
        $this->visitorModel->logVisit('/layanan-publik/maklumat');
        $data = $this->getCommonData();
        $data['title'] = 'Standar & Maklumat Pelayanan - Pengadilan Agama Polewali';
        $data['activeMenu'] = 'layanan_publik';
        return view('frontend/layanan_publik/maklumat', $data);
    }

    public function ppid(): string
    {
        $this->visitorModel->logVisit('/layanan-publik/ppid');
        $ppidModel = new PpidModel();

        $data = $this->getCommonData();
        $data['title'] = 'Pejabat Pengelola Informasi dan Dokumentasi (PPID) - PA Polewali';
        $data['activeMenu'] = 'layanan_publik';
        $data['recentPpid'] = $ppidModel->orderBy('created_at', 'DESC')->findAll(10);

        // Calculate statistics for SK requirement (Laporan Akses Informasi)
        $db = \Config\Database::connect();
        $data['totalPermohonan'] = $db->query("SELECT COUNT(*) as c FROM ppid_permohonan")->getRow()->c;
        $data['dikabulkan'] = $db->query("SELECT COUNT(*) as c FROM ppid_permohonan WHERE status = 'Dikabulkan'")->getRow()->c;
        $data['ditolak'] = $db->query("SELECT COUNT(*) as c FROM ppid_permohonan WHERE status = 'Ditolak'")->getRow()->c;
        $data['diproses'] = $db->query("SELECT COUNT(*) as c FROM ppid_permohonan WHERE status IN ('Menunggu', 'Diproses')")->getRow()->c;

        return view('frontend/layanan_publik/ppid', $data);
    }

    public function kirimPpid()
    {
        $rules = [
            'nama_pemohon'      => 'required|min_length[3]',
            'nik'               => 'required|min_length[16]|max_length[16]',
            'email'             => 'required|valid_email',
            'no_telp'           => 'required',
            'pekerjaan'         => 'required',
            'rincian_informasi' => 'required|min_length[10]',
            'tujuan_penggunaan' => 'required|min_length[10]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $ppidModel = new PpidModel();
        $noReg = 'PPID-' . date('Y') . '-' . sprintf('%03d', rand(10, 999));

        $ppidModel->insert([
            'nomor_registrasi'  => $noReg,
            'nama_pemohon'      => $this->request->getPost('nama_pemohon'),
            'nik'               => $this->request->getPost('nik'),
            'email'             => $this->request->getPost('email'),
            'no_telp'           => $this->request->getPost('no_telp'),
            'pekerjaan'         => $this->request->getPost('pekerjaan'),
            'rincian_informasi' => $this->request->getPost('rincian_informasi'),
            'tujuan_penggunaan' => $this->request->getPost('tujuan_penggunaan'),
            'status'            => 'Menunggu',
        ]);

        return redirect()->to('/layanan-publik/ppid')->with('success', 'Permohonan informasi Anda berhasil dikirim dengan Nomor Registrasi: ' . $noReg . '. Petugas PPID akan memproses dalam waktu maksimal 3 hari kerja.');
    }

    public function pengaduan(): string
    {
        $this->visitorModel->logVisit('/layanan-publik/pengaduan');
        $pengaduanModel = new PengaduanModel();

        $data = $this->getCommonData();
        $data['title'] = 'Saluran Pengaduan Masyarakat (SIWAS MARI) - PA Polewali';
        $data['activeMenu'] = 'layanan_publik';
        $data['rekapitulasi'] = $pengaduanModel->orderBy('created_at', 'DESC')->findAll();

        return view('frontend/layanan_publik/pengaduan', $data);
    }

    public function kirimPengaduan()
    {
        $rules = [
            'inisial_pelapor'   => 'required',
            'jenis_pelanggaran' => 'required',
            'deskripsi'         => 'required|min_length[10]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $pengaduanModel = new PengaduanModel();
        $noTiket = 'DUMAS-' . date('Y') . '-' . sprintf('%03d', rand(10, 999));

        $pengaduanModel->insert([
            'nomor_tiket'       => $noTiket,
            'inisial_pelapor'   => $this->request->getPost('inisial_pelapor'),
            'jenis_pelanggaran' => $this->request->getPost('jenis_pelanggaran'),
            'deskripsi'         => $this->request->getPost('deskripsi'),
            'status'            => 'Diterima',
            'tindak_lanjut'     => 'Laporan diteruskan ke Meja Pengaduan dan Hakim Pengawas Bidang untuk ditelaah.',
        ]);

        return redirect()->to('/layanan-publik/pengaduan')->with('success', 'Laporan pengaduan berhasil dicatat dengan Nomor Tiket: ' . $noTiket . '. Identitas Anda dijamin kerahasiaannya sesuai UU Perlindungan Saksi dan Korban.');
    }

    public function disabilitas(): string
    {
        $this->visitorModel->logVisit('/layanan-publik/disabilitas');
        $data = $this->getCommonData();
        $data['title'] = 'Layanan Kelompok Rentan & Ramah Disabilitas - PA Polewali';
        $data['activeMenu'] = 'layanan_publik';
        return view('frontend/layanan_publik/disabilitas', $data);
    }

    public function survei(): string
    {
        $this->visitorModel->logVisit('/layanan-publik/survei');
        $surveiModel = new SurveiModel();

        $data = $this->getCommonData();
        $data['title'] = 'Survei Pelayanan Publik (SKM, SPAK, SPKP) - PA Polewali';
        $data['activeMenu'] = 'layanan_publik';

        $data['avgSkm'] = $surveiModel->getAverage('SKM');
        $data['avgSpak'] = $surveiModel->getAverage('SPAK');
        $data['avgSpkp'] = $surveiModel->getAverage('SPKP');

        return view('frontend/layanan_publik/survei', $data);
    }

    public function kirimSurvei()
    {
        $surveiModel = new SurveiModel();
        $surveiModel->insert([
            'jenis_survei'    => $this->request->getPost('jenis_survei') ?: 'SKM',
            'nama_responden'  => $this->request->getPost('nama_responden') ?: 'Anonim',
            'jenis_kelamin'   => $this->request->getPost('jenis_kelamin') ?: 'L',
            'pendidikan'      => $this->request->getPost('pendidikan') ?: 'S1',
            'pekerjaan'       => $this->request->getPost('pekerjaan') ?: 'Masyarakat',
            'q1'              => (int) $this->request->getPost('q1') ?: 4,
            'q2'              => (int) $this->request->getPost('q2') ?: 4,
            'q3'              => (int) $this->request->getPost('q3') ?: 4,
            'q4'              => (int) $this->request->getPost('q4') ?: 4,
            'q5'              => (int) $this->request->getPost('q5') ?: 4,
            'q6'              => (int) $this->request->getPost('q6') ?: 4,
            'saran'           => $this->request->getPost('saran'),
        ]);

        return redirect()->to('/layanan-publik/survei')->with('success', 'Terima kasih telah berpartisipasi dalam penilaian survei pelayanan peradilan kami.');
    }
}
