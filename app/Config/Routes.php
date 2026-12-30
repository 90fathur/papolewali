<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// 1. Beranda
$routes->get('/', 'Home::index');

// 2. Profil Pengadilan
$routes->group('profil', static function ($routes) {
    $routes->get('visi-misi', 'Profil::visiMisi');
    $routes->get('tugas-fungsi', 'Profil::tugasFungsi');
    $routes->get('wilayah-yurisdiksi', 'Profil::wilayahYurisdiksi');
    $routes->get('struktur-organisasi', 'Profil::strukturOrganisasi');
    $routes->get('pegawai', 'Profil::pegawai');
    $routes->get('kontak', 'Profil::kontak');
});

// 3. Layanan Hukum (Kepaniteraan)
$routes->group('layanan', static function ($routes) {
    $routes->get('sipp', 'Layanan::sipp');
    $routes->get('jadwal-sidang', 'Layanan::jadwalSidang');
    $routes->get('statistik-perkara', 'Layanan::statistikPerkara');
    $routes->get('panggilan-ghaib', 'Layanan::panggilanGhaib');
    $routes->get('biaya-panjar', 'Layanan::biayaPanjar');
    $routes->get('prosedur', 'Layanan::prosedur');
    $routes->get('posbakum-prodeo', 'Layanan::posbakumProdeo');
    $routes->get('mediasi', 'Layanan::mediasi');
    $routes->get('laporan-biaya', 'Layanan::laporanBiaya');
    $routes->get('ecourt', 'Layanan::ecourt');
    $routes->get('putusan', 'Layanan::putusan');
});

// 4. Transparansi (Kesekretariatan)
$routes->group('transparansi', static function ($routes) {
    $routes->get('sakip', 'Transparansi::sakip');
    $routes->get('keuangan', 'Transparansi::keuangan');
    $routes->get('pbj', 'Transparansi::pbj');
    $routes->get('lhkpn', 'Transparansi::lhkpn');
    $routes->get('laporan-tahunan', 'Transparansi::laporanTahunan');
});

// 5. Layanan Publik & Pengaduan
$routes->group('layanan-publik', static function ($routes) {
    $routes->get('maklumat', 'LayananPublik::maklumat');
    $routes->get('ppid', 'LayananPublik::ppid');
    $routes->post('kirim-ppid', 'LayananPublik::kirimPpid');
    $routes->get('pengaduan', 'LayananPublik::pengaduan');
    $routes->post('kirim-pengaduan', 'LayananPublik::kirimPengaduan');
    $routes->get('disabilitas', 'LayananPublik::disabilitas');
    $routes->get('survei', 'LayananPublik::survei');
    $routes->post('kirim-survei', 'LayananPublik::kirimSurvei');
});

// 6. Berita dan Publikasi
$routes->get('berita', 'Berita::index');
$routes->get('berita/(:segment)', 'Berita::detail/$1');
$routes->get('pengumuman', 'Berita::pengumuman');
$routes->get('inovasi', 'Berita::inovasi');
$routes->get('galeri', 'Berita::galeri');
$routes->get('search', 'Berita::search');

// ==========================================
// ADMIN AUTH & DASHBOARD
// ==========================================
$routes->get('admin/login', 'Admin\Auth::login');
$routes->post('admin/login-process', 'Admin\Auth::processLogin');
$routes->get('admin/logout', 'Admin\Auth::logout');

