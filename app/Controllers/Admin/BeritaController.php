<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PostModel;
use App\Models\KategoriModel;

class BeritaController extends BaseController
{
    protected $postModel;
    protected $kategoriModel;

    public function __construct()
    {
        $this->postModel = new PostModel();
        $this->kategoriModel = new KategoriModel();
    }

    public function index(): string
    {
        $data = [
            'title'       => 'Manajemen Berita & Publikasi - PA Polewali',
            'activeAdmin' => 'berita',
            'posts'       => $this->postModel->orderBy('published_at', 'DESC')->findAll(),
        ];
        return view('admin/berita/index', $data);
    }

    public function create(): string
    {
        $data = [
            'title'        => 'Tulis Berita / Artikel Baru - PA Polewali',
            'activeAdmin'  => 'berita',
            'kategoriList' => $this->kategoriModel->getAllOrdered(),
        ];
        return view('admin/berita/create', $data);
    }

    public function store()
    {
        $title = trim($this->request->getPost('title'));
        $slug = url_title($title, '-', true) . '-' . time();

        $imageFile = $this->request->getFile('image');
        $imageName = null;
        if ($imageFile && $imageFile->isValid() && !$imageFile->hasMoved()) {
            $imageName = $imageFile->getRandomName();
            $imageFile->move(FCPATH . 'uploads/berita', $imageName);
        }

        $this->postModel->insert([
            'title'        => $title,
            'slug'         => $slug,
            'category'     => $this->request->getPost('category') ?: 'Berita',
            'content'      => $this->request->getPost('content'),
            'image'        => $imageName ?: 'default-news.jpg',
            'status'       => $this->request->getPost('status') ?: 'publish',
            'author_id'    => (int) $this->session->get('user_id') ?: 1,
            'published_at' => $this->request->getPost('published_at') ?: date('Y-m-d H:i:s'),
        ]);

        return redirect()->to('/admin/berita')->with('success', 'Konten berhasil diterbitkan!');
    }

    public function edit(int $id): string
    {
        $post = $this->postModel->find($id);
        if (!$post) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $data = [
            'title'        => 'Edit Konten Publikasi - PA Polewali',
            'activeAdmin'  => 'berita',
            'post'         => $post,
            'kategoriList' => $this->kategoriModel->getAllOrdered(),
        ];
        return view('admin/berita/edit', $data);
    }

    public function update(int $id)
    {
        $post = $this->postModel->find($id);
        if (!$post) {
            return redirect()->to('/admin/berita')->with('error', 'Data tidak ditemukan.');
        }

        $updateData = [
            'title'        => trim($this->request->getPost('title')),
            'category'     => $this->request->getPost('category'),
            'content'      => $this->request->getPost('content'),
            'status'       => $this->request->getPost('status'),
            'published_at' => $this->request->getPost('published_at'),
        ];

        $imageFile = $this->request->getFile('image');
        if ($imageFile && $imageFile->isValid() && !$imageFile->hasMoved()) {
            $imageName = $imageFile->getRandomName();
            $imageFile->move(FCPATH . 'uploads/berita', $imageName);
            $updateData['image'] = $imageName;
        }

        $this->postModel->update($id, $updateData);
        return redirect()->to('/admin/berita')->with('success', 'Konten berhasil diperbarui!');
    }

    public function delete(int $id)
    {
        $this->postModel->delete($id);
        return redirect()->to('/admin/berita')->with('success', 'Konten berhasil dihapus.');
    }
}
