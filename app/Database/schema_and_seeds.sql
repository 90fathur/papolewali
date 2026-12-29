-- Database Schema & Seeds for Pengadilan Agama Polewali Kelas I B
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS `visitor_logs`;
DROP TABLE IF EXISTS `survei`;
DROP TABLE IF EXISTS `pengaduan`;
DROP TABLE IF EXISTS `ppid_permohonan`;
DROP TABLE IF EXISTS `inovasi`;
DROP TABLE IF EXISTS `pegawai`;
DROP TABLE IF EXISTS `lhkpn`;
DROP TABLE IF EXISTS `dokumen_sakip`;
DROP TABLE IF EXISTS `statistik_perkara`;
DROP TABLE IF EXISTS `panggilan_ghaib`;
DROP TABLE IF EXISTS `jadwal_sidang`;
DROP TABLE IF EXISTS `posts`;
DROP TABLE IF EXISTS `sliders`;
DROP TABLE IF EXISTS `settings`;
DROP TABLE IF EXISTS `users`;

-- 1. Users
CREATE TABLE `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(50) NOT NULL UNIQUE,
  `password_hash` VARCHAR(255) NOT NULL,
  `nama_lengkap` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `role` ENUM('superadmin', 'admin', 'operator') NOT NULL DEFAULT 'admin',
  `mfa_pin` VARCHAR(10) DEFAULT '123456',
  `status` TINYINT(1) DEFAULT 1,
  `last_login` DATETIME NULL,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Password is: admin123
INSERT INTO `users` (`id`, `username`, `password_hash`, `nama_lengkap`, `email`, `role`, `mfa_pin`, `status`) VALUES
(1, 'admin', '$2y$12$di0Gb.Znv8gZkbwZxw8FeOCBp0FnRN.3E2s2RyQ0kmih3VHnvjkpW', 'Administrator TI PA Polewali', 'admin@pa-polewali.go.id', 'superadmin', '123456', 1);

-- 2. Settings
CREATE TABLE `settings` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `setting_key` VARCHAR(100) NOT NULL UNIQUE,
  `setting_value` TEXT NULL,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `settings` (`setting_key`, `setting_value`) VALUES
('site_title', 'Pengadilan Agama Polewali Kelas I B'),
('site_tagline', 'Mewujudkan Peradilan Agama yang Agung, Bersih, Akuntabel, dan Melayani di Tanah Mandar'),
('alamat_jalan', 'Jl. H. Andi Depu No. 120'),
('alamat_kelurahan', 'Takatidung'),
('alamat_kecamatan', 'Kecamatan Polewali'),
('alamat_kabupaten', 'Kabupaten Polewali Mandar'),
('alamat_provinsi', 'Sulawesi Barat'),
('kodepos', '91311'),
('telepon', '(0428) 21105'),
('whatsapp_ptsp', '08114621105'),
('email', 'pa.polewali@gmail.com'),
('jam_pelayanan', 'Senin - Kamis: 08.00 - 16.30 WITA | Jumat: 08.00 - 17.00 WITA (Istirahat: 12.00 - 13.00 WITA)'),
('ketua_nama', 'M. Zaenal Fanani, S.H.I., M.H.'),
('ketua_nip', '198107222007041001'),
('ketua_sambutan', 'Selamat Datang di Portal Resmi Pengadilan Agama Polewali Kelas I B. Kami berkomitmen memberikan pelayanan peradilan yang prima, inklusif, transparan, dan berkeadilan bagi seluruh masyarakat pencari keadilan di Kabupaten Polewali Mandar berlandaskan nilai BerAKHLAK dan Zona Integritas Menuju WBK/WBBM.'),
('running_text', 'Selamat Datang di Website Resmi Pengadilan Agama Polewali Kelas I B - Menolak Segala Bentuk Gratifikasi, Pungli, dan Suap. Manfaatkan Pelayanan Online melalui e-Court, SIPP, dan Antrian Sidang Digital.'),
('gmaps_embed', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3981.657351659874!2d119.34567!3d-3.43210!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2d94a11b65dbdd9f%3A0xbcf7f1e737190018!2sPengadilan%20Agama%20Polewali!5e0!3m2!1sid!2sid!4v1700000000000!5m2!1sid!2sid'),
('link_sipp', 'https://sipp.pa-polewali.go.id'),
('link_ecourt', 'https://ecourt.mahkamahagung.go.id'),
('link_putusan', 'https://putusan3.mahkamahagung.go.id/direktori/pengadilan/pengadilan-agama-polewali.html'),
('link_siwas', 'https://siwas.mahkamahagung.go.id'),
('skm_nilai', '3.92'),
('spak_nilai', '3.96'),
('spkp_nilai', '3.95');

-- 3. Sliders
CREATE TABLE `sliders` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(255) NOT NULL,
  `subtitle` VARCHAR(255) NOT NULL,
  `image` VARCHAR(255) NOT NULL,
  `link_url` VARCHAR(255) NULL,
  `urutan` INT DEFAULT 1,
  `is_active` TINYINT(1) DEFAULT 1,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `sliders` (`id`, `title`, `subtitle`, `image`, `link_url`, `urutan`, `is_active`) VALUES
(1, 'Pengadilan Agama Polewali Kelas I B', 'Pelayanan Peradilan Berintegritas, Inovatif, Akuntabel, dan Humanis untuk Masyarakat Mandar', 'slider-1.jpg', '/profil/visi-misi', 1, 1),
(2, 'Layanan Peradilan Elektronik (e-Court)', 'Pendaftaran Perkara (e-Filing), Pembayaran (e-Payment), Pemanggilan (e-Summons), dan Persidangan Elektronik (e-Litigation)', 'slider-2.jpg', '/layanan/ecourt', 2, 1),
(3, 'Zona Integritas WBK & WBBM', 'Komitmen Nol Toleransi Pungli, Gratifikasi, dan Calo di Seluruh Layanan PTSP Pengadilan Agama Polewali', 'slider-3.jpg', '/layanan-publik/maklumat', 3, 1);

-- 4. Posts (Berita, Pengumuman, Artikel, Inovasi)
CREATE TABLE `posts` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(255) NOT NULL,
  `slug` VARCHAR(255) NOT NULL UNIQUE,
  `category` ENUM('Berita', 'Pengumuman', 'Artikel', 'Inovasi') NOT NULL DEFAULT 'Berita',
  `content` LONGTEXT NOT NULL,
  `image` VARCHAR(255) NULL,
  `author_id` INT DEFAULT 1,
  `views` INT DEFAULT 0,
  `status` ENUM('publish', 'draft') DEFAULT 'publish',
  `published_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `posts` (`id`, `title`, `slug`, `category`, `content`, `image`, `author_id`, `views`, `status`, `published_at`) VALUES
