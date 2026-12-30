<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AdminFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = service('session');
        if (!$session->get('logged_in')) {
            return redirect()->to('/admin/login')->with('error', 'Silakan masuk terlebih dahulu untuk mengakses panel administrasi.');
        }

        // Dynamic Role-Based Access Control (RBAC)
        $roleId = (int)($session->get('role_id') ?? 1);
        if ($roleId !== 1) { // 1 is Superadmin with unrestricted access
            $roleModel = new \App\Models\RoleModel();
            $permissions = $roleModel->getPermissions($roleId);

            $uri = $request->getUri();
            $segments = $uri->getSegments();
            $adminIdx = array_search('admin', $segments);
            if ($adminIdx !== false && isset($segments[$adminIdx + 1])) {
                $module = $segments[$adminIdx + 1];
                $moduleKey = match($module) {
                    'berita' => 'berita',
                    'kategori' => 'kategori',
                    'jadwal-sidang' => 'jadwal',
                    'panggilan-ghaib' => 'ghaib',
                    'statistik-perkara' => 'statistik',
                    'sakip' => 'sakip',
                    'lhkpn' => 'lhkpn',
                    'pegawai' => 'pegawai',
                    'inovasi' => 'inovasi',
                    'ppid' => 'ppid',
                    'pengaduan' => 'pengaduan',
                    'survei' => 'survei',
                    'slider' => 'slider',
                    'pengaturan' => 'pengaturan',
                    'halaman' => 'halaman',
                    'users' => 'users',
                    'roles' => 'roles',
                    default => 'dashboard'
                };

                if ($moduleKey !== 'dashboard' && !in_array($moduleKey, $permissions) && !in_array('*', $permissions)) {
                    return redirect()->to('/admin/dashboard')->with('error', 'Akses Ditolak: Peran akun Anda tidak memiliki izin untuk mengakses modul ' . esc($moduleKey));
                }
            }
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Do nothing
    }
}
