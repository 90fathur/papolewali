<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\RoleModel;

class RoleController extends BaseController
{
    protected $roleModel;

    // Available modules in the application
    public static array $availableModules = [
        'dashboard'   => 'Dashboard Ringkasan',
        'berita'      => 'Berita & Artikel',
        'kategori'    => 'Kategori Berita Dinamis',
        'jadwal'      => 'Jadwal Persidangan',
        'ghaib'       => 'Panggilan Ghaib (Relaas)',
        'statistik'   => 'Statistik Perkara Bulanan',
        'sakip'       => 'Dokumen SAKIP & Keuangan',
        'lhkpn'       => 'Transparansi LHKPN',
        'pegawai'     => 'Aparatur & Pimpinan',
        'inovasi'     => 'Inovasi Satuan Kerja',
        'ppid'        => 'Permohonan Informasi (PPID)',
        'pengaduan'   => 'Pengaduan Masyarakat (SIWAS)',
        'survei'      => 'Survei Kepuasan (SKM/SPAK)',
        'slider'      => 'Banner Slider Digital',
        'pengaturan'  => 'Pengaturan Website',
        'halaman'     => 'Halaman Menu Dinamis',
        'users'       => 'Manajemen Pengguna',
        'roles'       => 'Peran & Hak Akses',
    ];

    public function __construct()
    {
        $this->roleModel = new RoleModel();
    }

    public function index(): string
    {
        $roles = $this->roleModel->findAll();
        $data = [
            'title'            => 'Peran & Manajemen Hak Akses Dinamis - PA Polewali',
            'activeAdmin'      => 'roles',
            'roles'            => $roles,
            'availableModules' => self::$availableModules,
        ];
        return view('admin/users/roles', $data);
    }

    public function store()
    {
        $nama = trim($this->request->getPost('nama_role'));
        $permissions = $this->request->getPost('permissions') ?: ['dashboard'];

        $this->roleModel->insert([
            'nama_role'   => $nama,
            'deskripsi'   => $this->request->getPost('deskripsi'),
            'permissions' => json_encode(array_values($permissions)),
        ]);

        return redirect()->to('/admin/roles')->with('success', 'Peran baru dengan hak akses dinamis berhasil dibuat!');
    }

    public function update(int $id)
    {
        $permissions = $this->request->getPost('permissions') ?: ['dashboard'];

        $this->roleModel->update($id, [
            'nama_role'   => trim($this->request->getPost('nama_role')),
            'deskripsi'   => $this->request->getPost('deskripsi'),
            'permissions' => json_encode(array_values($permissions)),
        ]);

        return redirect()->to('/admin/roles')->with('success', 'Hak akses peran berhasil diperbarui!');
    }

    public function delete(int $id)
    {
        if ($id === 1) {
            return redirect()->to('/admin/roles')->with('error', 'Peran Superadmin tidak dapat dihapus.');
        }
        $this->roleModel->delete($id);
        return redirect()->to('/admin/roles')->with('success', 'Peran berhasil dihapus.');
    }
}