(1, 'Pengadilan Agama Polewali Gelar Sidang Keliling Terpadu di Kecamatan Tinambung', 'pengadilan-agama-polewali-gelar-sidang-keliling-terpadu-di-kecamatan-tinambung', 'Berita', '<p>Dalam rangka mempermudah akses keadilan bagi masyarakat di wilayah pesisir dan pedalaman Kabupaten Polewali Mandar, Pengadilan Agama Polewali Kelas I B menyelenggarakan kegiatan Pelayanan Sidang Keliling Terpadu bertempat di Balai Nikah KUA Kecamatan Tinambung.</p><p>Kegiatan ini dihadiri langsung oleh Ketua PA Polewali beserta Majelis Hakim, Panitera Pengganti, serta petugas PTSP Keliling. Sidang terpadu ini bekerja sama dengan Kantor Kementerian Agama Kabupaten Polewali Mandar dan Dinas Kependudukan dan Pencatatan Sipil Polman sehingga para pencari keadilan yang perkara itsbat nikahnya dikabulkan langsung mendapatkan Buku Nikah dan revisi KTP serta KK di tempat.</p><p>\"Inovasi Sidang Terpadu ini adalah wujud nyata asas peradilan yang cepat, sederhana, dan biaya ringan. Warga tidak perlu menempuh perjalanan jauh ke ibukota kabupaten demi mendapatkan kepastian hukum keluarga,\" tegas Ketua PA Polewali.</p>', 'berita-1.jpg', 1, 342, 'publish', '2026-11-18 09:30:00'),
(2, 'Peluncuran Aplikasi Inovasi SICEKATAN 2.0 untuk Validasi Akta Cerai Mandiri', 'peluncuran-aplikasi-inovasi-sicekatan-20-untuk-validasi-akta-cerai-mandiri', 'Inovasi', '<p>Pengadilan Agama Polewali resmi merilis pembaruan sistem aplikasi <strong>SICEKATAN (Sistem Informasi Cek Keaslian Akta Cerai Mandar) Versi 2.0</strong>. Aplikasi ini memungkinkan masyarakat, instansi perbankan, dan KUA se-Sulawesi Barat untuk memverifikasi keaslian akta cerai yang diterbitkan PA Polewali secara real-time melalui pemindaian QR-Code resmi.</p><p>Dengan pembaruan ini, pemalsuan dokumen akta cerai dapat dicegah secara total. Masyarakat cukup memasukkan nomor seri akta cerai atau nomor perkara untuk mendapatkan informasi resmi status akta tanpa dipungut biaya sepeserpun.</p>', 'berita-2.jpg', 1, 521, 'publish', '2026-11-15 14:15:00'),
(3, 'Pengumuman Jadwal Pelaksanaan Sidang dan Pelayanan Selama Akhir Tahun 2026', 'pengumuman-jadwal-pelaksanaan-sidang-dan-pelayanan-selama-akhir-tahun-2026', 'Pengumuman', '<p>Diumumkan kepada seluruh advokat, para pihak berperkara, dan masyarakat Kabupaten Polewali Mandar bahwa pelayanan pendaftaran perkara dan persidangan di Pengadilan Agama Polewali Kelas I B tetap berjalan prima sesuai jam kerja dinas resmi.</p><p>Pendaftaran perkara secara online melalui portal <em>e-Court Mahkamah Agung RI</em> dapat diakses 24 jam penuh setiap hari. Untuk informasi lebih lanjut mengenai panggilan dan jadwal sidang silakan mengakses menu Layanan Hukum pada portal ini atau menghubungi WhatsApp PTSP PA Polewali.</p>', 'berita-3.jpg', 1, 289, 'publish', '2026-11-10 11:00:00'),
(4, 'Implementasi Hak-Hak Perempuan dan Anak Pasca Perceraian di Wilayah Hukum PA Polewali', 'implementasi-hak-hak-perempuan-dan-anak-pasca-perceraian-di-wilayah-hukum-pa-polewali', 'Artikel', '<p>Perlindungan terhadap hak-hak perempuan dan anak pasca perceraian senantiasa menjadi perhatian serius Mahkamah Agung Republik Indonesia, khususnya Badan Peradilan Agama. Dalam Perma Nomor 3 Tahun 2017 tentang Pedoman Mengadili Perkara Perempuan Berhadapan dengan Hukum, ditegaskan kewajiban hakim untuk memberikan pertimbangan yang adil terkait nafkah iddah, mut\'ah, madhiyah, serta hak asuh dan nafkah hadhanah anak.</p><p>Di Pengadilan Agama Polewali, eksekusi pemenuhan hak anak dan mantan istri diperkuat dengan kerja sama antarlembaga, sehingga hak anak atas kelangsungan pendidikan dan masa depan tidak terabaikan meskipun ikatan pernikahan orang tua telah berakhir.</p>', 'berita-4.jpg', 1, 412, 'publish', '2026-11-05 10:20:00'),
(5, 'PA Polewali Resmikan Jalur Khusus Pemandu dan Fasilitas Ramah Disabilitas di PTSP', 'pa-polewali-resmikan-jalur-khusus-pemandu-dan-fasilitas-ramah-disabilitas-di-ptsp', 'Berita', '<p>Mewujudkan peradilan inklusif bagi kelompok rentan, Pengadilan Agama Polewali meresmikan fasilitas komprehensif ramah disabilitas meliputi tactile paving (jalur pemandu tuna netra), kursi roda khusus, loket prioritas rendah, ruang laktasi yang nyaman, parkir khusus disabilitas, serta formulir pelayanan berhuruf braille.</p><p>Petugas PTSP PA Polewali juga telah dibekali pelatihan bahasa isyarat dasar bekerja sama dengan SLB Negeri Polewali, demi menjamin aksesibilitas tanpa batas bagi penyandang disabilitas.</p>', 'berita-5.jpg', 1, 195, 'publish', '2026-10-28 08:45:00');

