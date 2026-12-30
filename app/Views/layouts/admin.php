<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Panel Administrasi - PA Polewali Kelas I B') ?></title>
    
    <!-- Favicon Dinamis -->
    <link rel="shortcut icon" href="<?= base_url('uploads/settings/logo.png') ?>" type="image/png">

    <!-- Bootstrap 5.3 CSS & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <!-- Google Font: Inter (Crisp & Dense) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Summernote Rich Text Editor CSS -->
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">

    <!-- TAMPILAN ADMIN DENGAN FONT KECIL & DESAIN DENSE / ENTERPRISE (SESUAI PERMINTAAN USER) -->
    <style>
        :root {
            --admin-primary: #056e4f;
            --admin-primary-dark: #033c2a;
            --admin-secondary: #ff9900;
            --admin-bg: #f1f5f9;
            --admin-sidebar-bg: #0d281e;
            --admin-sidebar-text: #cbd5e1;
            /* FONT KECIL RESMI */
            --admin-font-size: 12px;
            --admin-font-small: 11px;
            --admin-font-title: 14px;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            font-size: var(--admin-font-size);
            background-color: var(--admin-bg);
            color: #1e293b;
            margin: 0;
            padding: 0;
            line-height: 1.45;
        }

        /* Sidebar Styling (Compact / Font Kecil) */
        html, body {
            overflow-x: hidden;
        }
        body.sidebar-open {
            overflow: hidden;
        }
        .admin-sidebar {
            width: 230px;
            height: 100vh;
            background-color: var(--admin-sidebar-bg);
            color: var(--admin-sidebar-text);
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            z-index: 1050;
            transition: transform 0.25s ease;
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
            overflow-y: auto;
            -webkit-overflow-scrolling: touch;
        }
        .sidebar-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.55);
            z-index: 1040;
            backdrop-filter: blur(1px);
        }
        .sidebar-backdrop.show {
            display: block;
        }
        .admin-sidebar-brand {
            padding: 12px 14px;
            background-color: #061c14;
            border-bottom: 2px solid var(--admin-secondary);
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .admin-sidebar-brand h6 {
            margin: 0;
            font-size: 11.5px;
            font-weight: 700;
            color: #ffffff;
            line-height: 1.2;
            letter-spacing: 0.3px;
        }
        .admin-sidebar-brand small {
            font-size: 9.5px;
            color: var(--admin-secondary);
            display: block;
        }
        .sidebar-section-title {
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: #64748b;
            padding: 10px 14px 4px 14px;
            font-weight: 700;
        }
        .admin-nav-item {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        .admin-nav-link {
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 7px 14px;
            color: #cbd5e1;
            text-decoration: none;
            font-size: 11.5px;
            font-weight: 500;
            border-left: 3px solid transparent;
            transition: all 0.15s ease;
        }
        .admin-nav-link i {
            font-size: 13px;
            width: 16px;
            text-align: center;
            color: #94a3b8;
        }
        .admin-nav-link:hover {
            color: #ffffff;
            background-color: rgba(255, 255, 255, 0.06);
            border-left-color: var(--admin-secondary);
        }
        .admin-nav-link:hover i {
            color: var(--admin-secondary);
        }
        .admin-nav-link.active {
            color: #ffffff;
            background-color: rgba(5, 110, 79, 0.45);
            border-left-color: var(--admin-secondary);
            font-weight: 600;
        }
        .admin-nav-link.active i {
            color: var(--admin-secondary);
        }

        /* Topbar Header */
        .admin-topbar {
            height: 46px;
            background-color: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            position: fixed;
            top: 0;
            right: 0;
            left: 230px;
            z-index: 1020;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            padding: 0 18px;
            transition: left 0.25s ease;
        }
        .sidebar-toggle-btn {
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #0f172a;
            border-radius: 4px;
            padding: 3px 7px;
            font-size: 16px;
            line-height: 1;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .sidebar-toggle-btn:hover {
            background: #f1f5f9;
            color: var(--admin-primary);
        }
        .topbar-username {
            max-width: 140px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        /* Main Content Wrapper */
        .admin-content-wrapper {
            margin-left: 230px;
            margin-top: 46px;
            padding: 16px 20px;
            min-height: calc(100vh - 46px);
            transition: margin-left 0.25s ease;
            min-width: 0;
        }

        /* Compact Cards & Tables (Font Kecil) */
        .card {
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.03);
            margin-bottom: 16px;
        }
        .card-header {
            background-color: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            padding: 8px 14px;
            font-size: 12.5px;
            font-weight: 700;
            color: #0f172a;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .card-body {
            padding: 12px 14px;
            font-size: var(--admin-font-size);
        }
        .table {
            font-size: 11.5px;
            margin-bottom: 0;
        }
        .table th {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            background-color: #f8fafc;
            color: #475569;
            padding: 6px 8px;
            border-bottom: 2px solid #e2e8f0;
        }
        .table td {
            padding: 6px 8px;
            vertical-align: middle;
            border-bottom: 1px solid #f1f5f9;
        }

        /* Small Buttons & Badges */
        .btn {
            font-size: 11.5px;
            padding: 4px 10px;
            border-radius: 4px;
            font-weight: 500;
        }
        .btn-xs {
            font-size: 10.5px;
            padding: 2px 6px;
            border-radius: 3px;
        }
        .badge {
            font-size: 10px;
            font-weight: 600;
            padding: 3px 6px;
            border-radius: 3px;
        }
        .form-control, .form-select {
            font-size: 11.5px;
            padding: 4px 8px;
            border-radius: 4px;
            border: 1px solid #cbd5e1;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--admin-primary);
            box-shadow: 0 0 0 2px rgba(5, 110, 79, 0.15);
        }
        .form-label {
            font-size: 11px;
            font-weight: 600;
            margin-bottom: 3px;
            color: #334155;
        }

        /* Summernote text editor fine-tuning for compact font */
        .note-editor.note-frame {
            border: 1px solid #cbd5e1;
            border-radius: 4px;
            font-size: 12px;
        }
        .note-toolbar {
            background-color: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            padding: 4px 6px;
        }
        .note-btn {
            font-size: 11px !important;
            padding: 2px 6px !important;
        }

        /* Smooth horizontal scroll for tables on smaller screens */
        .table-responsive {
            -webkit-overflow-scrolling: touch;
        }

        /* Responsive Breakpoints (Tablet & Mobile) */
        @media (max-width: 991.98px) {
            .admin-sidebar {
                transform: translateX(-100%);
                width: 255px;
                max-width: 82vw;
                box-shadow: 4px 0 24px rgba(0, 0, 0, 0.28);
            }
            .admin-sidebar.show {
                transform: translateX(0);
            }
            .admin-nav-link {
                padding: 9px 14px;
            }
            .admin-topbar {
                left: 0;
                padding: 0 12px;
            }
            .admin-content-wrapper {
                margin-left: 0;
                padding: 12px;
            }
            .topbar-username {
                max-width: 95px;
            }
        }

        @media (max-width: 767.98px) {
            .admin-content-wrapper > .d-flex {
                flex-wrap: wrap;
                gap: 8px;
            }
            .card-header {
                flex-wrap: wrap;
                gap: 6px;
                padding: 8px 12px;
            }
            .card-body {
                padding: 10px 12px;
            }
            .table {
                font-size: 11px;
            }
            .table th, .table td {
                padding: 6px;
                white-space: nowrap;
            }
            .note-toolbar {
                display: flex;
                flex-wrap: wrap;
                gap: 2px;
            }
            .modal-dialog {
                margin: 0.75rem;
            }
        }
    </style>
</head>
<body>

    <!-- BACKDROP SIDEBAR MOBILE -->
    <div id="sidebarBackdrop" class="sidebar-backdrop"></div>

    <!-- SIDEBAR PANEL ADMIN (FONT KECIL & COMPACT) -->
    <aside id="adminSidebar" class="admin-sidebar">
        <div class="admin-sidebar-brand d-flex align-items-center justify-content-between gap-2">
            <div class="d-flex align-items-center gap-2 min-w-0">
                <img src="<?= base_url('uploads/settings/logo.png') ?>" alt="Logo PA Polewali" style="height: 32px; width: auto; object-fit: contain; flex-shrink: 0;">
                <div class="min-w-0">
                    <h6>PA POLEWALI KELAS I B</h6>
                    <small>E-Panel Administrasi SK 2026</small>
                </div>
            </div>
            <button type="button" id="btnCloseSidebar" class="btn btn-sm text-light border-0 p-1 d-lg-none" aria-label="Tutup menu" style="font-size: 18px; line-height: 1;">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <div class="sidebar-section-title">Menu Utama</div>
        <ul class="admin-nav-item">
            <li>
                <a href="<?= base_url('admin/dashboard') ?>" class="admin-nav-link <?= ($activeAdmin ?? '') === 'dashboard' ? 'active' : '' ?>">
                    <i class="bi bi-speedometer2"></i> Dashboard Ringkasan
                </a>
            </li>
            <li>
                <a href="<?= base_url('admin/berita') ?>" class="admin-nav-link <?= ($activeAdmin ?? '') === 'berita' ? 'active' : '' ?>">
                    <i class="bi bi-newspaper"></i> Berita & Artikel (Editor)
                </a>
            </li>
            <li>
                <a href="<?= base_url('admin/kategori') ?>" class="admin-nav-link <?= ($activeAdmin ?? '') === 'kategori' ? 'active' : '' ?>">
                    <i class="bi bi-tags"></i> Kategori Berita Dinamis
                </a>
            </li>
            <li>
                <a href="<?= base_url('admin/jadwal-sidang') ?>" class="admin-nav-link <?= ($activeAdmin ?? '') === 'jadwal' ? 'active' : '' ?>">
                    <i class="bi bi-calendar-check"></i> Jadwal Persidangan
                </a>
            </li>
            <li>
                <a href="<?= base_url('admin/panggilan-ghaib') ?>" class="admin-nav-link <?= ($activeAdmin ?? '') === 'ghaib' ? 'active' : '' ?>">
                    <i class="bi bi-megaphone"></i> Panggilan Ghaib
                </a>
            </li>
            <li>
                <a href="<?= base_url('admin/statistik-perkara') ?>" class="admin-nav-link <?= ($activeAdmin ?? '') === 'statistik' ? 'active' : '' ?>">
                    <i class="bi bi-bar-chart-line"></i> Statistik Perkara
                </a>
            </li>
            <li>
                <a href="<?= base_url('admin/slider') ?>" class="admin-nav-link <?= ($activeAdmin ?? '') === 'slider' ? 'active' : '' ?>">
                    <i class="bi bi-images"></i> Banner Slider Digital
                </a>
            </li>
        </ul>

        <div class="sidebar-section-title">Transparansi & SAKIP</div>
        <ul class="admin-nav-item">
            <li>
                <a href="<?= base_url('admin/sakip') ?>" class="admin-nav-link <?= ($activeAdmin ?? '') === 'sakip' ? 'active' : '' ?>">
                    <i class="bi bi-file-earmark-bar-graph"></i> Dokumen SAKIP & Keuangan
                </a>
            </li>
            <li>
                <a href="<?= base_url('admin/lhkpn') ?>" class="admin-nav-link <?= ($activeAdmin ?? '') === 'lhkpn' ? 'active' : '' ?>">
                    <i class="bi bi-person-badge"></i> LHKPN & LHKASN
                </a>
            </li>
            <li>
                <a href="<?= base_url('admin/pegawai') ?>" class="admin-nav-link <?= ($activeAdmin ?? '') === 'pegawai' ? 'active' : '' ?>">
                    <i class="bi bi-people"></i> Aparatur & Profil Pimpinan
                </a>
            </li>
            <li>
                <a href="<?= base_url('admin/inovasi') ?>" class="admin-nav-link <?= ($activeAdmin ?? '') === 'inovasi' ? 'active' : '' ?>">
                    <i class="bi bi-lightbulb"></i> Inovasi Layanan Satker
                </a>
            </li>
        </ul>

        <div class="sidebar-section-title">Layanan Publik & Dumas</div>
        <ul class="admin-nav-item">
            <li>
                <a href="<?= base_url('admin/ppid') ?>" class="admin-nav-link <?= ($activeAdmin ?? '') === 'ppid' ? 'active' : '' ?>">
                    <i class="bi bi-info-circle"></i> Permohonan PPID
                </a>
            </li>
            <li>
                <a href="<?= base_url('admin/pengaduan') ?>" class="admin-nav-link <?= ($activeAdmin ?? '') === 'pengaduan' ? 'active' : '' ?>">
                    <i class="bi bi-exclamation-octagon"></i> Pengaduan (SIWAS)
                </a>
            </li>
            <li>
                <a href="<?= base_url('admin/survei') ?>" class="admin-nav-link <?= ($activeAdmin ?? '') === 'survei' ? 'active' : '' ?>">
                    <i class="bi bi-stars"></i> Rekap Survei (SKM/SPAK)
                </a>
            </li>
        </ul>

        <div class="sidebar-section-title">Sistem & Keamanan</div>
        <ul class="admin-nav-item">
            <li>
                <a href="<?= base_url('admin/users') ?>" class="admin-nav-link <?= ($activeAdmin ?? '') === 'users' ? 'active' : '' ?>">
                    <i class="bi bi-person-gear"></i> Manajemen Pengguna
                </a>
            </li>
            <li>
                <a href="<?= base_url('admin/roles') ?>" class="admin-nav-link <?= ($activeAdmin ?? '') === 'roles' ? 'active' : '' ?>">
                    <i class="bi bi-shield-lock"></i> Peran & Hak Akses (RBAC)
                </a>
            </li>
            <li>
                <a href="<?= base_url('admin/halaman') ?>" class="admin-nav-link <?= ($activeAdmin ?? '') === 'halaman' ? 'active' : '' ?>">
                    <i class="bi bi-file-earmark-richtext"></i> Halaman Menu Dinamis
                </a>
            </li>
            <li>
                <a href="<?= base_url('admin/pengaturan') ?>" class="admin-nav-link <?= ($activeAdmin ?? '') === 'pengaturan' ? 'active' : '' ?>">
                    <i class="bi bi-sliders"></i> Pengaturan Website
                </a>
            </li>
            <li>
                <a href="<?= base_url('/') ?>" target="_blank" class="admin-nav-link text-warning">
                    <i class="bi bi-box-arrow-up-right"></i> Lihat Web Depan
                </a>
            </li>
            <li>
                <a href="<?= base_url('admin/logout') ?>" class="admin-nav-link text-danger" onclick="return confirm('Apakah Anda yakin ingin keluar dari panel admin?');">
                    <i class="bi bi-box-arrow-right"></i> Keluar / Logout
                </a>
            </li>
        </ul>
        <div class="p-3 text-center" style="font-size: 10px; color: #64748b;">
            Version 2.0 CI4 &bull; SINOVA Ready
        </div>
    </aside>

    <!-- TOPBAR ADMIN -->
    <header class="admin-topbar">
        <div class="d-flex align-items-center gap-2 min-w-0">
            <button type="button" id="btnToggleSidebar" class="sidebar-toggle-btn d-lg-none" aria-label="Buka menu navigasi">
                <i class="bi bi-list"></i>
            </button>
            <span class="badge bg-success" style="font-size: 10px;"><i class="bi bi-shield-lock-fill"></i> <span class="d-none d-sm-inline">MFA AKTIF</span></span>
            <span class="text-secondary d-none d-md-inline text-truncate" style="font-size: 11px;">Pengadilan Agama Polewali Kelas I B</span>
        </div>
        <div class="d-flex align-items-center gap-2 gap-sm-3 flex-shrink-0">
            <a href="<?= base_url('/') ?>" target="_blank" class="btn btn-outline-secondary btn-xs" title="Tinjau Situs">
                <i class="bi bi-eye"></i> <span class="d-none d-sm-inline">Tinjau Situs</span>
            </a>
            <div class="d-flex align-items-center gap-1 gap-sm-2" style="font-size: 11.5px;">
                <i class="bi bi-person-circle fs-6 text-success"></i>
                <span class="fw-semibold topbar-username d-none d-sm-inline"><?= esc(session()->get('nama') ?? 'Administrator') ?></span>
                <span class="badge bg-primary text-uppercase d-none d-md-inline"><?= esc(session()->get('role') ?? 'Superadmin') ?></span>
            </div>
            <a href="<?= base_url('admin/logout') ?>" class="text-danger" title="Keluar" style="font-size: 14px;">
                <i class="bi bi-power"></i>
            </a>
        </div>
    </header>

    <!-- CONTENT WRAPPER -->
    <div class="admin-content-wrapper">
        <!-- Flash Alerts -->
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show py-2 px-3 mb-3" role="alert" style="font-size: 11.5px;">
                <i class="bi bi-check-circle-fill me-1"></i> <?= session()->getFlashdata('success') ?>
                <button type="button" class="btn-close py-2" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show py-2 px-3 mb-3" role="alert" style="font-size: 11.5px;">
                <i class="bi bi-exclamation-triangle-fill me-1"></i> <?= session()->getFlashdata('error') ?>
                <button type="button" class="btn-close py-2" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?= $this->renderSection('content') ?>
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Summernote Rich Text Editor JS -->
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
    
    <script>
        $(document).ready(function() {
            // Inisialisasi Summernote Rich Text Editor pada form yang menggunakan textarea berkelas .text-editor
            $('.text-editor').summernote({
                placeholder: 'Tuliskan isi konten berita atau halaman secara lengkap di sini...',
                tabsize: 2,
                height: 280,
                toolbar: [
                    ['style', ['style']],
                    ['font', ['bold', 'italic', 'underline', 'clear']],
                    ['fontname', ['fontname']],
                    ['color', ['color']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['table', ['table']],
                    ['insert', ['link', 'picture', 'video']],
                    ['view', ['fullscreen', 'codeview', 'help']]
                ]
            });
            // Toggle sidebar responsive mobile/tablet
            const sidebar = document.getElementById('adminSidebar');
            const backdrop = document.getElementById('sidebarBackdrop');
            const btnToggle = document.getElementById('btnToggleSidebar');
            const btnClose = document.getElementById('btnCloseSidebar');

            function openSidebar() {
                if (!sidebar || !backdrop) return;
                sidebar.classList.add('show');
                backdrop.classList.add('show');
                document.body.classList.add('sidebar-open');
            }

            function closeSidebar() {
                if (!sidebar || !backdrop) return;
                sidebar.classList.remove('show');
                backdrop.classList.remove('show');
                document.body.classList.remove('sidebar-open');
            }

            if (btnToggle) btnToggle.addEventListener('click', openSidebar);
            if (btnClose) btnClose.addEventListener('click', closeSidebar);
            if (backdrop) backdrop.addEventListener('click', closeSidebar);
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') closeSidebar();
            });
            window.addEventListener('resize', function () {
                if (window.innerWidth >= 992) closeSidebar();
            });
            if (sidebar) {
                sidebar.querySelectorAll('.admin-nav-link').forEach(function (link) {
                    link.addEventListener('click', function () {
                        if (window.innerWidth < 992) closeSidebar();
                    });
                });
            }
        });
    </script>
    <?= $this->renderSection('scripts') ?>
</body>
</html>
