<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\JadwalSidangModel;

class JadwalSidangController extends BaseController
{
    protected $jadwalModel;

    public function __construct()
    {
        $this->jadwalModel = new JadwalSidangModel();
    }

    public function index(): string
    {
        $data = [
            'title'       => 'Manajemen Jadwal Persidangan - PA Polewali',
            'activeAdmin' => 'jadwal',
            'jadwal'      => $this->jadwalModel->orderBy('tanggal_sidang', 'DESC')->findAll(),
        ];
        return view('admin/jadwal/index', $data);
    }

    public function store()
    {
        $this->jadwalModel->insert([
            'tanggal_sidang'     => $this->request->getPost('tanggal_sidang'),
            'nomor_perkara'      => $this->request->getPost('nomor_perkara'),
            'ruang_sidang'       => $this->request->getPost('ruang_sidang'),
            'majelis_hakim'      => $this->request->getPost('majelis_hakim'),
            'panitera_pengganti' => $this->request->getPost('panitera_pengganti'),
            'jenis_perkara'      => $this->request->getPost('jenis_perkara'),
            'agenda'             => $this->request->getPost('agenda'),
            'status'             => $this->request->getPost('status') ?: 'Akan Sidang',
        ]);
        return redirect()->to('/admin/jadwal-sidang')->with('success', 'Jadwal sidang berhasil ditambahkan!');
    }

    public function update(int $id)
    {
        $this->jadwalModel->update($id, [
            'tanggal_sidang'     => $this->request->getPost('tanggal_sidang'),
            'nomor_perkara'      => $this->request->getPost('nomor_perkara'),
            'ruang_sidang'       => $this->request->getPost('ruang_sidang'),
            'majelis_hakim'      => $this->request->getPost('majelis_hakim'),
            'panitera_pengganti' => $this->request->getPost('panitera_pengganti'),
            'jenis_perkara'      => $this->request->getPost('jenis_perkara'),
            'agenda'             => $this->request->getPost('agenda'),
            'status'             => $this->request->getPost('status'),
        ]);
        return redirect()->to('/admin/jadwal-sidang')->with('success', 'Jadwal sidang berhasil diperbarui!');
    }

    public function delete(int $id)
    {
        $this->jadwalModel->delete($id);
        return redirect()->to('/admin/jadwal-sidang')->with('success', 'Jadwal sidang berhasil dihapus.');
    }
}