-- 5. Jadwal Sidang
CREATE TABLE `jadwal_sidang` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `tanggal_sidang` DATE NOT NULL,
  `nomor_perkara` VARCHAR(100) NOT NULL,
  `ruang_sidang` VARCHAR(50) NOT NULL,
  `majelis_hakim` VARCHAR(255) NOT NULL,
  `panitera_pengganti` VARCHAR(100) NOT NULL,
  `jenis_perkara` VARCHAR(100) NOT NULL,
  `agenda` VARCHAR(255) NOT NULL,
  `status` ENUM('Akan Sidang', 'Sedang Sidang', 'Selesai', 'Ditunda') DEFAULT 'Akan Sidang',
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `jadwal_sidang` (`id`, `tanggal_sidang`, `nomor_perkara`, `ruang_sidang`, `majelis_hakim`, `panitera_pengganti`, `jenis_perkara`, `agenda`, `status`) VALUES
(1, CURRENT_DATE(), '482/Pdt.G/2026/PA.Pol', 'Ruang Sidang Utama', 'M. Zaenal Fanani, S.H.I., M.H. (Ketua)', 'H. Baharuddin, S.H.', 'Cerai Gugat', 'Mediasi / Pembacaan Gugatan', 'Sedang Sidang'),
(2, CURRENT_DATE(), '485/Pdt.G/2026/PA.Pol', 'Ruang Sidang Utama', 'M. Zaenal Fanani, S.H.I., M.H. (Ketua)', 'H. Baharuddin, S.H.', 'Cerai Talak', 'Pembuktian Penggugat', 'Akan Sidang'),
(3, CURRENT_DATE(), '128/Pdt.P/2026/PA.Pol', 'Ruang Sidang Garuda', 'H. Ahmad Syarif, S.H.I. (Ketua Majelis)', 'Dra. Hj. Nurjannah', 'Dispensasi Kawin', 'Pemeriksaan Para Calon dan Orang Tua', 'Akan Sidang'),
(4, CURRENT_DATE(), '130/Pdt.P/2026/PA.Pol', 'Ruang Sidang Garuda', 'H. Ahmad Syarif, S.H.I. (Ketua Majelis)', 'Dra. Hj. Nurjannah', 'Itsbat Nikah', 'Pemeriksaan Saksi dan Bukti', 'Akan Sidang'),
(5, CURRENT_DATE(), '501/Pdt.G/2026/PA.Pol', 'Ruang Sidang Utama', 'M. Zaenal Fanani, S.H.I., M.H. (Ketua)', 'M. Rusli, S.Ag.', 'Harta Bersama', 'Musyawarah Majelis / Putusan', 'Akan Sidang'),
(6, DATE_ADD(CURRENT_DATE(), INTERVAL 1 DAY), '503/Pdt.G/2026/PA.Pol', 'Ruang Sidang Utama', 'Majelis Hakim II', 'H. Baharuddin, S.H.', 'Cerai Gugat', 'Panggilan Pertama Pihak Tergugat', 'Akan Sidang'),
(7, DATE_ADD(CURRENT_DATE(), INTERVAL 1 DAY), '132/Pdt.P/2026/PA.Pol', 'Ruang Sidang Garuda', 'Majelis Hakim I', 'Dra. Hj. Nurjannah', 'Penetapan Ahli Waris', 'Pemeriksaan Bukti Surat dan Saksi', 'Akan Sidang');

