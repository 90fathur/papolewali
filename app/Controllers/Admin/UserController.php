<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Models\RoleModel;

class UserController extends BaseController
{
    protected $userModel;
    protected $roleModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->roleModel = new RoleModel();
    }

    public function index(): string
    {
        $users = $this->userModel->findAll();
        $roles = $this->roleModel->findAll();

        $roleMap = [];
        foreach ($roles as $r) {
            $roleMap[$r['id']] = $r['nama_role'];
        }

        $data = [
            'title'       => 'Manajemen Pengguna & Akses - PA Polewali',
            'activeAdmin' => 'users',
            'users'       => $users,
            'roles'       => $roles,
            'roleMap'     => $roleMap,
        ];
        return view('admin/users/index', $data);
    }

    public function store()
    {
        $username = trim($this->request->getPost('username'));
        $email    = trim($this->request->getPost('email'));

        $exists = $this->userModel->where('username', $username)->orWhere('email', $email)->first();
        if ($exists) {
            return redirect()->back()->with('error', 'Username atau Email sudah terdaftar.');
        }

        $password = $this->request->getPost('password') ?: 'admin123';
        $roleId   = (int)$this->request->getPost('role_id') ?: 2;
        $roleObj  = $this->roleModel->find($roleId);
        $roleName = $roleObj ? $roleObj['nama_role'] : 'admin';

        $this->userModel->insert([
            'username'      => $username,
            'password_hash' => password_hash($password, PASSWORD_BCRYPT),
            'nama_lengkap'  => $this->request->getPost('nama_lengkap'),
            'email'         => $email,
            'role'          => ($roleId === 1) ? 'superadmin' : 'admin',
            'role_id'       => $roleId,
            'mfa_pin'       => $this->request->getPost('mfa_pin') ?: '123456',
            'status'        => (int)$this->request->getPost('status') ?: 1,
        ]);

        return redirect()->to('/admin/users')->with('success', 'Pengguna baru berhasil ditambahkan secara dinamis!');
    }

    public function update(int $id)
    {
        $user = $this->userModel->find($id);
        if (!$user) {
            return redirect()->to('/admin/users')->with('error', 'Pengguna tidak ditemukan.');
        }

        $updateData = [
            'nama_lengkap' => $this->request->getPost('nama_lengkap'),
            'email'        => $this->request->getPost('email'),
            'role_id'      => (int)$this->request->getPost('role_id'),
            'mfa_pin'      => $this->request->getPost('mfa_pin'),
            'status'       => (int)$this->request->getPost('status'),
        ];

        $newPassword = trim($this->request->getPost('password') ?? '');
        if (!empty($newPassword)) {
            $updateData['password_hash'] = password_hash($newPassword, PASSWORD_BCRYPT);
        }

        $this->userModel->update($id, $updateData);
        return redirect()->to('/admin/users')->with('success', 'Data pengguna berhasil diperbarui!');
    }

    public function delete(int $id)
    {
        if ($id === 1) {
            return redirect()->to('/admin/users')->with('error', 'Superadmin utama tidak dapat dihapus.');
        }
        $this->userModel->delete($id);
        return redirect()->to('/admin/users')->with('success', 'Pengguna berhasil dihapus.');
    }
}