$routes->group('admin', ['filter' => 'adminAuth'], static function ($routes) {
    $routes->get('/', 'Admin\Dashboard::index');
    $routes->get('dashboard', 'Admin\Dashboard::index');

    // Berita & Pengumuman
    $routes->get('berita', 'Admin\BeritaController::index');
    $routes->get('berita/create', 'Admin\BeritaController::create');
    $routes->post('berita/store', 'Admin\BeritaController::store');
    $routes->get('berita/edit/(:num)', 'Admin\BeritaController::edit/$1');
    $routes->post('berita/update/(:num)', 'Admin\BeritaController::update/$1');
    $routes->get('berita/delete/(:num)', 'Admin\BeritaController::delete/$1');

    // Kategori Berita Dinamis
    $routes->get('kategori', 'Admin\KategoriController::index');
    $routes->post('kategori/store', 'Admin\KategoriController::store');
    $routes->post('kategori/update/(:num)', 'Admin\KategoriController::update/$1');
    $routes->get('kategori/delete/(:num)', 'Admin\KategoriController::delete/$1');

    // Banner Slider Dinamis
    $routes->get('slider', 'Admin\SliderController::index');
    $routes->post('slider/store', 'Admin\SliderController::store');
    $routes->post('slider/update/(:num)', 'Admin\SliderController::update/$1');
    $routes->get('slider/delete/(:num)', 'Admin\SliderController::delete/$1');

    // Manajemen Pengguna & Hak Akses Dinamis (RBAC)
    $routes->get('users', 'Admin\UserController::index');
    $routes->post('users/store', 'Admin\UserController::store');
    $routes->post('users/update/(:num)', 'Admin\UserController::update/$1');
    $routes->get('users/delete/(:num)', 'Admin\UserController::delete/$1');

    $routes->get('roles', 'Admin\RoleController::index');
    $routes->post('roles/store', 'Admin\RoleController::store');
    $routes->post('roles/update/(:num)', 'Admin\RoleController::update/$1');
    $routes->get('roles/delete/(:num)', 'Admin\RoleController::delete/$1');

    // Jadwal Sidang
    $routes->get('jadwal-sidang', 'Admin\JadwalSidangController::index');
    $routes->post('jadwal-sidang/store', 'Admin\JadwalSidangController::store');
    $routes->post('jadwal-sidang/update/(:num)', 'Admin\JadwalSidangController::update/$1');
    $routes->get('jadwal-sidang/delete/(:num)', 'Admin\JadwalSidangController::delete/$1');

    // Panggilan Ghaib
    $routes->get('panggilan-ghaib', 'Admin\PanggilanGhaibController::index');
    $routes->post('panggilan-ghaib/store', 'Admin\PanggilanGhaibController::store');
    $routes->post('panggilan-ghaib/update/(:num)', 'Admin\PanggilanGhaibController::update/$1');
    $routes->get('panggilan-ghaib/delete/(:num)', 'Admin\PanggilanGhaibController::delete/$1');

    // Statistik Perkara Bulanan
    $routes->get('statistik-perkara', 'Admin\StatistikController::index');
    $routes->post('statistik-perkara/store', 'Admin\StatistikController::store');
    $routes->post('statistik-perkara/update/(:num)', 'Admin\StatistikController::update/$1');
    $routes->get('statistik-perkara/delete/(:num)', 'Admin\StatistikController::delete/$1');

    // SAKIP & Keuangan
    $routes->get('sakip', 'Admin\SakipController::index');
    $routes->post('sakip/store', 'Admin\SakipController::store');
    $routes->post('sakip/update/(:num)', 'Admin\SakipController::update/$1');
    $routes->get('sakip/delete/(:num)', 'Admin\SakipController::delete/$1');

    // LHKPN
    $routes->get('lhkpn', 'Admin\LhkpnController::index');
    $routes->post('lhkpn/store', 'Admin\LhkpnController::store');
    $routes->post('lhkpn/update/(:num)', 'Admin\LhkpnController::update/$1');
    $routes->get('lhkpn/delete/(:num)', 'Admin\LhkpnController::delete/$1');

    // Pegawai
    $routes->get('pegawai', 'Admin\PegawaiController::index');
    $routes->post('pegawai/store', 'Admin\PegawaiController::store');
    $routes->post('pegawai/update/(:num)', 'Admin\PegawaiController::update/$1');
    $routes->get('pegawai/delete/(:num)', 'Admin\PegawaiController::delete/$1');

    // Inovasi
    $routes->get('inovasi', 'Admin\InovasiController::index');
    $routes->post('inovasi/store', 'Admin\InovasiController::store');
    $routes->post('inovasi/update/(:num)', 'Admin\InovasiController::update/$1');
    $routes->get('inovasi/delete/(:num)', 'Admin\InovasiController::delete/$1');

    // PPID & Pengaduan
    $routes->get('ppid', 'Admin\PpidPengaduanController::ppidIndex');
    $routes->post('ppid/update/(:num)', 'Admin\PpidPengaduanController::ppidUpdate/$1');
    $routes->get('pengaduan', 'Admin\PpidPengaduanController::pengaduanIndex');
    $routes->post('pengaduan/update/(:num)', 'Admin\PpidPengaduanController::pengaduanUpdate/$1');

    // Survei
    $routes->get('survei', 'Admin\SurveiController::index');

    // Pengaturan
    $routes->get('pengaturan', 'Admin\SettingController::index');
    $routes->post('pengaturan/update', 'Admin\SettingController::update');

    // Kelola Halaman Menu Dinamis (CMS Summernote)
    $routes->get('halaman', 'Admin\HalamanController::index');
    $routes->get('halaman/edit/(:segment)', 'Admin\HalamanController::edit/$1');
    $routes->post('halaman/update/(:segment)', 'Admin\HalamanController::update/$1');
    $routes->get('halaman/reset/(:segment)', 'Admin\HalamanController::reset/$1');
});
