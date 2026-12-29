<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;

class Auth extends BaseController
{
    public function login()
    {
        if ($this->session->get('logged_in')) {
            return redirect()->to('/admin/dashboard');
        }

        // Generate simple math captcha
        $num1 = rand(1, 9);
        $num2 = rand(1, 9);
        $this->session->set('captcha_answer', $num1 + $num2);

        $data = [
            'title' => 'Login Admin - Pengadilan Agama Polewali',
            'captcha_question' => "$num1 + $num2 = ?",
            'error' => $this->session->getFlashdata('error'),
            'rate_limit' => $this->session->get('login_attempts') ?? 0
        ];

        return view('admin/login', $data);
    }

    public function processLogin()
    {
        $attempts = (int) $this->session->get('login_attempts');
        if ($attempts >= 5) {
            $lockTime = $this->session->get('lock_time');
            if ($lockTime && (time() - $lockTime) < 300) {
                $sisa = 300 - (time() - $lockTime);
                return redirect()->back()->with('error', "Terlalu banyak percobaan gagal. Akun dikunci sementara. Silakan tunggu $sisa detik lagi.");
            } else {
                $this->session->remove('login_attempts');
                $this->session->remove('lock_time');
            }
        }

        $username = trim($this->request->getPost('username') ?? '');
        $password = trim($this->request->getPost('password') ?? '');
        $mfaPin   = trim($this->request->getPost('mfa_pin') ?? '');
        $captcha  = trim($this->request->getPost('captcha') ?? '');
        $expectedCaptcha = (string) $this->session->get('captcha_answer');

        if ($captcha !== $expectedCaptcha) {
            $this->session->set('login_attempts', $attempts + 1);
            return redirect()->back()->with('error', 'Jawaban Captcha salah. Silakan coba lagi.');
        }

        $userModel = new UserModel();
        $user = $userModel->where('username', $username)->first();

        if (!$user || !password_verify($password, $user['password_hash'])) {
            $this->session->set('login_attempts', $attempts + 1);
            if ($attempts + 1 >= 5) {
                $this->session->set('lock_time', time());
            }
            return redirect()->back()->with('error', 'Username atau Password salah.');
        }

        // MFA PIN Verification (SK Dirjen Badilag Bab II & Bobot 20% Security)
        if (!empty($user['mfa_pin']) && $mfaPin !== $user['mfa_pin']) {
            return redirect()->back()->with('error', 'Kode Verifikasi MFA / PIN Pengamanan salah.');
        }

        // Login successful: reset attempts
        $this->session->remove('login_attempts');
        $this->session->remove('lock_time');

        // Set user session
        $this->session->set([
            'user_id'   => $user['id'],
            'username'  => $user['username'],
            'nama'      => $user['nama_lengkap'],
            'role'      => $user['role'],
            'role_id'   => (int)($user['role_id'] ?? 1),
            'logged_in' => true
        ]);

        $userModel->update($user['id'], ['last_login' => date('Y-m-d H:i:s')]);

        return redirect()->to('/admin/dashboard')->with('success', 'Selamat datang kembali, ' . esc($user['nama_lengkap']));
    }

    public function logout()
    {
        $this->session->destroy();
        return redirect()->to('/admin/login')->with('success', 'Anda telah berhasil keluar dari sistem.');
    }
}