-- 6. Panggilan Ghaib
CREATE TABLE `panggilan_ghaib` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nomor_perkara` VARCHAR(100) NOT NULL,
  `nama_tergugat` VARCHAR(150) NOT NULL,
  `nama_penggugat` VARCHAR(150) NOT NULL,
  `alamat_terakhir` TEXT NOT NULL,
  `tanggal_sidang` DATE NOT NULL,
  `dokumen_relaas` VARCHAR(255) NULL,
  `keterangan` TEXT NULL,
  `status` ENUM('Aktif', 'Selesai') DEFAULT 'Aktif',
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `panggilan_ghaib` (`id`, `nomor_perkara`, `nama_tergugat`, `nama_penggugat`, `alamat_terakhir`, `tanggal_sidang`, `dokumen_relaas`, `keterangan`, `status`) VALUES
(1, '450/Pdt.G/2026/PA.Pol', 'Rustam bin Samsul', 'Nurmawati binti Daeng Masiga', 'Dahulu beralamat di Kelurahan Madatte, Kec. Polewali, Kab. Polewali Mandar, sekarang tidak diketahui alamatnya di wilayah NKRI maupun luar negeri', '2026-12-05', 'relaas-450-2026.pdf', 'Panggilan ke-1 melalui pengumuman media massa dan portal resmi pengadilan', 'Aktif'),
(2, '461/Pdt.G/2026/PA.Pol', 'Muhammad Aris bin Kadir', 'Siti Rahma binti Bahar', 'Dahulu beralamat di Desa Sugihwaras, Kec. Wonomulyo, Kab. Polewali Mandar, sekarang tidak diketahui keberadaannya', '2026-12-12', 'relaas-461-2026.pdf', 'Panggilan ke-2 persidangan perkara cerai gugat', 'Aktif'),
(3, '475/Pdt.G/2026/PA.Pol', 'Firman bin Sudirman', 'Karmila binti Hasbi', 'Dahulu beralamat di Desa Karama, Kec. Tinambung, Kab. Polewali Mandar, sekarang ghaib', '2026-12-20', 'relaas-475-2026.pdf', 'Panggilan resmi sesuai ketentuan hukum acara perdata', 'Aktif');

-- 7. Statistik Perkara
CREATE TABLE `statistik_perkara` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `tahun` INT NOT NULL,
  `bulan` VARCHAR(20) NOT NULL,
  `sisa_lalu` INT DEFAULT 0,
  `masuk` INT DEFAULT 0,
  `putus` INT DEFAULT 0,
  `sisa_sekarang` INT DEFAULT 0,
  `rasio_penyelesaian` DECIMAL(5,2) DEFAULT 0.00,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `statistik_perkara` (`tahun`, `bulan`, `sisa_lalu`, `masuk`, `putus`, `sisa_sekarang`, `rasio_penyelesaian`) VALUES
(2026, 'Januari', 42, 85, 78, 49, 91.76),
(2026, 'Februari', 49, 90, 84, 55, 93.33),
(2026, 'Maret', 55, 110, 102, 63, 92.73),
(2026, 'April', 63, 76, 81, 58, 95.29),
(2026, 'Mei', 58, 88, 85, 61, 96.59),
(2026, 'Juni', 61, 95, 98, 58, 97.03),
(2026, 'Juli', 58, 104, 101, 61, 97.12),
(2026, 'Agustus', 61, 92, 94, 59, 97.83),
(2026, 'September', 59, 87, 90, 56, 98.20),
(2026, 'Oktober', 56, 94, 96, 54, 98.60);

-- 8. Dokumen SAKIP & Keuangan
CREATE TABLE `dokumen_sakip` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `kategori` ENUM('Renstra', 'RKT', 'Rencana Aksi', 'PK', 'IKU', 'LKjIP', 'DIPA', 'LRA', 'CALK', 'PBJ', 'Laporan Tahunan') NOT NULL,
  `judul` VARCHAR(255) NOT NULL,
  `tahun` VARCHAR(20) NOT NULL,
  `file_url` VARCHAR(255) NOT NULL,
  `keterangan` TEXT NULL,
  `urutan` INT DEFAULT 1,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `dokumen_sakip` (`kategori`, `judul`, `tahun`, `file_url`, `keterangan`, `urutan`) VALUES
('Renstra', 'Rencana Strategis (Renstra) Pengadilan Agama Polewali Tahun 2025-2029', '2025-2029', 'renstra-pa-polewali-2025-2029.pdf', 'Dokumen Renstra resmi 5 tahunan', 1),
('Renstra', 'Reviu Rencana Strategis (Renstra) PA Polewali Tahun 2020-2024', '2020-2024', 'reviu-renstra-pa-polewali-2020-2024.pdf', 'Dokumen evaluasi dan reviu Renstra', 2),
('RKT', 'Rencana Kinerja Tahunan (RKT) Pengadilan Agama Polewali Tahun 2026', '2026', 'rkt-pa-polewali-2026.pdf', 'Target kinerja tahun berjalan', 1),
('RKT', 'Rencana Kinerja Tahunan (RKT) Pengadilan Agama Polewali Tahun 2025', '2025', 'rkt-pa-polewali-2025.pdf', 'Dokumen RKT tahun sebelumnya', 2),
('Rencana Aksi', 'Rencana Aksi Kinerja PA Polewali Tahun 2026', '2026', 'rencana-aksi-kinerja-2026.pdf', 'Matriks rencana aksi pencapaian indikator kinerja', 1),
('PK', 'Perjanjian Kinerja (PK) Ketua PA Polewali dengan Ketua PTA Sulbar Tahun 2026', '2026', 'perjanjian-kinerja-2026.pdf', 'Pakta integritas dan penetapan kinerja pimpinan', 1),
('IKU', 'Indikator Kinerja Utama (IKU) dan Reviu IKU Pengadilan Agama Polewali Tahun 2026', '2026', 'iku-pa-polewali-2026.pdf', 'Buku standar pengukuran kinerja utama', 1),
('LKjIP', 'Laporan Kinerja Instansi Pemerintah (LKjIP) PA Polewali Tahun 2025', '2025', 'lkjip-pa-polewali-2025.pdf', 'Laporan akuntabilitas kinerja instansi pemerintah', 1),
('LKjIP', 'Laporan Kinerja Instansi Pemerintah (LKjIP) PA Polewali Tahun 2024', '2024', 'lkjip-pa-polewali-2024.pdf', 'Laporan akuntabilitas kinerja instansi pemerintah', 2),
('DIPA', 'DIPA 01 (Badan Urusan Administrasi) PA Polewali Tahun Anggaran 2026', '2026', 'dipa-01-2026.pdf', 'Daftar Isian Pelaksanaan Anggaran DIPA 01', 1),
('DIPA', 'DIPA 04 (Direktorat Jenderal Badan Peradilan Agama) PA Polewali Tahun Anggaran 2026', '2026', 'dipa-04-2026.pdf', 'Daftar Isian Pelaksanaan Anggaran DIPA 04 Bantuan Hukum & Layanan Sidang', 2),
('LRA', 'Laporan Realisasi Anggaran (LRA) PA Polewali Triwulan III Tahun 2026', '2026', 'lra-tw3-2026.pdf', 'Akuntabilitas daya serap anggaran DIPA 01 dan DIPA 04', 1),
('CALK', 'Catatan Atas Laporan Keuangan (CALK) Audited PA Polewali Tahun 2025', '2025', 'calk-pa-polewali-2025.pdf', 'Penjelasan rincian neraca aset dan belanja negara', 1),
('PBJ', 'Rencana Umum Pengadaan Barang dan Jasa (RUP PBJ) Tahun Anggaran 2026', '2026', 'rup-pbj-2026.pdf', 'Informasi paket pengadaan sarana prasarana dinas', 1),
('Laporan Tahunan', 'Laporan Tahunan Pelaksanaan Kegiatan PA Polewali Tahun 2025', '2025', 'laptah-pa-polewali-2025.pdf', 'Buku laporan tahunan kinerja yudisial dan non-yudisial', 1),
('Laporan Tahunan', 'Laporan Tahunan Pelaksanaan Kegiatan PA Polewali Tahun 2024', '2024', 'laptah-pa-polewali-2024.pdf', 'Buku laporan tahunan kinerja yudisial dan non-yudisial', 2);

-- 9. LHKPN
CREATE TABLE `lhkpn` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nama_pejabat` VARCHAR(150) NOT NULL,
  `jabatan` VARCHAR(150) NOT NULL,
  `tahun` INT NOT NULL,
  `file_url` VARCHAR(255) NOT NULL,
  `status_verifikasi` VARCHAR(50) DEFAULT 'Terverifikasi KPK Lengkap',
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `lhkpn` (`nama_pejabat`, `jabatan`, `tahun`, `file_url`, `status_verifikasi`) VALUES
('M. Zaenal Fanani, S.H.I., M.H.', 'Ketua Pengadilan Agama Polewali', 2025, 'lhkpn-zaenal-fanani-2025.pdf', 'Terverifikasi KPK Lengkap'),
('M. Zaenal Fanani, S.H.I., M.H.', 'Ketua Pengadilan Agama Polewali', 2024, 'lhkpn-zaenal-fanani-2024.pdf', 'Terverifikasi KPK Lengkap'),
('H. Ahmad Syarif, S.H.I.', 'Wakil Ketua PA Polewali', 2025, 'lhkpn-ahmad-syarif-2025.pdf', 'Terverifikasi KPK Lengkap'),
('H. Baharuddin, S.H.', 'Panitera PA Polewali', 2025, 'lhkpn-baharuddin-2025.pdf', 'Terverifikasi KPK Lengkap'),
('Samsul, S.Ag., M.H.', 'Sekretaris PA Polewali', 2025, 'lhkpn-samsul-2025.pdf', 'Terverifikasi KPK Lengkap');

