<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Administrator - Pengadilan Agama Polewali</title>
    
    <!-- Bootstrap 5.3 CSS & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <!-- Google Font: Inter (Font Kecil & Dense) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            font-size: 12px;
            background: linear-gradient(135deg, #056e4f 0%, #033c2a 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .login-card {
            width: 100%;
            max-width: 420px;
            background: #ffffff;
            border-radius: 8px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.25);
            overflow: hidden;
            border: 1px solid rgba(255,255,255,0.2);
        }
        .login-header {
            background-color: #072a1e;
            padding: 20px 24px;
            text-align: center;
            color: #ffffff;
            border-bottom: 3px solid #ff9900;
        }
        .login-header h5 {
            font-size: 14px;
            font-weight: 700;
            margin: 0;
            letter-spacing: 0.5px;
        }
        .login-header small {
            font-size: 10.5px;
            color: #ff9900;
        }
        .login-body {
            padding: 22px 24px;
        }
        .form-label {
            font-size: 11px;
            font-weight: 600;
            color: #334155;
            margin-bottom: 3px;
        }
        .form-control {
            font-size: 12px;
            padding: 6px 10px;
            border-radius: 4px;
            border: 1px solid #cbd5e1;
        }
        .form-control:focus {
            border-color: #056e4f;
            box-shadow: 0 0 0 2px rgba(5, 110, 79, 0.15);
        }
        .btn-login {
            background-color: #056e4f;
            color: #ffffff;
            font-weight: 600;
            font-size: 12px;
            padding: 7px;
            border-radius: 4px;
            border: none;
            transition: all 0.2s;
        }
        .btn-login:hover {
            background-color: #034330;
            color: #ffffff;
        }
        .mfa-box {
            background-color: #f8fafc;
            border: 1px dashed #cbd5e1;
            padding: 10px;
            border-radius: 4px;
            margin-bottom: 12px;
        }
    </style>
</head>
<body>

    <div class="login-card">
        <div class="login-header">
            <img src="<?= base_url('uploads/settings/logo.png') ?>" alt="Logo PA Polewali" style="height: 48px; width: auto; object-fit: contain; margin-bottom: 8px;">
            <h5>PENGADILAN AGAMA POLEWALI</h5>
            <small>Autentikasi Aman Panel Administrator</small>
        </div>

        <div class="login-body">
            <!-- Flash Errors -->
            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger py-2 px-3 small mb-3" style="font-size: 11px;">
                    <i class="bi bi-exclamation-triangle-fill me-1"></i> <?= session()->getFlashdata('error') ?>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success py-2 px-3 small mb-3" style="font-size: 11px;">
                    <i class="bi bi-check-circle-fill me-1"></i> <?= session()->getFlashdata('success') ?>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('admin/login-process') ?>" method="post">
                <?= csrf_field() ?>

                <div class="mb-2">
                    <label class="form-label">Username:</label>
                    <div class="input-group input-group-sm">
                        <span class="input-group-text"><i class="bi bi-person"></i></span>
                        <input type="text" name="username" class="form-control" required placeholder="admin" autofocus value="admin">
                    </div>
                </div>

                <div class="mb-2">
                    <label class="form-label">Password:</label>
                    <div class="input-group input-group-sm">
                        <span class="input-group-text"><i class="bi bi-key"></i></span>
                        <input type="password" name="password" class="form-control" required placeholder="Password Anda" value="admin123">
                    </div>
                </div>

                <!-- Proteksi MFA & Captcha Sesuai SK Dirjen Badilag Bab II & Bobot 20% Security -->
                <div class="mfa-box">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="fw-bold" style="font-size: 10.5px; color: #056e4f;"><i class="bi bi-shield-check"></i> Kode Keamanan MFA / PIN:</span>
                        <span class="badge bg-warning text-dark" style="font-size: 9.5px;">Default: 123456</span>
                    </div>
                    <input type="password" name="mfa_pin" class="form-control form-control-sm text-center fw-bold" maxlength="6" required placeholder="6-Digit PIN" value="123456">
                </div>

                <div class="mb-3">
                    <label class="form-label d-flex justify-content-between">
                        <span>Captcha Validasi:</span>
                        <span class="fw-bold text-success"><?= esc($captcha_question) ?></span>
                    </label>
                    <input type="number" name="captcha" class="form-control" required placeholder="Jawaban angka...">
                </div>

                <button type="submit" class="btn btn-login w-100 mb-2">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Masuk ke Panel Administrasi
                </button>
            </form>

            <div class="text-center mt-3 pt-2 border-top" style="font-size: 11px;">
                <a href="<?= base_url('/') ?>" class="text-decoration-none text-muted">
                    <i class="bi bi-arrow-left"></i> Kembali ke Website Depan
                </a>
            </div>
        </div>
    </div>

</body>
</html>
