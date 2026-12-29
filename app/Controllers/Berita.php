<?php

namespace App\Controllers;

use App\Models\PostModel;
use App\Models\InovasiModel;
use App\Models\KategoriModel;

class Berita extends BaseController
{
    public function index(): string
    {
        $this->visitorModel->logVisit('/berita');
        $postModel = new PostModel();
        $kategoriModel = new KategoriModel();

        $kategori = $this->request->getGet('kategori');

        $data = $this->getCommonData();
        $data['title'] = 'Kabar Berita & Publikasi - Pengadilan Agama Polewali';
        $data['activeMenu'] = 'berita';
        $data['selectedKategori'] = $kategori;
        $data['kategoriList'] = $kategoriModel->getAllOrdered();

        $builder = $postModel->where('status', 'publish');
        if ($kategori) {
            $builder->where('category', $kategori);
        }
        $data['posts'] = $builder->orderBy('published_at', 'DESC')->paginate(9);
        $data['pager'] = $postModel->pager;

        return view('frontend/berita/index', $data);
    }

    public function detail(string $slug): string
    {
        $postModel = new PostModel();
        $post = $postModel->getBySlug($slug);

        if (!$post) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Berita atau artikel tidak ditemukan.');
        }

        // Increment view count
        $postModel->update($post['id'], ['views' => (int)$post['views'] + 1]);
        $post['views'] = (int)$post['views'] + 1;

        $this->visitorModel->logVisit('/berita/' . $slug);

        $data = $this->getCommonData();
        $data['title'] = $post['title'] . ' - Pengadilan Agama Polewali';
        $data['activeMenu'] = 'berita';
        $data['post'] = $post;
        $data['recentPosts'] = $postModel->where('id !=', $post['id'])->where('status', 'publish')->orderBy('published_at', 'DESC')->findAll(5);

        return view('frontend/berita/detail', $data);
    }

    public function pengumuman(): string
    {
        $this->visitorModel->logVisit('/pengumuman');
        $postModel = new PostModel();

        $data = $this->getCommonData();
        $data['title'] = 'Pengumuman Resmi - Pengadilan Agama Polewali';
        $data['activeMenu'] = 'berita';
        $data['pengumuman'] = $postModel->getPublished(20, 'Pengumuman');

        return view('frontend/berita/pengumuman', $data);
    }

    public function inovasi(): string
    {
        $this->visitorModel->logVisit('/inovasi');
        $inovasiModel = new InovasiModel();
        $postModel = new PostModel();

        $data = $this->getCommonData();
        $data['title'] = 'Ruang Inovasi Pelayanan Publik - PA Polewali';
        $data['activeMenu'] = 'berita';
        $data['inovasiList'] = $inovasiModel->getAllOrdered();
        $data['artikelInovasi'] = $postModel->getPublished(10, 'Inovasi');

        return view('frontend/berita/inovasi', $data);
    }

    public function galeri(): string
    {
        $this->visitorModel->logVisit('/galeri');
        $data = $this->getCommonData();
        $data['title'] = 'Galeri Foto & Infografis Pelayanan - PA Polewali';
        $data['activeMenu'] = 'berita';
        return view('frontend/berita/galeri', $data);
    }

    public function search(): string
    {
        $q = trim($this->request->getGet('q') ?? '');
        $this->visitorModel->logVisit('/search?q=' . urlencode($q));

        $postModel = new PostModel();
        $results = [];

        if (!empty($q)) {
            $results = $postModel->where('status', 'publish')
                ->groupStart()
                    ->like('title', $q)
                    ->orLike('content', $q)
                ->groupEnd()
                ->orderBy('published_at', 'DESC')
                ->findAll(20);
        }

        $data = $this->getCommonData();
        $data['title'] = 'Pencarian: ' . esc($q) . ' - Pengadilan Agama Polewali';
        $data['activeMenu'] = 'beranda';
        $data['query'] = $q;
        $data['results'] = $results;

        return view('frontend/berita/search', $data);
    }
}