-- 10. Pegawai & Pimpinan
CREATE TABLE `pegawai` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nama` VARCHAR(150) NOT NULL,
  `nip` VARCHAR(50) NULL,
  `jabatan` VARCHAR(150) NOT NULL,
  `kategori` ENUM('Pimpinan', 'Hakim', 'Kepaniteraan', 'Kesekretariatan') NOT NULL,
  `pangkat_gol` VARCHAR(50) NULL,
  `tmt_jabatan` VARCHAR(50) NULL,
  `tmt_bekerja` VARCHAR(50) NULL,
  `pendidikan_terakhir` VARCHAR(100) NULL,
  `riwayat_jabatan` TEXT NULL,
  `foto` VARCHAR(255) NULL,
  `urutan` INT DEFAULT 1,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `pegawai` (`nama`, `nip`, `jabatan`, `kategori`, `pangkat_gol`, `tmt_jabatan`, `tmt_bekerja`, `pendidikan_terakhir`, `riwayat_jabatan`, `foto`, `urutan`) VALUES
('M. Zaenal Fanani, S.H.I., M.H.', '198107222007041001', 'Ketua Pengadilan Agama Polewali', 'Pimpinan', 'Pembina Tk. I (IV/b)', '2023-08-15', '2007-04-01', 'S2 Magister Hukum', 'Hakim PA Maros (2012-2016), Wakil Ketua PA Majene (2019-2022), Ketua PA Polewali (2023-sekarang)', 'pimpinan-ketua.jpg', 1),
('H. Ahmad Syarif, S.H.I.', '198305142009121003', 'Wakil Ketua Pengadilan Agama Polewali', 'Pimpinan', 'Pembina (IV/a)', '2024-02-01', '2009-12-01', 'S1 Hukum Islam', 'Hakim PA Jeneponto (2015-2020), Hakim PA Polewali (2020-2023), Wakil Ketua PA Polewali (2024-sekarang)', 'pimpinan-wakil.jpg', 2),
('Dra. Hj. Maryam, M.H.', '196811201994032002', 'Hakim Madya Pratama', 'Hakim', 'Pembina Utama Muda (IV/c)', '2021-03-10', '1994-03-01', 'S2 Magister Hukum', 'Hakim Pengadilan Agama Polewali', 'hakim-1.jpg', 3),
('Muh. Ridwan, S.H.I., M.H.', '198509122011011008', 'Hakim Pratama Muda', 'Hakim', 'Penata Tk. I (III/d)', '2022-07-15', '2011-01-01', 'S2 Ilmu Hukum', 'Hakim Pengadilan Agama Polewali', 'hakim-2.jpg', 4),
('H. Baharuddin, S.H.', '196904121991031004', 'Panitera', 'Kepaniteraan', 'Pembina (IV/a)', '2022-01-18', '1991-03-01', 'S1 Ilmu Hukum', 'Panitera Muda Gugatan, Panitera PA Polewali', 'panitera.jpg', 5),
('Samsul, S.Ag., M.H.', '197408151998031003', 'Sekretaris', 'Kesekretariatan', 'Pembina (IV/a)', '2021-11-01', '1998-03-01', 'S2 Magister Hukum', 'Kasubbag Kepegawaian, Sekretaris PA Polewali', 'sekretaris.jpg', 6),
('M. Rusli, S.Ag.', '197602052002121002', 'Panitera Muda Gugatan', 'Kepaniteraan', 'Penata Tk. I (III/d)', '2020-04-01', '2002-12-01', 'S1 Syariah', 'Panitera Pengganti, Panmud Gugatan', 'panmud-gugatan.jpg', 7),
('Dra. Hj. Nurjannah', '197103141999032001', 'Panitera Muda Permohonan', 'Kepaniteraan', 'Penata Tk. I (III/d)', '2020-09-01', '1999-03-01', 'S1 Syariah', 'Panitera Pengganti, Panmud Permohonan', 'panmud-permohonan.jpg', 8),
('Sudirman, S.H.I.', '198006152006041005', 'Panitera Muda Hukum', 'Kepaniteraan', 'Penata Tk. I (III/d)', '2021-06-01', '2006-04-01', 'S1 Hukum Islam', 'Panitera Pengganti, Panmud Hukum', 'panmud-hukum.jpg', 9),
('Hasnawati, S.E.', '198207182008012015', 'Kasubbag Umum dan Keuangan', 'Kesekretariatan', 'Penata (III/c)', '2022-03-01', '2008-01-01', 'S1 Ekonomi', 'Pengelola Keuangan, Kasubbag Umum dan Keuangan', 'kasubbag-umum.jpg', 10);

-- 11. Inovasi Unggulan Satker
CREATE TABLE `inovasi` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nama_aplikasi` VARCHAR(100) NOT NULL,
  `singkatan` VARCHAR(50) NOT NULL,
  `deskripsi` TEXT NOT NULL,
  `icon` VARCHAR(50) DEFAULT 'bi-laptop',
  `url_aplikasi` VARCHAR(255) NOT NULL,
  `is_external` TINYINT(1) DEFAULT 0,
  `urutan` INT DEFAULT 1,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `inovasi` (`id`, `nama_aplikasi`, `singkatan`, `deskripsi`, `icon`, `url_aplikasi`, `is_external`, `urutan`) VALUES
