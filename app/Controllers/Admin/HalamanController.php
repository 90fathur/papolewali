<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class HalamanController extends BaseController
{
    /**
     * Registry of all frontend navbar pages editable via Summernote CMS
     * (stored dynamically in the existing `settings` table — zero DB migration needed).
     *
     * @var array<string, array{group: string, label: string, url: string, desc: string}>
     */
    public static array $pages = [
        // 1. Profil Pengadilan
        'visi_misi' => [
            'group' => 'Profil Pengadilan',
            'label' => 'Visi dan Misi',
            'url'   => 'profil/visi-misi',
            'desc'  => 'Visi, misi, dan tujuan strategis satuan kerja',
        ],
        'tugas_fungsi' => [
            'group' => 'Profil Pengadilan',
            'label' => 'Tugas Pokok & Fungsi',
            'url'   => 'profil/tugas-fungsi',
            'desc'  => 'Dasar hukum, tupoksi, dan kewenangan peradilan',
        ],

        // 2. Layanan Hukum
        'biaya_panjar' => [
            'group' => 'Layanan Hukum',
            'label' => 'Panjar Biaya & SK Radius',
            'url'   => 'layanan/biaya-panjar',
            'desc'  => 'Informasi biaya panjar perkara & lampiran SK Radius',
        ],
        'prosedur' => [
            'group' => 'Layanan Hukum',
            'label' => 'Prosedur Berperkara',
            'url'   => 'layanan/prosedur',
            'desc'  => 'Alur tingkat pertama, banding, kasasi, PK, & pengambilan produk',
        ],
        'posbakum_prodeo' => [
            'group' => 'Layanan Hukum',
            'label' => 'Posbakum & Prodeo',
            'url'   => 'layanan/posbakum-prodeo',
            'desc'  => 'Hak pencari keadilan, bantuan hukum gratis, dan syarat SKTM',
        ],
        'mediasi' => [
            'group' => 'Layanan Hukum',
            'label' => 'Mediasi di Pengadilan',
            'url'   => 'layanan/mediasi',
            'desc'  => 'Panduan mediasi (Perma 1/2016) & daftar Hakim Mediator',
        ],
        'laporan_biaya' => [
            'group' => 'Layanan Hukum',
            'label' => 'Laporan Biaya Perkara & Sisa Panjar',
            'url'   => 'layanan/laporan-biaya',
            'desc'  => 'Tabel atau PDF laporan penggunaan biaya perkara & sisa panjar',
        ],
        'sipp' => [
            'group' => 'Layanan Hukum',
            'label' => 'Penelusuran Perkara (SIPP)',
            'url'   => 'layanan/sipp',
            'desc'  => 'Panduan & informasi akses aplikasi SIPP',
        ],
        'ecourt' => [
            'group' => 'Layanan Hukum',
            'label' => 'Portal e-Court MA RI',
            'url'   => 'layanan/ecourt',
            'desc'  => 'Informasi e-Filing, e-Payment, e-Summons, & e-Litigation',
        ],
        'putusan' => [
            'group' => 'Layanan Hukum',
            'label' => 'Direktori Putusan MA RI',
            'url'   => 'layanan/putusan',
            'desc'  => 'Panduan direktori putusan & kebijakan anonimisasi',
        ],

        // 3. Layanan Publik & Dumas
        'maklumat' => [
            'group' => 'Layanan Publik & Dumas',
            'label' => 'Maklumat & Standar Pelayanan',
            'url'   => 'layanan-publik/maklumat',
            'desc'  => 'Piagam maklumat pelayanan & standar pelayanan SK KMA',
        ],
        'disabilitas' => [
            'group' => 'Layanan Publik & Dumas',
            'label' => 'Kelompok Rentan & Disabilitas',
            'url'   => 'layanan-publik/disabilitas',
            'desc'  => 'Standar fasilitas & layanan ramah disabilitas',
        ],

        // 4. Berita & Publikasi
        'galeri' => [
            'group' => 'Berita & Publikasi',
            'label' => 'Galeri Infografis & Pelayanan',
            'url'   => 'galeri',
            'desc'  => 'Dokumentasi foto pelayanan, sidang keliling, & infografis',
        ],
    ];

    public function index(): string
    {
        $settings = $this->settingModel->getAllKeyValue();

        $grouped = [];
        foreach (self::$pages as $slug => $meta) {
            $mode     = (string) ($settings["page_{$slug}_mode"] ?? 'default');
            $konten   = (string) ($settings["page_{$slug}_konten"] ?? '');
            $lampiran = (string) ($settings["page_{$slug}_lampiran"] ?? '');

            $grouped[$meta['group']][] = array_merge($meta, [
                'slug'        => $slug,
                'is_custom'   => $mode === 'custom' && trim(strip_tags($konten, '<img><iframe><table>')) !== '',
                'has_lampiran'=> $lampiran !== '' && is_file(FCPATH . $lampiran),
                'lampiran'    => $lampiran,
            ]);
        }

        return view('admin/halaman/index', [
            'title'       => 'Kelola Halaman Menu Dinamis - PA Polewali',
            'activeAdmin' => 'halaman',
            'grouped'     => $grouped,
            'totalPages'  => count(self::$pages),
        ]);
    }

    public function edit(string $slug)
    {
        if (!isset(self::$pages[$slug])) {
            return redirect()->to(base_url('admin/halaman'))->with('error', 'Halaman tidak ditemukan.');
        }

        $settings = $this->settingModel->getAllKeyValue();
        $meta     = self::$pages[$slug];

        return view('admin/halaman/edit', [
            'title'       => 'Edit Halaman: ' . $meta['label'] . ' - PA Polewali',
            'activeAdmin' => 'halaman',
            'slug'        => $slug,
            'meta'        => $meta,
            'mode'        => (string) ($settings["page_{$slug}_mode"] ?? 'default'),
            'judul'       => (string) ($settings["page_{$slug}_judul"] ?? ''),
            'konten'      => (string) ($settings["page_{$slug}_konten"] ?? ''),
            'lampiran'    => (string) ($settings["page_{$slug}_lampiran"] ?? ''),
            'lampiranLabel' => (string) ($settings["page_{$slug}_lampiran_label"] ?? ''),
        ]);
    }

    public function update(string $slug)
    {
        if (!isset(self::$pages[$slug])) {
            return redirect()->to(base_url('admin/halaman'))->with('error', 'Halaman tidak ditemukan.');
        }

        $meta = self::$pages[$slug];
        $errors = [];

        try {
            $mode   = $this->request->getPost('mode') === 'custom' ? 'custom' : 'default';
            $judul  = trim((string) $this->request->getPost('judul'));
            $konten = (string) $this->request->getPost('konten');
            $label  = trim((string) $this->request->getPost('lampiran_label'));

            $this->settingModel->setVal("page_{$slug}_mode", $mode);
            $this->settingModel->setVal("page_{$slug}_judul", $judul);
            $this->settingModel->setVal("page_{$slug}_konten", $konten);
            $this->settingModel->setVal("page_{$slug}_lampiran_label", $label);

            // Hapus lampiran lama jika dicentang
            if ($this->request->getPost('hapus_lampiran') === '1') {
                $old = $this->settingModel->getVal("page_{$slug}_lampiran", '');
                $this->removeAttachment($old, $slug);
                $this->settingModel->setVal("page_{$slug}_lampiran", '');
            }

            // Upload lampiran baru (PDF / Gambar maks. 5 MB)
            $file = $this->request->getFile('lampiran_file');
            if ($file && $file->getError() !== UPLOAD_ERR_NO_FILE) {
                if ($file->isValid() && !$file->hasMoved()) {
                    $ext = strtolower($file->getClientExtension());
                    if (in_array($ext, ['pdf', 'png', 'jpg', 'jpeg', 'webp'], true)) {
                        if ($file->getSizeByUnit('kb') <= 5120) {
                            $targetDir = FCPATH . 'uploads/dokumen';
                            if (!is_dir($targetDir)) {
                                mkdir($targetDir, 0755, true);
                            }
                            $old = $this->settingModel->getVal("page_{$slug}_lampiran", '');
                            $newName = "page_{$slug}_" . time() . '.' . $ext;
                            $file->move($targetDir, $newName);
                            $this->settingModel->setVal("page_{$slug}_lampiran", 'uploads/dokumen/' . $newName);
                            if ($old !== '' && basename($old) !== $newName) {
                                $this->removeAttachment($old, $slug);
                            }
                        } else {
                            $errors[] = 'Ukuran lampiran maksimal 5 MB.';
                        }
                    } else {
                        $errors[] = 'Format lampiran harus PDF, PNG, JPG, JPEG, atau WEBP.';
                    }
                } else {
                    $errors[] = 'Gagal mengunggah lampiran: ' . $file->getErrorString();
                }
            }
        } catch (\Throwable $e) {
            log_message('error', 'HalamanController::update error: ' . $e->getMessage());
            return redirect()->to(base_url('admin/halaman/edit/' . $slug))
                ->with('error', 'Terjadi kesalahan saat menyimpan halaman: ' . $e->getMessage());
        }

        if (!empty($errors)) {
            return redirect()->to(base_url('admin/halaman/edit/' . $slug))
                ->with('error', implode(' ', $errors))
                ->with('success', 'Konten teks tetap tersimpan.');
        }

        return redirect()->to(base_url('admin/halaman/edit/' . $slug))
            ->with('success', 'Halaman "' . $meta['label'] . '" berhasil diperbarui!');
    }

    public function reset(string $slug)
    {
        if (!isset(self::$pages[$slug])) {
            return redirect()->to(base_url('admin/halaman'))->with('error', 'Halaman tidak ditemukan.');
        }

        $old = $this->settingModel->getVal("page_{$slug}_lampiran", '');
        $this->removeAttachment($old, $slug);

        $this->settingModel->setVal("page_{$slug}_mode", 'default');
        $this->settingModel->setVal("page_{$slug}_judul", '');
        $this->settingModel->setVal("page_{$slug}_konten", '');
        $this->settingModel->setVal("page_{$slug}_lampiran", '');
        $this->settingModel->setVal("page_{$slug}_lampiran_label", '');

        return redirect()->to(base_url('admin/halaman'))
            ->with('success', 'Halaman "' . self::$pages[$slug]['label'] . '" dikembalikan ke konten bawaan sistem.');
    }

    private function removeAttachment(string $relativePath, string $slug): void
    {
        $safe = basename($relativePath);
        if ($safe === '' || !str_starts_with($safe, "page_{$slug}_")) {
            return;
        }
        $full = FCPATH . 'uploads/dokumen/' . $safe;
        if (is_file($full)) {
            @unlink($full);
        }
    }
}
