<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PanggilanGhaibModel;

class PanggilanGhaibController extends BaseController
{
    protected $ghaibModel;

    public function __construct()
    {
        $this->ghaibModel = new PanggilanGhaibModel();
    }

    public function index(): string
    {
        $data = [
            'title'       => 'Manajemen Panggilan Ghaib - PA Polewali',
            'activeAdmin' => 'ghaib',
            'panggilan'   => $this->ghaibModel->orderBy('tanggal_sidang', 'DESC')->findAll(),
        ];
        return view('admin/ghaib/index', $data);
    }

    public function store()
    {
        $this->ghaibModel->insert([
            'nomor_perkara'  => $this->request->getPost('nomor_perkara'),
            'nama_tergugat'  => $this->request->getPost('nama_tergugat'),
            'nama_penggugat' => $this->request->getPost('nama_penggugat'),
            'alamat_terakhir'=> $this->request->getPost('alamat_terakhir'),
            'tanggal_sidang' => $this->request->getPost('tanggal_sidang'),
            'dokumen_relaas' => $this->request->getPost('dokumen_relaas') ?: 'relaas-panggilan.pdf',
            'keterangan'     => $this->request->getPost('keterangan'),
            'status'         => $this->request->getPost('status') ?: 'Aktif',
        ]);
        return redirect()->to('/admin/panggilan-ghaib')->with('success', 'Data panggilan ghaib berhasil ditambahkan!');
    }

    public function update(int $id)
    {
        $this->ghaibModel->update($id, [
            'nomor_perkara'  => $this->request->getPost('nomor_perkara'),
            'nama_tergugat'  => $this->request->getPost('nama_tergugat'),
            'nama_penggugat' => $this->request->getPost('nama_penggugat'),
            'alamat_terakhir'=> $this->request->getPost('alamat_terakhir'),
            'tanggal_sidang' => $this->request->getPost('tanggal_sidang'),
            'keterangan'     => $this->request->getPost('keterangan'),
            'status'         => $this->request->getPost('status'),
        ]);
        return redirect()->to('/admin/panggilan-ghaib')->with('success', 'Data panggilan ghaib berhasil diperbarui!');
    }

    public function delete(int $id)
    {
        $this->ghaibModel->delete($id);
        return redirect()->to('/admin/panggilan-ghaib')->with('success', 'Data panggilan ghaib berhasil dihapus.');
    }
}