(1, 'Sistem Informasi Cek Keaslian Akta Cerai Mandar', 'SICEKATAN', 'Layanan verifikasi dan autentikasi keaslian dokumen Akta Cerai secara real-time melalui pemindaian barcode/QR code resmi PA Polewali.', 'bi-patch-check-fill', '/inovasi#sicekatan', 0, 1),
(2, 'Sistem Informasi Informasi & Notifikasi Perkara', 'SIMODIS', 'Aplikasi penelusuran status perkara, jadwal sidang hari ini, dan tahapan amar putusan melalui pesan otomatis WhatsApp kepada para pihak.', 'bi-phone-vibrate', '/inovasi#simodis', 0, 2),
(3, 'Sistem Informasi Administrasi Surat Mandar', 'SIAS', 'Digitalisasi pengelolaan arsip persuratan dinas masuk dan keluar, disposisi elektronik pimpinan serta tracking surat.', 'bi-envelope-paper-heart', '/inovasi#sias', 0, 3),
(4, 'Antrian PTSP dan Persidangan Online', 'ANTRIAN ONLINE', 'Pengambilan nomor antrian pelayanan PTSP dan antrian sidang secara mandiri dari smartphone sebelum tiba di pengadilan.', 'bi-ticket-detailed', '/inovasi#antrian', 0, 4),
(5, 'Layanan Antar Produk Pengadilan untuk Kaum Rentan', 'SI-MANDA PEDULI', 'Inovasi pengantaran Akta Cerai dan Salinan Putusan langsung ke alamat penyandang disabilitas, lansia, dan ibu hamil di Kabupaten Polewali Mandar.', 'bi-heart-pulse-fill', '/inovasi#simanda', 0, 5);

