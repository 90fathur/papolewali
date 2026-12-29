<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\LhkpnModel;

class LhkpnController extends BaseController
{
    protected $lhkpnModel;

    public function __construct()
    {
        $this->lhkpnModel = new LhkpnModel();
    }

    public function index(): string
    {
        $data = [
            'title'       => 'Manajemen Transparansi LHKPN - PA Polewali',
            'activeAdmin' => 'lhkpn',
            'lhkpn'       => $this->lhkpnModel->orderBy('tahun', 'DESC')->findAll(),
        ];
        return view('admin/lhkpn/index', $data);
    }

    public function store()
    {
        $this->lhkpnModel->insert([
            'nama_pejabat'      => $this->request->getPost('nama_pejabat'),
            'jabatan'           => $this->request->getPost('jabatan'),
            'tahun'             => (int)$this->request->getPost('tahun'),
            'file_url'          => $this->request->getPost('file_url') ?: 'ikhtisar-lhkpn.pdf',
            'status_verifikasi' => $this->request->getPost('status_verifikasi') ?: 'Terverifikasi KPK Lengkap',
        ]);
        return redirect()->to('/admin/lhkpn')->with('success', 'Data LHKPN pejabat berhasil ditambahkan!');
    }

    public function update(int $id)
    {
        $this->lhkpnModel->update($id, [
            'nama_pejabat'      => $this->request->getPost('nama_pejabat'),
            'jabatan'           => $this->request->getPost('jabatan'),
            'tahun'             => (int)$this->request->getPost('tahun'),
            'status_verifikasi' => $this->request->getPost('status_verifikasi'),
        ]);
        return redirect()->to('/admin/lhkpn')->with('success', 'Data LHKPN berhasil diperbarui!');
    }

    public function delete(int $id)
    {
        $this->lhkpnModel->delete($id);
        return redirect()->to('/admin/lhkpn')->with('success', 'Data LHKPN berhasil dihapus.');
    }
}
