<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\DokumenSakipModel;

class SakipController extends BaseController
{
    protected $sakipModel;

    public function __construct()
    {
        $this->sakipModel = new DokumenSakipModel();
    }

    public function index(): string
    {
        $kategori = $this->request->getGet('kategori');
        $builder = $this->sakipModel;
        if ($kategori) {
            $builder = $builder->where('kategori', $kategori);
        }
        $data = [
            'title'       => 'Manajemen Dokumen SAKIP & Keuangan - PA Polewali',
            'activeAdmin' => 'sakip',
            'selectedKat' => $kategori,
            'dokumen'     => $builder->orderBy('tahun', 'DESC')->findAll(),
        ];
        return view('admin/sakip/index', $data);
    }

    public function store()
    {
        $this->sakipModel->insert([
            'kategori'   => $this->request->getPost('kategori'),
            'judul'      => $this->request->getPost('judul'),
            'tahun'      => $this->request->getPost('tahun'),
            'file_url'   => $this->request->getPost('file_url') ?: 'dokumen-resmi.pdf',
            'keterangan' => $this->request->getPost('keterangan'),
            'urutan'     => (int)$this->request->getPost('urutan') ?: 1,
        ]);
        return redirect()->to('/admin/sakip')->with('success', 'Dokumen SAKIP / Keuangan berhasil ditambahkan!');
    }

    public function update(int $id)
    {
        $this->sakipModel->update($id, [
            'kategori'   => $this->request->getPost('kategori'),
            'judul'      => $this->request->getPost('judul'),
            'tahun'      => $this->request->getPost('tahun'),
            'file_url'   => $this->request->getPost('file_url'),
            'keterangan' => $this->request->getPost('keterangan'),
        ]);
        return redirect()->to('/admin/sakip')->with('success', 'Dokumen berhasil diperbarui!');
    }

    public function delete(int $id)
    {
        $this->sakipModel->delete($id);
        return redirect()->to('/admin/sakip')->with('success', 'Dokumen berhasil dihapus.');
    }
}
