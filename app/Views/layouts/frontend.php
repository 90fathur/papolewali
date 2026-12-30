<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Pengadilan Agama Polewali Kelas I B') ?></title>
    <meta name="description" content="<?= esc($settings['site_tagline'] ?? 'Website Resmi Pengadilan Agama Polewali Kelas I B') ?>">
    <meta name="keywords" content="Pengadilan Agama Polewali, PA Polewali, SIPP PA Polewali, e-Court, Jadwal Sidang Polewali Mandar, Peradilan Agama">
    <meta name="author" content="Tim IT Pengadilan Agama Polewali">

    <!-- Favicon Dinamis -->
    <?php $dynFavicon = !empty($settings['site_logo']) ? $settings['site_logo'] : 'uploads/settings/logo.png'; ?>
    <link rel="shortcut icon" href="<?= base_url(esc($dynFavicon)) ?>" type="image/png">

    <!-- Bootstrap 5.3 CSS & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Playfair+Display:wght@600;700;800&display=swap" rel="stylesheet">

    <!-- Leaflet Map CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

    <style>
        :root {
            --pa-primary: #056e4f;
            --pa-primary-dark: #034330;
            --pa-primary-light: #08946c;
            --pa-secondary: #ff9900;
            --pa-secondary-dark: #e08700;
            --pa-secondary-light: #ffb84d;
            --pa-gold: #d4af37;
            --pa-bg-light: #f8fafc;
            --pa-text-dark: #1e293b;
            --pa-text-muted: #64748b;
            --pa-font-size-base: 15px;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            font-size: var(--pa-font-size-base);
            color: var(--pa-text-dark);
            background-color: var(--pa-bg-light);
            line-height: 1.6;
            transition: all 0.2s ease-in-out;
        }

        h1, h2, h3, h4, .font-serif {
            font-family: 'Playfair Display', Georgia, serif;
        }

        /* Mode Aksesibilitas: High Contrast */
        body.high-contrast {
            background-color: #000000 !important;
            color: #ffffff !important;
        }
        body.high-contrast .navbar,
        body.high-contrast .top-accessibility-bar,
        body.high-contrast .card,
        body.high-contrast .bg-white,
        body.high-contrast footer {
            background-color: #121212 !important;
            color: #ffffff !important;
            border-color: #ffcc00 !important;
        }
        body.high-contrast a,
        body.high-contrast .nav-link {
            color: #ffea00 !important;
        }
        body.high-contrast .btn-primary {
            background-color: #ffcc00 !important;
            color: #000000 !important;
            border-color: #ffcc00 !important;
            font-weight: bold !important;
        }

        /* Mode Grayscale */
        body.grayscale-mode {
            filter: grayscale(100%);
        }

        /* Top Accessibility Toolbar */
        .top-accessibility-bar {
            background-color: var(--pa-primary-dark);
            color: #e2e8f0;
            font-size: 0.78rem;
            padding: 5px 0;
            border-bottom: 2px solid var(--pa-secondary);
        }
        .access-btn {
            background: rgba(255, 255, 255, 0.15);
            color: #ffffff;
            border: 1px solid rgba(255, 255, 255, 0.25);
            padding: 2px 7px;
            font-size: 0.75rem;
            border-radius: 4px;
            transition: all 0.2s;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }
        .access-btn:hover, .access-btn.active {
            background: var(--pa-secondary);
            color: #111;
            border-color: var(--pa-secondary);
        }

        /* Main Header Brand */
        .main-header-brand {
            background: linear-gradient(135deg, #056e4f 0%, #034330 100%);
            color: #ffffff;
            padding: 15px 0;
            box-shadow: 0 4px 15px rgba(0,0,0,0.07);
        }
        .brand-logo-img {
            height: 75px;
            max-width: 90px;
            width: auto;
            object-fit: contain;
            filter: drop-shadow(0 2px 4px rgba(0,0,0,0.3));
            transition: transform 0.2s ease;
        }
        .brand-logo-img:hover {
            transform: scale(1.05);
        }
        .court-title {
            font-weight: 800;
            font-size: 1.45rem;
            letter-spacing: 0.5px;
            color: #ffffff;
            line-height: 1.2;
            margin: 0;
        }
        .court-subtitle {
            font-size: 0.82rem;
            color: var(--pa-secondary-light);
            font-weight: 500;
            letter-spacing: 0.3px;
        }
        .court-tagline {
            font-size: 0.75rem;
            color: #cbd5e1;
            font-style: italic;
        }

        /* Search Box in Header */
        .header-search-form .form-control {
            border-radius: 20px 0 0 20px;
            border: 1px solid rgba(255,255,255,0.4);
            background: rgba(255,255,255,0.95);
            font-size: 0.85rem;
        }
        .header-search-form .btn {
            border-radius: 0 20px 20px 0;
            background-color: var(--pa-secondary);
            border: 1px solid var(--pa-secondary);
            color: #111;
            font-weight: 600;
            font-size: 0.85rem;
        }

        /* Main Navbar (6 Menu Utama Baku Sesuai SK Dirjen Badilag) */
        .court-navbar {
            background-color: #ffffff;
            box-shadow: 0 3px 10px rgba(0,0,0,0.06);
            border-bottom: 3px solid var(--pa-primary);
            padding: 0;
        }
        .court-navbar .nav-link {
            font-weight: 600;
            color: #1e293b;
            font-size: 0.88rem;
            padding: 14px 14px !important;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        .court-navbar .nav-link:hover,
        .court-navbar .nav-link.active {
            color: var(--pa-primary);
            background-color: rgba(5, 110, 79, 0.07);
            border-bottom: 3px solid var(--pa-secondary);
        }
        .court-navbar .dropdown-menu {
            border-radius: 6px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            font-size: 0.84rem;
            padding: 8px 0;
        }
        .court-navbar .dropdown-item {
            padding: 8px 18px;
            font-weight: 500;
            color: #334155;
            transition: all 0.15s;
        }
        .court-navbar .dropdown-item:hover {
            background-color: rgba(5, 110, 79, 0.08);
            color: var(--pa-primary);
            padding-left: 22px;
        }

        /* Marquee / Running Text Ticker */
        .ticker-bar {
            background: #fff8e6;
            border-bottom: 1px solid #ffe8b3;
            color: #78350f;
            padding: 6px 0;
            font-size: 0.82rem;
            font-weight: 500;
        }

        /* Priority Shortcuts */
        .shortcut-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 16px 12px;
            text-align: center;
            transition: all 0.3s cubic-bezier(0.165, 0.84, 0.44, 1);
            text-decoration: none;
            color: var(--pa-text-dark);
            display: block;
            height: 100%;
            box-shadow: 0 2px 6px rgba(0,0,0,0.03);
            position: relative;
            overflow: hidden;
        }
        .shortcut-card::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 3px;
            background: var(--pa-primary);
            transform: scaleX(0);
            transition: transform 0.3s ease;
        }
        .shortcut-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(5, 110, 79, 0.12);
            border-color: var(--pa-primary-light);
            color: var(--pa-primary);
        }
        .shortcut-card:hover::after {
            transform: scaleX(1);
        }
        .shortcut-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
            margin-bottom: 10px;
            color: #ffffff;
        }

        /* Sections styling */
        .section-title {
            position: relative;
            margin-bottom: 24px;
            padding-bottom: 12px;
            font-weight: 700;
        }
        .section-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 50px;
            height: 3px;
            background: var(--pa-secondary);
        }
        .section-title.text-center::after {
            left: 50%;
            transform: translateX(-50%);
        }

        /* Footer */
        .court-footer {
            background-color: #07261c;
            color: #cbd5e1;
            font-size: 0.84rem;
            padding: 45px 0 20px 0;
            border-top: 4px solid var(--pa-secondary);
        }
        .court-footer a {
            color: #94a3b8;
            text-decoration: none;
            transition: all 0.2s;
        }
        .court-footer a:hover {
            color: var(--pa-secondary);
            padding-left: 3px;
        }
        .footer-bottom {
            background-color: #041912;
            padding: 15px 0;
            font-size: 0.76rem;
            color: #94a3b8;
            border-top: 1px solid rgba(255,255,255,0.08);
            margin-top: 35px;
        }

        /* Floating WhatsApp Button */
        .float-wa {
            position: fixed;
            bottom: 25px;
            right: 25px;
            background-color: #25d366;
            color: white;
            width: 56px;
            height: 56px;
            border-radius: 50%;
            text-align: center;
            font-size: 28px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.3);
            z-index: 999;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            text-decoration: none;
        }
        .float-wa:hover {
            transform: scale(1.1);
            color: white;
            box-shadow: 0 6px 20px rgba(37, 211, 102, 0.5);
        }
    </style>