-- 12. PPID Permohonan Informasi
CREATE TABLE `ppid_permohonan` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nomor_registrasi` VARCHAR(50) NOT NULL UNIQUE,
  `nama_pemohon` VARCHAR(150) NOT NULL,
  `nik` VARCHAR(30) NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `no_telp` VARCHAR(50) NOT NULL,
  `pekerjaan` VARCHAR(100) NOT NULL,
  `rincian_informasi` TEXT NOT NULL,
  `tujuan_penggunaan` TEXT NOT NULL,
  `status` ENUM('Menunggu', 'Diproses', 'Dikabulkan', 'Ditolak') DEFAULT 'Menunggu',
  `alasan_penolakan` TEXT NULL,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `ppid_permohonan` (`nomor_registrasi`, `nama_pemohon`, `nik`, `email`, `no_telp`, `pekerjaan`, `rincian_informasi`, `tujuan_penggunaan`, `status`) VALUES
('PPID-2026-001', 'Andi Ilham Ramadhan', '7604011504950001', 'ilham.ramadhan@gmail.com', '081242339988', 'Peneliti / Akademisi Unsulbar', 'Data rekapitulasi perkara dispensasi kawin periode tahun 2024-2025 di Kab. Polewali Mandar', 'Riset penulisan tesis magister hukum keluarga', 'Dikabulkan'),
('PPID-2026-002', 'Siti Maryam S.H.', '7604024806920003', 'maryam.advokat@gmail.com', '085299443321', 'Advokat / Praktisi Hukum', 'Informasi SK Radius Panjar Biaya Panggilan perkara terbaru', 'Penyusunan anggaran biaya panjar klien', 'Dikabulkan'),
('PPID-2026-003', 'Fahri Darmawan', '7604031201980004', 'fahri.darmawan@gmail.com', '082188776655', 'Mahasiswa', 'Statistik penyelesaian sengketa waris perdata Islam tahun 2025', 'Penyusunan skripsi fakultas hukum', 'Menunggu');

-- 13. Pengaduan Masyarakat (SIWAS MARI)
CREATE TABLE `pengaduan` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nomor_tiket` VARCHAR(50) NOT NULL UNIQUE,
  `inisial_pelapor` VARCHAR(50) NOT NULL,
  `jenis_pelanggaran` VARCHAR(100) NOT NULL,
  `deskripsi` TEXT NOT NULL,
  `status` ENUM('Diterima', 'Investigasi', 'Selesai Ditegur', 'Diberikan Sanksi', 'Tidak Terbukti') DEFAULT 'Diterima',
  `tindak_lanjut` TEXT NULL,
  `hukuman_disiplin` VARCHAR(255) NULL,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `pengaduan` (`nomor_tiket`, `inisial_pelapor`, `jenis_pelanggaran`, `deskripsi`, `status`, `tindak_lanjut`, `hukuman_disiplin`) VALUES
