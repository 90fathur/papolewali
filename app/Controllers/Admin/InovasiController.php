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
        $url = trim((string) $this->request->getPost('url_aplikasi'));
        $isExternal = preg_match('/^https?:\/\//i', $url) ? 1 : 0;
        $this->inovasiModel->insert([
            'nama_aplikasi' => trim((string) $this->request->getPost('nama_aplikasi')),
            'singkatan'     => trim((string) $this->request->getPost('singkatan')),
            'deskripsi'     => trim((string) $this->request->getPost('deskripsi')),
            'icon'          => trim((string) $this->request->getPost('icon')) ?: 'bi-laptop',
            'url_aplikasi'  => $url,
            'is_external'   => $isExternal,
            'urutan'        => (int) $this->request->getPost('urutan') ?: 1,
        ]);
        return redirect()->to(base_url('admin/inovasi'))->with('success', 'Inovasi satker berhasil ditambahkan!');
    }

    public function update(int $id)
    {
        $existing = $this->inovasiModel->find($id);
        if (!$existing) {
            return redirect()->to(base_url('admin/inovasi'))->with('error', 'Data inovasi tidak ditemukan.');
        }

        $url = trim((string) $this->request->getPost('url_aplikasi'));
        $isExternal = preg_match('/^https?:\/\//i', $url) ? 1 : 0;
        $this->inovasiModel->update($id, [
            'nama_aplikasi' => trim((string) $this->request->getPost('nama_aplikasi')),
            'singkatan'     => trim((string) $this->request->getPost('singkatan')),
            'deskripsi'     => trim((string) $this->request->getPost('deskripsi')),
            'icon'          => trim((string) $this->request->getPost('icon')) ?: 'bi-laptop',
            'url_aplikasi'  => $url,
            'is_external'   => $isExternal,
            'urutan'        => (int) $this->request->getPost('urutan') ?: (int) ($existing['urutan'] ?? 1),
        ]);
        return redirect()->to(base_url('admin/inovasi'))->with('success', 'Inovasi berhasil diperbarui!');
    }

    public function delete(int $id)
    {
        $this->inovasiModel->delete($id);
        return redirect()->to(base_url('admin/inovasi'))->with('success', 'Inovasi berhasil dihapus.');
    }
}
