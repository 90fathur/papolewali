<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\InovasiModel;

class InovasiController extends BaseController
{
    protected $inovasiModel;

    public function __construct()
    {
        $this->inovasiModel = new InovasiModel();
    }

    public function index(): string
    {
        $data = [
            'title'       => 'Manajemen Inovasi Satuan Kerja - PA Polewali',
            'activeAdmin' => 'inovasi',
            'inovasi'     => $this->inovasiModel->orderBy('urutan', 'ASC')->findAll(),
        ];
        return view('admin/inovasi/index', $data);
    }

    public function store()
    {
        $this->inovasiModel->insert([
            'nama_aplikasi' => $this->request->getPost('nama_aplikasi'),
            'singkatan'     => $this->request->getPost('singkatan'),
            'deskripsi'     => $this->request->getPost('deskripsi'),
            'icon'          => $this->request->getPost('icon') ?: 'bi-laptop',
            'url_aplikasi'  => $this->request->getPost('url_aplikasi'),
            'urutan'        => (int)$this->request->getPost('urutan') ?: 1,
        ]);
        return redirect()->to('/admin/inovasi')->with('success', 'Inovasi satker berhasil ditambahkan!');
    }

    public function update(int $id)
    {
        $this->inovasiModel->update($id, [
            'nama_aplikasi' => $this->request->getPost('nama_aplikasi'),
            'singkatan'     => $this->request->getPost('singkatan'),
            'deskripsi'     => $this->request->getPost('deskripsi'),
            'icon'          => $this->request->getPost('icon'),
            'url_aplikasi'  => $this->request->getPost('url_aplikasi'),
        ]);
        return redirect()->to('/admin/inovasi')->with('success', 'Inovasi berhasil diperbarui!');
    }

    public function delete(int $id)
    {
        $this->inovasiModel->delete($id);
        return redirect()->to('/admin/inovasi')->with('success', 'Inovasi berhasil dihapus.');
    }
}