('DUMAS-2026-001', 'Pelapor RA', 'Pelayanan Publik & Kedisiplinan', 'Keterlambatan pembukaan loket antrian prioritas pada pagi hari pukul 08.00 WITA', 'Selesai Ditegur', 'Dilakukan verifikasi CCTV dan pembinaan langsung oleh Kasubbag Umum kepada petugas piket', 'Teguran lisan dan evaluasi SOP apel pagi'),
('DUMAS-2026-002', 'Pelapor MS', 'Etika & Tata Krama Pelayanan', 'Petugas keamanan kurang ramah saat mengarahkan parkir kendaraan difabel', 'Selesai Ditegur', 'Pengelola keamanan dipanggil oleh Sekretaris dan diikutsertakan dalam pelatihan hospitality PTSP', 'Teguran administratif internal');

-- 14. Hasil Survei Kepuasan (SKM & SPAK)
CREATE TABLE `survei` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `jenis_survei` ENUM('SKM', 'SPAK', 'SPKP') NOT NULL,
  `nama_responden` VARCHAR(100) NOT NULL,
  `jenis_kelamin` ENUM('L', 'P') NOT NULL,
  `pendidikan` VARCHAR(50) NOT NULL,
  `pekerjaan` VARCHAR(50) NOT NULL,
  `q1` TINYINT(1) NOT NULL,
  `q2` TINYINT(1) NOT NULL,
  `q3` TINYINT(1) NOT NULL,
  `q4` TINYINT(1) NOT NULL,
  `q5` TINYINT(1) NOT NULL,
  `q6` TINYINT(1) NOT NULL,
  `saran` TEXT NULL,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `survei` (`jenis_survei`, `nama_responden`, `jenis_kelamin`, `pendidikan`, `pekerjaan`, `q1`, `q2`, `q3`, `q4`, `q5`, `q6`, `saran`) VALUES
('SKM', 'M. Fadli', 'L', 'S1', 'Wiraswasta', 4, 4, 4, 4, 4, 4, 'Pelayanan PTSP sangat ramah dan ruang tunggu ber-AC sangat nyaman.'),
('SKM', 'Nurlina', 'P', 'SMA', 'Ibu Rumah Tangga', 4, 4, 3, 4, 4, 4, 'Proses pembuatan akta cerai cepat dan teratur.'),
('SPAK', 'H. Basri', 'L', 'S1', 'PNS', 4, 4, 4, 4, 4, 4, 'Tidak ada calo, semua pembayaran resmi melalui transfer bank.'),
('SPKP', 'Hasriani', 'P', 'D3', 'Karyawan Swasta', 4, 4, 4, 4, 4, 4, 'Petugas informatif dalam menjelaskan tahapan gugatan perdata.');

-- 15. Visitor Logs
CREATE TABLE `visitor_logs` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `ip_address` VARCHAR(50) NOT NULL,
  `user_agent` TEXT NULL,
  `visit_date` DATE NOT NULL,
  `visit_time` TIME NOT NULL,
  `page_url` VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seed recent visitor logs to demonstrate realistic traffic statistics
INSERT INTO `visitor_logs` (`ip_address`, `user_agent`, `visit_date`, `visit_time`, `page_url`) VALUES
('127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64)', CURRENT_DATE(), '08:15:00', '/'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64)', CURRENT_DATE(), '08:30:00', '/layanan/jadwal-sidang'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64)', CURRENT_DATE(), '09:10:00', '/berita'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64)', DATE_SUB(CURRENT_DATE(), INTERVAL 1 DAY), '14:20:00', '/'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64)', DATE_SUB(CURRENT_DATE(), INTERVAL 1 DAY), '15:11:00', '/layanan/sipp');

SET FOREIGN_KEY_CHECKS = 1;
