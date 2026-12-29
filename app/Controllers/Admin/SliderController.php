<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\SliderModel;

class SliderController extends BaseController
{
    protected $sliderModel;

    public function __construct()
    {
        $this->sliderModel = new SliderModel();
    }

    public function index(): string
    {
        $sliders = $this->sliderModel->orderBy('urutan', 'ASC')->findAll();
        $data = [
            'title'       => 'Manajemen Banner Slider Depan - PA Polewali',
            'activeAdmin' => 'slider',
            'sliders'     => $sliders,
        ];
        return view('admin/slider/index', $data);
    }

    public function store()
    {
        $this->sliderModel->insert([
            'title'     => $this->request->getPost('title'),
            'subtitle'  => $this->request->getPost('subtitle'),
            'image'     => 'slider-default.jpg',
            'link_url'  => $this->request->getPost('link_url') ?: '/profil/visi-misi',
            'urutan'    => (int)$this->request->getPost('urutan') ?: 1,
            'is_active' => (int)$this->request->getPost('is_active') ?: 1,
        ]);
        return redirect()->to('/admin/slider')->with('success', 'Slide banner baru berhasil ditambahkan!');
    }

    public function update(int $id)
    {
        $this->sliderModel->update($id, [
            'title'     => $this->request->getPost('title'),
            'subtitle'  => $this->request->getPost('subtitle'),
            'link_url'  => $this->request->getPost('link_url'),
            'urutan'    => (int)$this->request->getPost('urutan'),
            'is_active' => (int)$this->request->getPost('is_active'),
        ]);
        return redirect()->to('/admin/slider')->with('success', 'Slide banner berhasil diperbarui!');
    }

    public function delete(int $id)
    {
        $this->sliderModel->delete($id);
        return redirect()->to('/admin/slider')->with('success', 'Slide banner berhasil dihapus.');
    }
}
