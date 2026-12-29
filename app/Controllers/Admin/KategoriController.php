<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\KategoriModel;
use App\Models\PostModel;

class KategoriController extends BaseController
{
    protected $kategoriModel;
    protected $postModel;

    public function __construct()
    {
        $this->kategoriModel = new KategoriModel();
        $this->postModel = new PostModel();
    }

    public function index(): string
    {
        $kategoriList = $this->kategoriModel->getAllOrdered();
        
        // Count posts per category
        $db = \Config\Database::connect();
        $counts = [];
        $query = $db->query("SELECT category, COUNT(*) as c FROM posts GROUP BY category")->getResultArray();
        foreach ($query as $row) {
            $counts[$row['category']] = (int)$row['c'];
        }

        $data = [
            'title'        => 'Manajemen Kategori Berita Dinamis - PA Polewali',
            'activeAdmin'  => 'kategori',
            'kategoriList' => $kategoriList,
            'counts'       => $counts,
        ];
        return view('admin/berita/kategori', $data);
    }

    public function store()
    {
        $nama = trim($this->request->getPost('nama_kategori'));
        $slug = url_title($nama, '-', true);

        // Check unique
        $exists = $this->kategoriModel->where('nama_kategori', $nama)->orWhere('slug', $slug)->first();
        if ($exists) {
            return redirect()->back()->with('error', 'Kategori dengan nama tersebut sudah ada.');
        }

        $this->kategoriModel->insert([
            'nama_kategori' => $nama,
            'slug'          => $slug,
            'deskripsi'     => $this->request->getPost('deskripsi'),
            'warna_badge'   => $this->request->getPost('warna_badge') ?: 'success',
        ]);

        return redirect()->to('/admin/kategori')->with('success', 'Kategori baru berhasil ditambahkan secara dinamis!');
    }

    public function update(int $id)
    {
        $nama = trim($this->request->getPost('nama_kategori'));
        $slug = url_title($nama, '-', true);

        $this->kategoriModel->update($id, [
            'nama_kategori' => $nama,
            'slug'          => $slug,
            'deskripsi'     => $this->request->getPost('deskripsi'),
            'warna_badge'   => $this->request->getPost('warna_badge'),
        ]);

        return redirect()->to('/admin/kategori')->with('success', 'Kategori berhasil diperbarui!');
    }

    public function delete(int $id)
    {
        $kat = $this->kategoriModel->find($id);
        if ($kat) {
            // Optional: reassign posts
            $this->kategoriModel->delete($id);
            return redirect()->to('/admin/kategori')->with('success', 'Kategori berhasil dihapus.');
        }
        return redirect()->to('/admin/kategori')->with('error', 'Kategori tidak ditemukan.');
    }
}