</head>
<body>

    <!-- 1. BARIS AKSESIBILITAS RAMAH DISABILITAS (SK DIRJEN BADILAG BAB III & LAMPIRAN II) -->
    <div class="top-accessibility-bar" id="accessibility-toolbar">
        <div class="container d-flex flex-wrap justify-content-between align-items-center">
            <!-- Tanggal & Jam WITA -->
            <div class="d-flex align-items-center gap-3">
                <span><i class="bi bi-calendar3 me-1 text-warning"></i> <span id="clock-date">Polewali Mandar, <?= date('d M Y') ?></span></span>
                <span><i class="bi bi-clock-history me-1 text-warning"></i> <span id="clock-wita">--:--:--</span> WITA</span>
            </div>

            <!-- Fitur WCAG Compliance: Screen Reader, Contrast, Font Resizer -->
            <div class="d-flex align-items-center gap-1">
                <span class="me-2 d-none d-md-inline" style="font-size: 0.72rem; opacity: 0.85;">Aksesibilitas Disabilitas:</span>
                
                <!-- Screen Reader Audio TTS -->
                <button class="access-btn" id="btn-read-screen" title="Bacakan Teks Layar (Screen Reader)"><i class="bi bi-volume-up-fill"></i> <span class="d-none d-sm-inline">Baca Layar</span></button>
                <button class="access-btn d-none" id="btn-stop-screen" title="Hentikan Pembacaan" style="background:#dc3545;"><i class="bi bi-stop-fill"></i> Stop</button>
                
                <!-- High Contrast Toggle -->
                <button class="access-btn" id="btn-high-contrast" title="Mode Kontras Tinggi"><i class="bi bi-circle-half"></i> <span class="d-none d-sm-inline">Kontras</span></button>
                
                <!-- Font Resizer -->
                <button class="access-btn" id="btn-font-dec" title="Kecilkan Teks">A-</button>
                <button class="access-btn" id="btn-font-normal" title="Ukuran Normal">A</button>
                <button class="access-btn" id="btn-font-inc" title="Perbesar Teks">A+</button>
                
                <!-- Grayscale Mode -->
                <button class="access-btn" id="btn-grayscale" title="Mode Monokrom"><i class="bi bi-eye"></i></button>

                <!-- Shortcut Login Petugas Admin -->
                <a href="<?= base_url('admin/login') ?>" class="access-btn ms-2" title="Login Pegawai / Admin"><i class="bi bi-shield-lock"></i> <span class="d-none d-sm-inline">Admin</span></a>
            </div>
        </div>
    </div>

    <!-- 2. HEADER BRAND & LOGO RESMI PA POLEWALI KELAS I B -->
    <header class="main-header-brand">
        <div class="container">
            <div class="row align-items-center gy-3">
                <div class="col-lg-8 col-md-7 d-flex align-items-center">
                    <!-- Logo Mahkamah Agung & Badilag (Dinamis dari Pengaturan / Database) -->
                    <div class="me-3 flex-shrink-0">
                        <a href="<?= base_url('/') ?>" title="<?= esc($settings['site_title'] ?? 'Pengadilan Agama Polewali Kelas I B') ?>" class="d-inline-block">
                            <?php 
                            $siteLogo = !empty($settings['site_logo']) ? $settings['site_logo'] : 'uploads/settings/logo.png';
                            ?>
                            <?php if (file_exists(FCPATH . $siteLogo)): ?>
                                <img src="<?= base_url(esc($siteLogo)) ?>" alt="Logo <?= esc($settings['site_title'] ?? 'PA Polewali') ?>" class="brand-logo-img">
                            <?php else: ?>
                                <svg class="brand-logo-img" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <circle cx="50" cy="50" r="48" fill="#ff9900" stroke="#ffffff" stroke-width="3"/>
                                    <circle cx="50" cy="50" r="42" fill="#056e4f" stroke="#d4af37" stroke-width="2"/>
                                    <path d="M50 16 L60 36 L82 36 L64 49 L71 70 L50 57 L29 70 L36 49 L18 36 L40 36 Z" fill="#ffd700"/>
                                    <circle cx="50" cy="50" r="16" fill="#034330" stroke="#ffd700" stroke-width="1.5"/>
                                    <path d="M50 38 L50 62 M38 50 L62 50" stroke="#ffffff" stroke-width="2.5" stroke-linecap="round"/>
                                </svg>
                            <?php endif; ?>
                        </a>
                    </div>
                    <div>
                        <div class="court-subtitle text-uppercase">Mahkamah Agung Republik Indonesia</div>
                        <h1 class="court-title">PENGADILAN AGAMA POLEWALI KELAS I B</h1>
                        <div class="court-subtitle">Wilayah Hukum Pengadilan Tinggi Agama Sulawesi Barat</div>
                        <div class="court-tagline d-none d-sm-block mt-1">
                            <span class="badge bg-warning text-dark me-1"><i class="bi bi-award-fill"></i> WBK/WBBM</span>
                            <span class="badge bg-light text-success me-1">BerAKHLAK</span>
                            <span><?= esc($settings['site_tagline'] ?? 'Melayani dengan Sepenuh Hati di Bumi Tipalayo') ?></span>
                        </div>
                    </div>
                </div>

                <!-- Kolom Pencarian Cepat Internal (SK Dirjen Badilag Kriteria Navigasi & Searchability) -->
                <div class="col-lg-4 col-md-5">
                    <form action="<?= base_url('search') ?>" method="get" class="header-search-form d-flex">
                        <input type="text" name="q" class="form-control" placeholder="Cari layanan, jadwal, SIPP, putusan..." required value="<?= esc($_GET['q'] ?? '') ?>">
                        <button type="submit" class="btn" title="Cari"><i class="bi bi-search"></i> Cari</button>
                    </form>
                    <div class="d-flex justify-content-end align-items-center gap-2 mt-2" style="font-size: 0.72rem; color: #e2e8f0;">
                        <span><i class="bi bi-telephone-fill text-warning"></i> <?= esc($settings['telepon'] ?? '(0428) 21105') ?></span>
                        <span>•</span>
                        <span><i class="bi bi-whatsapp text-success"></i> <?= esc($settings['whatsapp_ptsp'] ?? '08114621105') ?></span>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- 3. NAVBAR UTAMA (6 KONSOLIDASI MENU BAKU SK DIRJEN BADILAG 2026) -->
    <nav class="navbar navbar-expand-lg court-navbar sticky-top">
        <div class="container">
            <a class="navbar-brand d-lg-none fw-bold text-success" href="<?= base_url('/') ?>" style="font-size: 0.95rem;">
                <i class="bi bi-bank2 me-1"></i> PA POLEWALI
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#courtNavbarNav" aria-controls="courtNavbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="courtNavbarNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <!-- 1. Menu Beranda -->
                    <li class="nav-item">
                        <a class="nav-link <?= ($activeMenu ?? '') === 'beranda' ? 'active' : '' ?>" href="<?= base_url('/') ?>">
                            <i class="bi bi-house-door-fill text-success"></i> Beranda
                        </a>
                    </li>

                    <!-- 2. Menu Profil Pengadilan -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle <?= ($activeMenu ?? '') === 'profil' ? 'active' : '' ?>" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-building text-success"></i> Profil Pengadilan
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="<?= base_url('profil/visi-misi') ?>"><i class="bi bi-compass me-2 text-success"></i>Visi dan Misi</a></li>
                            <li><a class="dropdown-item" href="<?= base_url('profil/tugas-fungsi') ?>"><i class="bi bi-briefcase me-2 text-success"></i>Tugas Pokok & Fungsi</a></li>
                            <li><a class="dropdown-item" href="<?= base_url('profil/wilayah-yurisdiksi') ?>"><i class="bi bi-map me-2 text-success"></i>Wilayah Yurisdiksi (16 Kecamatan)</a></li>
                            <li><a class="dropdown-item" href="<?= base_url('profil/struktur-organisasi') ?>"><i class="bi bi-diagram-3 me-2 text-success"></i>Struktur Organisasi</a></li>
                            <li><a class="dropdown-item" href="<?= base_url('profil/pegawai') ?>"><i class="bi bi-people me-2 text-success"></i>Profil Pimpinan & Aparatur</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="<?= base_url('profil/kontak') ?>"><i class="bi bi-geo-alt me-2 text-success"></i>Alamat & Kontak Pengadilan</a></li>
                        </ul>
                    </li>

                    <!-- 3. Menu Layanan Hukum (Kepaniteraan) -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle <?= ($activeMenu ?? '') === 'layanan' ? 'active' : '' ?>" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-file-earmark-medical text-success"></i> Layanan Hukum
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="<?= base_url('layanan/jadwal-sidang') ?>"><i class="bi bi-calendar-event me-2 text-success"></i>Agenda & Jadwal Persidangan</a></li>
                            <li><a class="dropdown-item" href="<?= base_url('layanan/sipp') ?>"><i class="bi bi-search me-2 text-success"></i>Penelusuran Perkara (SIPP)</a></li>
                            <li><a class="dropdown-item" href="<?= base_url('layanan/panggilan-ghaib') ?>"><i class="bi bi-megaphone me-2 text-success"></i>Pengumuman Panggilan Ghaib (Relaas)</a></li>
                            <li><a class="dropdown-item" href="<?= base_url('layanan/biaya-panjar') ?>"><i class="bi bi-calculator me-2 text-success"></i>Panjar Biaya & SK Radius</a></li>
                            <li><a class="dropdown-item" href="<?= base_url('layanan/prosedur') ?>"><i class="bi bi-diagram-2 me-2 text-success"></i>Prosedur Berperkara</a></li>
                            <li><a class="dropdown-item" href="<?= base_url('layanan/posbakum-prodeo') ?>"><i class="bi bi-shield-heart me-2 text-success"></i>Hak Pencari Keadilan (Posbakum & Prodeo)</a></li>
                            <li><a class="dropdown-item" href="<?= base_url('layanan/mediasi') ?>"><i class="bi bi-heartshake me-2 text-success"></i>Mediasi di Pengadilan</a></li>
                            <li><a class="dropdown-item" href="<?= base_url('layanan/statistik-perkara') ?>"><i class="bi bi-graph-up me-2 text-success"></i>Statistik Keadaan Perkara</a></li>
                            <li><a class="dropdown-item" href="<?= base_url('layanan/laporan-biaya') ?>"><i class="bi bi-cash-stack me-2 text-success"></i>Laporan Biaya Perkara & Sisa Panjar</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="<?= base_url('layanan/ecourt') ?>"><i class="bi bi-laptop me-2 text-warning"></i>Portal e-Court Mahkamah Agung</a></li>
                            <li><a class="dropdown-item" href="<?= base_url('layanan/putusan') ?>"><i class="bi bi-journal-bookmark me-2 text-warning"></i>Direktori Putusan MA RI</a></li>
                        </ul>
                    </li>

                    <!-- 4. Menu Transparansi (Kesekretariatan) -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle <?= ($activeMenu ?? '') === 'transparansi' ? 'active' : '' ?>" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-shield-check text-success"></i> Transparansi
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="<?= base_url('transparansi/sakip') ?>"><i class="bi bi-file-earmark-check me-2 text-success"></i>Dokumen SAKIP (Renstra, RKT, IKU, LKjIP)</a></li>
                            <li><a class="dropdown-item" href="<?= base_url('transparansi/keuangan') ?>"><i class="bi bi-wallet2 me-2 text-success"></i>Laporan Keuangan (DIPA, LRA, CALK)</a></li>
                            <li><a class="dropdown-item" href="<?= base_url('transparansi/pbj') ?>"><i class="bi bi-cart-check me-2 text-success"></i>Pengadaan Barang & Jasa (RUP PBJ)</a></li>
                            <li><a class="dropdown-item" href="<?= base_url('transparansi/lhkpn') ?>"><i class="bi bi-person-badge me-2 text-success"></i>Transparansi LHKPN & LHKASN</a></li>
                            <li><a class="dropdown-item" href="<?= base_url('transparansi/laporan-tahunan') ?>"><i class="bi bi-book me-2 text-success"></i>Laporan Pelaksanaan Kegiatan Tahunan</a></li>
                        </ul>
                    </li>

                    <!-- 5. Menu Layanan Publik & Pengaduan -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle <?= ($activeMenu ?? '') === 'layanan_publik' ? 'active' : '' ?>" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-chat-square-quote text-success"></i> Layanan Publik & Dumas
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="<?= base_url('layanan-publik/maklumat') ?>"><i class="bi bi-patch-check me-2 text-success"></i>Maklumat & Standar Pelayanan</a></li>
                            <li><a class="dropdown-item" href="<?= base_url('layanan-publik/ppid') ?>"><i class="bi bi-info-circle me-2 text-success"></i>Layanan Informasi & Formulir PPID</a></li>
                            <li><a class="dropdown-item" href="<?= base_url('layanan-publik/pengaduan') ?>"><i class="bi bi-exclamation-triangle me-2 text-danger"></i>Saluran Pengaduan (SIWAS MARI)</a></li>
                            <li><a class="dropdown-item" href="<?= base_url('layanan-publik/disabilitas') ?>"><i class="bi bi-person-wheelchair me-2 text-success"></i>Layanan Kelompok Rentan & Disabilitas</a></li>
                            <li><a class="dropdown-item" href="<?= esc(!empty($settings['link_survei']) ? $settings['link_survei'] : 'https://survei.badilag.net/') ?>" target="_blank" rel="noopener noreferrer"><i class="bi bi-star me-2 text-warning"></i>Survei Kepuasan Masyarakat (SKM/SPAK) <i class="bi bi-box-arrow-up-right ms-1 small text-muted"></i></a></li>
                        </ul>
                    </li>

                    <!-- 6. Menu Berita dan Publikasi -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle <?= ($activeMenu ?? '') === 'berita' ? 'active' : '' ?>" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-newspaper text-success"></i> Berita & Publikasi
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="<?= base_url('berita') ?>"><i class="bi bi-newspaper me-2 text-success"></i>Kabar Pengadilan</a></li>
                            <li><a class="dropdown-item" href="<?= base_url('pengumuman') ?>"><i class="bi bi-broadcast me-2 text-success"></i>Pengumuman Resmi</a></li>
                            <li><a class="dropdown-item" href="<?= base_url('inovasi') ?>"><i class="bi bi-lightbulb me-2 text-warning"></i>Inovasi Layanan Satker (SICEKATAN, dll)</a></li>
                            <li><a class="dropdown-item" href="<?= base_url('galeri') ?>"><i class="bi bi-images me-2 text-success"></i>Galeri Infografis & Pelayanan</a></li>
                        </ul>
                    </li>
                </ul>

                <!-- Tombol Pintasan Cepat PTSP Online -->
                <div class="d-flex align-items-center">
                    <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', $settings['whatsapp_ptsp'] ?? '08114621105') ?>?text=Halo%20PTSP%20Pengadilan%20Agama%20Polewali,%20saya%20ingin%20bertanya" target="_blank" class="btn btn-sm btn-outline-success fw-semibold px-3 py-1">
                        <i class="bi bi-whatsapp me-1 text-success"></i> Konsultasi PTSP
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- 4. TICKER RUNNING TEXT -->
    <div class="ticker-bar">
        <div class="container d-flex align-items-center">
            <span class="badge bg-success me-2 px-2 py-1"><i class="bi bi-broadcast me-1"></i> INFORMASI</span>
            <marquee behavior="scroll" direction="left" scrollamount="5" onmouseover="this.stop();" onmouseout="this.start();">
                <?= esc($settings['running_text'] ?? 'Selamat Datang di Portal Resmi Pengadilan Agama Polewali Kelas I B') ?>
            </marquee>
        </div>
    </div>

    <!-- FLASH MESSAGES -->
    <div class="container mt-3">
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i> <?= session()->getFlashdata('success') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i> <?= session()->getFlashdata('error') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
    </div>

    <!-- MAIN CONTENT INJECTION -->
    <main id="main-content">
        <?= $this->renderSection('content') ?>
    </main>

    <!-- FOOTER RESMI -->
    <footer class="court-footer">
        <div class="container">
            <div class="row g-4">
                <!-- Kolom 1: Profil Satker & Alamat -->
                <div class="col-lg-4 col-md-6">
                    <h5 class="text-white fw-bold mb-3 d-flex align-items-center gap-2">
                        <?php if (file_exists(FCPATH . $siteLogo)): ?>
                            <img src="<?= base_url(esc($siteLogo)) ?>" alt="Logo" style="height: 32px; width: auto; object-fit: contain;">
                        <?php else: ?>
                            <i class="bi bi-bank2 text-warning"></i>
                        <?php endif; ?>
                        <span>PA Polewali Kelas I B</span>
                    </h5>
                    <p class="text-light opacity-75 small">
                        Lembaga peradilan tingkat pertama di bawah Mahkamah Agung RI yang bertugas menyelenggarakan penegakan hukum dan keadilan bagi masyarakat pencari keadilan di wilayah Kabupaten Polewali Mandar.
                    </p>
                    <div class="mt-3 small">
                        <?php
                            $kec = trim($settings['alamat_kecamatan'] ?? 'Kecamatan Polewali');
                            $kab = trim($settings['alamat_kabupaten'] ?? 'Kabupaten Polewali Mandar');
                            $prov = trim($settings['alamat_provinsi'] ?? 'Sulawesi Barat');
                            $kodepos = trim($settings['kodepos'] ?? '91311');
                            $kecLabel = stripos($kec, 'kec') === 0 ? $kec : 'Kec. ' . $kec;
                            $kabLabel = stripos($kab, 'kab') === 0 || stripos($kab, 'kota') === 0 ? $kab : 'Kab. ' . $kab;
                        ?>
                        <p class="mb-1"><i class="bi bi-geo-alt-fill text-warning me-2"></i> <?= esc($settings['alamat_jalan'] ?? 'Jl. H. Andi Depu No. 120') ?>, Kel. <?= esc($settings['alamat_kelurahan'] ?? 'Takatidung') ?>, <?= esc($kecLabel) ?>, <?= esc($kabLabel) ?>, <?= esc($prov) ?> <?= esc($kodepos) ?></p>
                        <p class="mb-1"><i class="bi bi-telephone-fill text-warning me-2"></i> <?= esc($settings['telepon'] ?? '(0428) 21105') ?></p>
                        <p class="mb-1"><i class="bi bi-whatsapp text-success me-2"></i> <?= esc($settings['whatsapp_ptsp'] ?? '08114621105') ?> (WhatsApp PTSP)</p>
                        <p class="mb-0"><i class="bi bi-envelope-fill text-warning me-2"></i> <?= esc($settings['email'] ?? 'pa.polewali@gmail.com') ?></p>
                    </div>
                </div>

                <!-- Kolom 2: Pintasan Layanan Prioritas -->
                <div class="col-lg-2 col-md-6">
                    <h6 class="text-white fw-bold mb-3 border-bottom border-warning pb-2">Layanan Utama</h6>
                    <ul class="list-unstyled small">
                        <li class="mb-2"><a href="<?= base_url('layanan/sipp') ?>"><i class="bi bi-chevron-right me-1"></i> SIPP PA Polewali</a></li>
                        <li class="mb-2"><a href="<?= base_url('layanan/jadwal-sidang') ?>"><i class="bi bi-chevron-right me-1"></i> Jadwal Sidang</a></li>
                        <li class="mb-2"><a href="<?= base_url('layanan/ecourt') ?>"><i class="bi bi-chevron-right me-1"></i> e-Court MA RI</a></li>
                        <li class="mb-2"><a href="<?= base_url('layanan/panggilan-ghaib') ?>"><i class="bi bi-chevron-right me-1"></i> Panggilan Ghaib</a></li>
                        <li class="mb-2"><a href="<?= base_url('layanan/biaya-panjar') ?>"><i class="bi bi-chevron-right me-1"></i> Panjar Biaya & SK Radius</a></li>
                        <li class="mb-2"><a href="<?= base_url('layanan-publik/ppid') ?>"><i class="bi bi-chevron-right me-1"></i> Formulir PPID Online</a></li>
                        <li class="mb-2"><a href="<?= base_url('layanan-publik/pengaduan') ?>"><i class="bi bi-chevron-right me-1"></i> Saluran SIWAS MARI</a></li>
                    </ul>
                </div>

                <!-- Kolom 3: Tautan Instansi Terkait -->
                <div class="col-lg-3 col-md-6">
                    <h6 class="text-white fw-bold mb-3 border-bottom border-warning pb-2">Tautan Terkait</h6>
                    <ul class="list-unstyled small">
                        <li class="mb-2"><a href="https://www.mahkamahagung.go.id" target="_blank"><i class="bi bi-link-45deg me-1"></i> Mahkamah Agung Republik Indonesia</a></li>
                        <li class="mb-2"><a href="https://badilag.mahkamahagung.go.id" target="_blank"><i class="bi bi-link-45deg me-1"></i> Ditjen Badan Peradilan Agama</a></li>
                        <li class="mb-2"><a href="https://pta-sulbar.go.id" target="_blank"><i class="bi bi-link-45deg me-1"></i> Pengadilan Tinggi Agama Sulawesi Barat</a></li>
                        <li class="mb-2"><a href="https://komisiyudisial.go.id" target="_blank"><i class="bi bi-link-45deg me-1"></i> Komisi Yudisial Republik Indonesia</a></li>
                        <li class="mb-2"><a href="https://polmankab.go.id" target="_blank"><i class="bi bi-link-45deg me-1"></i> Pemerintah Kabupaten Polewali Mandar</a></li>
                    </ul>
                    <div class="mt-3">
                        <h6 class="text-white fw-bold mb-2">Jam Pelayanan PTSP</h6>
                        <p class="small text-light opacity-75 mb-0">
                            <?= esc($settings['jam_pelayanan'] ?? 'Senin - Kamis: 08.00 - 16.30 WITA | Jumat: 08.00 - 17.00 WITA') ?>
                        </p>
                    </div>
                </div>

                <!-- Kolom 4: Statistik Pengunjung Website (SK Dirjen Badilag 2026 Kriteria 5.1) -->
                <div class="col-lg-3 col-md-6">
                    <h6 class="text-white fw-bold mb-3 border-bottom border-warning pb-2">Statistik Pengunjung</h6>
                    <div class="bg-dark bg-opacity-50 p-3 rounded border border-secondary border-opacity-25 small">
                        <div class="d-flex justify-content-between mb-1 pb-1 border-bottom border-secondary border-opacity-25">
                            <span><i class="bi bi-person me-2 text-warning"></i> Hari Ini:</span>
                            <span class="fw-bold text-white"><?= number_format($visitorStats['today'] ?? 18) ?></span>
                        </div>
                        <div class="d-flex justify-content-between mb-1 pb-1 border-bottom border-secondary border-opacity-25">
                            <span><i class="bi bi-calendar-check me-2 text-warning"></i> Kemarin:</span>
                            <span class="fw-bold text-white"><?= number_format($visitorStats['yesterday'] ?? 74) ?></span>
                        </div>
                        <div class="d-flex justify-content-between mb-1 pb-1 border-bottom border-secondary border-opacity-25">
                            <span><i class="bi bi-calendar3 me-2 text-warning"></i> Bulan Ini:</span>
                            <span class="fw-bold text-white"><?= number_format($visitorStats['month'] ?? 1285) ?></span>
                        </div>
                        <div class="d-flex justify-content-between mb-1 pb-1 border-bottom border-secondary border-opacity-25">
                            <span><i class="bi bi-people-fill me-2 text-warning"></i> Total Kunjungan:</span>
                            <span class="fw-bold text-white"><?= number_format($visitorStats['total'] ?? 34820) ?></span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span><i class="bi bi-broadcast-pin me-2 text-success"></i> Sedang Online:</span>
                            <span class="badge bg-success"><?= $visitorStats['online'] ?? 5 ?> Orang</span>
                        </div>
                    </div>
                    
                    <div class="mt-3 text-center">
                        <span class="badge bg-success py-2 px-3"><i class="bi bi-shield-lock-fill me-1"></i> Terakreditasi SINOVA 2026</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="footer-bottom">
            <div class="container d-flex flex-wrap justify-content-between align-items-center">
                <div>
                    &copy; <?= date('Y') ?> <strong>Pengadilan Agama Polewali Kelas I B</strong>. Seluruh Hak Cipta Dilindungi Undang-Undang.
                </div>
                <div>
                    Kepatuhan Standar SK Dirjen Badilag No. 2722/DJA/SK.TI1/X/2026
                </div>
            </div>
        </div>
    </footer>

    <!-- Floating WhatsApp Pelayanan PTSP -->
    <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', $settings['whatsapp_ptsp'] ?? '08114621105') ?>?text=Halo%20Pengadilan%20Agama%20Polewali,%20saya%20ingin%20meminta%20informasi%20layanan" target="_blank" class="float-wa" title="Hubungi Petugas PTSP PA Polewali via WhatsApp">
        <i class="bi bi-whatsapp"></i>
    </a>

    <!-- Bootstrap 5.3 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Leaflet JS for Maps -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <!-- Chart.js for Statistics -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- ACCESSIBILITY SCRIPT & REALTIME CLOCK (WCAG 2.0 Compliance) -->
    <script>
        // Jam Digital WITA
        function updateWitaClock() {
            const now = new Date();
            // WIB + 1 = WITA (UTC+8)
            const utc = now.getTime() + (now.getTimezoneOffset() * 60000);
            const witaTime = new Date(utc + (3600000 * 8));
            const hours = String(witaTime.getHours()).padStart(2, '0');
            const minutes = String(witaTime.getMinutes()).padStart(2, '0');
            const seconds = String(witaTime.getSeconds()).padStart(2, '0');
            const clockEl = document.getElementById('clock-wita');
            if (clockEl) {
                clockEl.textContent = `${hours}:${minutes}:${seconds}`;
            }
        }
        setInterval(updateWitaClock, 1000);
        updateWitaClock();

        // Screen Reader (Web Speech API Text-to-Speech)
        let synth = window.speechSynthesis;
        let isSpeaking = false;
        const btnRead = document.getElementById('btn-read-screen');
        const btnStop = document.getElementById('btn-stop-screen');

        if ('speechSynthesis' in window) {
            btnRead.addEventListener('click', function() {
                if (synth.speaking) {
                    synth.cancel();
                }
                const contentText = document.getElementById('main-content').innerText;
                const utterance = new SpeechSynthesisUtterance(contentText);
                utterance.lang = 'id-ID';
                utterance.rate = 1.0;
                
                utterance.onstart = function() {
                    btnRead.classList.add('d-none');
                    btnStop.classList.remove('d-none');
                    isSpeaking = true;
                };
                utterance.onend = function() {
                    btnRead.classList.remove('d-none');
                    btnStop.classList.add('d-none');
                    isSpeaking = false;
                };
                synth.speak(utterance);
            });

            btnStop.addEventListener('click', function() {
                if (synth.speaking) {
                    synth.cancel();
                }
                btnRead.classList.remove('d-none');
                btnStop.classList.add('d-none');
                isSpeaking = false;
            });
        } else {
            btnRead.style.display = 'none';
        }

        // High Contrast Mode
        const btnContrast = document.getElementById('btn-high-contrast');
        if (localStorage.getItem('pa_contrast') === 'active') {
            document.body.classList.add('high-contrast');
        }
        btnContrast.addEventListener('click', function() {
            document.body.classList.toggle('high-contrast');
            localStorage.setItem('pa_contrast', document.body.classList.contains('high-contrast') ? 'active' : 'inactive');
        });

        // Grayscale Mode
        const btnGrayscale = document.getElementById('btn-grayscale');
        if (localStorage.getItem('pa_grayscale') === 'active') {
            document.body.classList.add('grayscale-mode');
        }
        btnGrayscale.addEventListener('click', function() {
            document.body.classList.toggle('grayscale-mode');
            localStorage.setItem('pa_grayscale', document.body.classList.contains('grayscale-mode') ? 'active' : 'inactive');
        });

        // Font Sizing (Zoom-In / Zoom-Out)
        let currentFontSize = parseInt(localStorage.getItem('pa_font_size') || '15');
        function applyFontSize(size) {
            document.body.style.setProperty('--pa-font-size-base', size + 'px');
            localStorage.setItem('pa_font_size', size);
        }
        applyFontSize(currentFontSize);

        document.getElementById('btn-font-inc').addEventListener('click', function() {
            if (currentFontSize < 22) {
                currentFontSize += 2;
                applyFontSize(currentFontSize);
            }
        });
        document.getElementById('btn-font-dec').addEventListener('click', function() {
            if (currentFontSize > 12) {
                currentFontSize -= 2;
                applyFontSize(currentFontSize);
            }
        });
        document.getElementById('btn-font-normal').addEventListener('click', function() {
            currentFontSize = 15;
            applyFontSize(currentFontSize);
        });
    </script>

    <?= $this->renderSection('scripts') ?>
</body>
</html>
