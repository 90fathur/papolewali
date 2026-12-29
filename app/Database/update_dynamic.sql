-- Dynamic Category, Dynamic Roles & Access Control, and Dynamic Sliders
SET FOREIGN_KEY_CHECKS = 0;

-- 1. Table Kategori Berita Dinamis
CREATE TABLE IF NOT EXISTS `kategori_berita` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nama_kategori` VARCHAR(100) NOT NULL UNIQUE,
  `slug` VARCHAR(100) NOT NULL UNIQUE,
  `deskripsi` VARCHAR(255) NULL,
  `warna_badge` VARCHAR(20) DEFAULT 'success',
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `kategori_berita` (`id`, `nama_kategori`, `slug`, `deskripsi`, `warna_badge`) VALUES
(1, 'Berita', 'berita', 'Kabar dan kegiatan pelayanan hukum pengadilan', 'success'),
(2, 'Pengumuman', 'pengumuman', 'Pengumuman resmi kedinasan dan pemanggilan', 'warning'),
(3, 'Artikel', 'artikel', 'Artikel dan kajian hukum perdata peradilan agama', 'primary'),
(4, 'Inovasi', 'inovasi', 'Pengembangan aplikasi dan inovasi pelayanan publik', 'info'),
(5, 'Siaran Pers', 'siaran-pers', 'Pernyataan pers dan rilis resmi humas', 'danger'),
(6, 'Zona Integritas', 'zona-integritas', 'Publikasi pembangunan zona integritas WBK dan WBBM', 'secondary')
ON DUPLICATE KEY UPDATE `nama_kategori`=VALUES(`nama_kategori`);

-- Update posts table category column to VARCHAR(100) so it's fully dynamic
ALTER TABLE `posts` MODIFY COLUMN `category` VARCHAR(100) NOT NULL DEFAULT 'Berita';

-- 2. Table Roles & Dynamic Permissions
CREATE TABLE IF NOT EXISTS `roles` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nama_role` VARCHAR(50) NOT NULL UNIQUE,
  `deskripsi` VARCHAR(255) NULL,
  `permissions` TEXT NOT NULL,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `roles` (`id`, `nama_role`, `deskripsi`, `permissions`) VALUES
(1, 'Superadmin', 'Akses penuh ke seluruh modul sistem administrasi', '["dashboard","berita","kategori","jadwal","ghaib","sakip","lhkpn","pegawai","inovasi","ppid","pengaduan","survei","slider","pengaturan","users","roles"]'),
(2, 'Admin TI', 'Administrator Teknologi Informasi dan Pengelola Konten Website', '["dashboard","berita","kategori","jadwal","ghaib","sakip","lhkpn","pegawai","inovasi","ppid","pengaduan","survei","slider","pengaturan"]'),
(3, 'Operator Kepaniteraan', 'Operator administrasi perkara, jadwal sidang, dan panggilan ghaib', '["dashboard","jadwal","ghaib"]'),
(4, 'Operator Kesekretariatan', 'Pengelola dokumen SAKIP, keuangan DIPA, dan data pegawai', '["dashboard","sakip","lhkpn","pegawai"]'),
(5, 'Humas & PPID', 'Pengelola publikasi berita, permohonan informasi PPID, dan pengaduan masyarakat', '["dashboard","berita","kategori","ppid","pengaduan","survei"]')
ON DUPLICATE KEY UPDATE `permissions`=VALUES(`permissions`);

-- Update users table to link to role_id
ALTER TABLE `users` ADD COLUMN IF NOT EXISTS `role_id` INT DEFAULT 1 AFTER `role`;
UPDATE `users` SET `role_id` = 1 WHERE `id` = 1;

SET FOREIGN_KEY_CHECKS = 1;
