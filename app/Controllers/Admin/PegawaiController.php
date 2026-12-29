<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PegawaiModel;

class PegawaiController extends BaseController
{
    protected $pegawaiModel;

    public function __construct()
    {
        $this->pegawaiModel = new PegawaiModel();
    }

    public function index(): string
    {
        $data = [
            'title'       => 'Manajemen Aparatur & Pimpinan - PA Polewali',
            'activeAdmin' => 'pegawai',
            'pegawai'     => $this->pegawaiModel->orderBy('urutan', 'ASC')->findAll(),
        ];
        return view('admin/pegawai/index', $data);
    }

    public function store()
    {
        $this->pegawaiModel->insert([
            'nama'                => $this->request->getPost('nama'),
            'nip'                 => $this->request->getPost('nip'),
            'jabatan'             => $this->request->getPost('jabatan'),
            'kategori'            => $this->request->getPost('kategori'),
            'pangkat_gol'         => $this->request->getPost('pangkat_gol'),
            'tmt_jabatan'         => $this->request->getPost('tmt_jabatan'),
            'tmt_bekerja'         => $this->request->getPost('tmt_bekerja'),
            'pendidikan_terakhir' => $this->request->getPost('pendidikan_terakhir'),
            'riwayat_jabatan'     => $this->request->getPost('riwayat_jabatan'),
            'foto'                => 'default-pegawai.jpg',
            'urutan'              => (int)$this->request->getPost('urutan') ?: 1,
        ]);
        return redirect()->to('/admin/pegawai')->with('success', 'Data aparatur berhasil ditambahkan!');
    }

    public function update(int $id)
    {
        $this->pegawaiModel->update($id, [
            'nama'                => $this->request->getPost('nama'),
            'nip'                 => $this->request->getPost('nip'),
            'jabatan'             => $this->request->getPost('jabatan'),
            'kategori'            => $this->request->getPost('kategori'),
            'pangkat_gol'         => $this->request->getPost('pangkat_gol'),
            'tmt_jabatan'         => $this->request->getPost('tmt_jabatan'),
            'pendidikan_terakhir' => $this->request->getPost('pendidikan_terakhir'),
            'riwayat_jabatan'     => $this->request->getPost('riwayat_jabatan'),
        ]);
        return redirect()->to('/admin/pegawai')->with('success', 'Data aparatur berhasil diperbarui!');
    }

    public function delete(int $id)
    {
        $this->pegawaiModel->delete($id);
        return redirect()->to('/admin/pegawai')->with('success', 'Data aparatur berhasil dihapus.');
    }
}
