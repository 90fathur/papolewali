<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PpidModel;
use App\Models\PengaduanModel;

class PpidPengaduanController extends BaseController
{
    public function ppidIndex(): string
    {
        $ppidModel = new PpidModel();
        $data = [
            'title'       => 'Pengelolaan Permohonan Informasi (PPID) - PA Polewali',
            'activeAdmin' => 'ppid',
            'permohonan'  => $ppidModel->orderBy('created_at', 'DESC')->findAll(),
        ];
        return view('admin/layanan/ppid', $data);
    }

    public function ppidUpdate(int $id)
    {
        $ppidModel = new PpidModel();
        $ppidModel->update($id, [
            'status'           => $this->request->getPost('status'),
            'alasan_penolakan' => $this->request->getPost('alasan_penolakan'),
        ]);
        return redirect()->to('/admin/ppid')->with('success', 'Status permohonan informasi PPID berhasil diperbarui!');
    }

    public function pengaduanIndex(): string
    {
        $pengaduanModel = new PengaduanModel();
        $data = [
            'title'       => 'Pengelolaan Pengaduan Masyarakat (SIWAS MARI) - PA Polewali',
            'activeAdmin' => 'pengaduan',
            'pengaduan'   => $pengaduanModel->orderBy('created_at', 'DESC')->findAll(),
        ];
        return view('admin/layanan/pengaduan', $data);
    }

    public function pengaduanUpdate(int $id)
    {
        $pengaduanModel = new PengaduanModel();
        $pengaduanModel->update($id, [
            'status'          => $this->request->getPost('status'),
            'tindak_lanjut'   => $this->request->getPost('tindak_lanjut'),
            'hukuman_disiplin'=> $this->request->getPost('hukuman_disiplin'),
        ]);
        return redirect()->to('/admin/pengaduan')->with('success', 'Status pengaduan berhasil diperbarui!');
    }
}
