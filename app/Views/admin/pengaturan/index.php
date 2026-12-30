<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h5 class="fw-bold mb-0 text-dark" style="font-size: 13.5px;"><i class="bi bi-sliders text-success me-1"></i> Pengaturan Identitas Website</h5>
        <small class="text-muted" style="font-size: 11px;">Konfigurasi identitas peradilan, alamat, running text, kontak, dan tautan aplikasi</small>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <span>Pengaturan Instansi & Kontak</span>
    </div>
    <div class="card-body">
        <form id="pengaturanForm" action="<?= base_url('admin/pengaturan/update') ?>" method="post" enctype="multipart/form-data" onsubmit="return cleanMapBeforeSubmit()">
            <?= csrf_field() ?>

            <!-- PENGATURAN LOGO RESMI SATKER (DINAMIS) -->
            <div class="p-3 mb-3 border rounded bg-light">
                <div class="row align-items-center g-3">
                    <div class="col-auto text-center">
                        <label class="form-label d-block fw-bold text-dark mb-1" style="font-size: 11px;">Logo Aktif Saat Ini:</label>
                        <div class="p-2 border rounded shadow-sm d-inline-flex justify-content-center align-items-center" style="width: 90px; height: 90px; background-color: #056e4f !important;">
                            <?php 
                            $currentLogo = !empty($settings['site_logo']) ? $settings['site_logo'] : 'uploads/settings/logo.png';
                            ?>
                            <img id="logoPreview" src="<?= base_url(esc($currentLogo)) ?>" alt="Logo Saat Ini" style="max-height: 75px; max-width: 75px; object-fit: contain;">
                        </div>
                    </div>
                    <div class="col">
                        <label class="form-label fw-bold text-dark mb-1" style="font-size: 11.5px;"><i class="bi bi-image text-success me-1"></i> Unggah / Ganti Logo Website (Dinamis):</label>
                        <input type="file" name="site_logo_file" id="siteLogoInput" class="form-control form-control-sm mb-1" accept="image/png, image/jpeg, image/webp, image/svg+xml" onchange="previewLogo(event)">
                        <div class="text-muted" style="font-size: 10.5px; line-height: 1.4;">
                            <i class="bi bi-info-circle text-primary"></i> <strong>Ketentuan Logo:</strong> Format disarankan <code>PNG Transparan</code> atau <code>JPG</code>, rasio proporsional lambang Mahkamah Agung RI / PA Polewali, maksimal ukuran <strong>2 MB</strong>. Logo yang diunggah akan otomatis tampil dinamis di header utama website, footer, login panel, dan favicon browser.
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-2 mb-2">
                <div class="col-md-6">
                    <label class="form-label">Nama Satuan Kerja:</label>
                    <input type="text" name="site_title" class="form-control" value="<?= esc($settings['site_title'] ?? '') ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Semboyan / Tagline:</label>
                    <input type="text" name="site_tagline" class="form-control" value="<?= esc($settings['site_tagline'] ?? '') ?>" required>
                </div>
            </div>

            <!-- PENGATURAN ALAMAT KANTOR LENGKAP (DINAMIS) -->
            <div class="p-3 mb-2 border rounded bg-light">
                <h6 class="fw-bold text-dark mb-2" style="font-size: 11.5px;"><i class="bi bi-building text-success me-1"></i> Alamat Lengkap Kantor</h6>
                <div class="row g-2 mb-2">
                    <div class="col-md-4">
                        <label class="form-label mb-1">Jalan / Nomor Gedung:</label>
                        <input type="text" name="alamat_jalan" class="form-control form-control-sm" value="<?= esc($settings['alamat_jalan'] ?? '') ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label mb-1">Kelurahan / Desa:</label>
                        <input type="text" name="alamat_kelurahan" class="form-control form-control-sm" value="<?= esc($settings['alamat_kelurahan'] ?? '') ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label mb-1">Kecamatan:</label>
                        <input type="text" name="alamat_kecamatan" class="form-control form-control-sm" value="<?= esc($settings['alamat_kecamatan'] ?? '') ?>" required>
                    </div>
                </div>
                <div class="row g-2">
                    <div class="col-md-5">
                        <label class="form-label mb-1">Kabupaten / Kota:</label>
                        <input type="text" name="alamat_kabupaten" class="form-control form-control-sm" value="<?= esc($settings['alamat_kabupaten'] ?? '') ?>" placeholder="Contoh: Kabupaten Polewali Mandar" required>
                    </div>
                    <div class="col-md-5">
                        <label class="form-label mb-1">Provinsi:</label>
                        <input type="text" name="alamat_provinsi" class="form-control form-control-sm" value="<?= esc($settings['alamat_provinsi'] ?? '') ?>" placeholder="Contoh: Sulawesi Barat" required>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label mb-1">Kode Pos:</label>
                        <input type="text" name="kodepos" class="form-control form-control-sm" value="<?= esc($settings['kodepos'] ?? '') ?>" placeholder="91311" required>
                    </div>
                </div>
            </div>

            <div class="row g-2 mb-2">
                <div class="col-md-4">
                    <label class="form-label">Nomor Telepon Kantor:</label>
                    <input type="text" name="telepon" class="form-control" value="<?= esc($settings['telepon'] ?? '') ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">WhatsApp Pelayanan PTSP:</label>
                    <input type="text" name="whatsapp_ptsp" class="form-control" value="<?= esc($settings['whatsapp_ptsp'] ?? '') ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Email Resmi Kantor:</label>
                    <input type="email" name="email" class="form-control" value="<?= esc($settings['email'] ?? '') ?>" required>
                </div>
            </div>

            <div class="mb-2">
                <label class="form-label">Jam Pelayanan PTSP:</label>
                <input type="text" name="jam_pelayanan" class="form-control" value="<?= esc($settings['jam_pelayanan'] ?? '') ?>" required>
            </div>

            <div class="mb-2">
                <label class="form-label">Running Text / Ticker Pengumuman Depan:</label>
                <input type="text" name="running_text" class="form-control" value="<?= esc($settings['running_text'] ?? '') ?>" required>
            </div>

            <div class="row g-2 mb-2">
                <div class="col-md-6">
                    <label class="form-label">Nama Ketua Pengadilan:</label>
                    <input type="text" name="ketua_nama" class="form-control" value="<?= esc($settings['ketua_nama'] ?? '') ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">NIP Ketua Pengadilan:</label>
                    <input type="text" name="ketua_nip" class="form-control" value="<?= esc($settings['ketua_nip'] ?? '') ?>" required>
                </div>
            </div>

            <div class="row g-2 mb-2 align-items-center p-2 border rounded bg-white">
                <div class="col-auto">
                    <?php $kf = !empty($settings['ketua_foto']) ? $settings['ketua_foto'] : 'uploads/settings/ketua.jpg'; ?>
                    <img id="ketuaFotoPreview" src="<?= base_url(esc($kf)) ?>" alt="Foto Ketua" style="width: 50px; height: 50px; object-fit: cover; object-position: top center; border-radius: 50%; border: 2px solid #056e4f;">
                </div>
                <div class="col">
                    <label class="form-label mb-1" style="font-size: 11px;">Ganti Foto Resmi Ketua Pengadilan:</label>
                    <input type="file" name="ketua_foto_file" class="form-control form-control-sm" accept="image/png, image/jpeg, image/webp" onchange="previewKetuaFoto(event)">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Kata Sambutan Ketua Pengadilan:</label>
                <textarea name="ketua_sambutan" class="form-control" rows="3" required><?= esc($settings['ketua_sambutan'] ?? '') ?></textarea>
            </div>

            <!-- PENGATURAN BAGAN STRUKTUR ORGANISASI (DINAMIS) -->
            <?php
                $strukturPath = (string) ($settings['struktur_organisasi_file'] ?? '');
                $strukturExists = $strukturPath !== '' && is_file(FCPATH . $strukturPath);
                $strukturExt = $strukturExists ? strtolower(pathinfo($strukturPath, PATHINFO_EXTENSION)) : '';
                $strukturIsPdf = $strukturExt === 'pdf';
                $strukturUrl = $strukturExists ? base_url($strukturPath) : '';
            ?>
            <div id="struktur-organisasi" class="p-3 mb-3 border rounded bg-light">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h6 class="fw-bold text-dark mb-0" style="font-size: 11.5px;"><i class="bi bi-diagram-3-fill text-success me-1"></i> Bagan Struktur Organisasi (Dinamis)</h6>
                    <a href="<?= base_url('profil/struktur-organisasi') ?>" target="_blank" class="btn btn-xs btn-outline-success">
                        <i class="bi bi-box-arrow-up-right me-1"></i> Lihat Halaman
                    </a>
                </div>
                <div class="row g-3 align-items-start">
                    <div class="col-md-7">
                        <div class="mb-2">
                            <label class="form-label mb-1">Unggah Gambar / PDF Bagan Struktur Organisasi:</label>
                            <input type="file" name="struktur_organisasi_file" id="strukturFileInput" class="form-control form-control-sm" accept="image/png, image/jpeg, image/webp, application/pdf" onchange="previewStruktur(event)">
                            <div class="text-muted mt-1" style="font-size: 10.5px; line-height: 1.4;">
                                <i class="bi bi-info-circle text-primary"></i> Format didukung: <code>PNG</code>, <code>JPG</code>, <code>JPEG</code>, <code>WEBP</code>, atau <code>PDF</code> (maks. <strong>5 MB</strong>). Jika diunggah, bagan ini otomatis menggantikan bagan hierarki default pada halaman <strong>Profil &rarr; Struktur Organisasi</strong>.
                            </div>
                        </div>
                        <div class="mb-2">
                            <label class="form-label mb-1">Keterangan / Dasar SK (Opsional):</label>
                            <input type="text" name="struktur_organisasi_keterangan" class="form-control form-control-sm" value="<?= esc($settings['struktur_organisasi_keterangan'] ?? '') ?>" placeholder="Contoh: Sesuai SK Ketua Pengadilan Agama Polewali Nomor ...">
                        </div>
                        <?php if ($strukturExists): ?>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="hapus_struktur_organisasi" value="1" id="hapusStrukturCheck">
                                <label class="form-check-label text-danger" for="hapusStrukturCheck" style="font-size: 11px;">Hapus bagan yang diunggah (kembali ke bagan hierarki default)</label>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="col-md-5">
                        <label class="form-label mb-1 d-block">Pratinjau Bagan Saat Ini:</label>
                        <div id="strukturPreviewBox" class="border rounded bg-white p-2 text-center shadow-sm d-flex align-items-center justify-content-center" style="min-height: 120px;">
                            <?php if ($strukturExists && !$strukturIsPdf): ?>
                                <a href="<?= esc($strukturUrl) ?>" target="_blank" title="Klik untuk membuka ukuran penuh">
                                    <img id="strukturImgPreview" src="<?= esc($strukturUrl) ?>" alt="Bagan Struktur Organisasi" style="max-height: 150px; max-width: 100%; object-fit: contain; border-radius: 4px;">
                                </a>
                            <?php elseif ($strukturExists && $strukturIsPdf): ?>
                                <div id="strukturPdfInfo" class="py-3">
                                    <i class="bi bi-file-earmark-pdf-fill text-danger display-5 d-block mb-1"></i>
                                    <a href="<?= esc($strukturUrl) ?>" target="_blank" class="btn btn-xs btn-outline-danger"><i class="bi bi-box-arrow-up-right me-1"></i> Buka PDF Aktif</a>
                                </div>
                                <img id="strukturImgPreview" src="" alt="" class="d-none" style="max-height: 150px; max-width: 100%; object-fit: contain; border-radius: 4px;">
                            <?php else: ?>
                                <div id="strukturEmptyInfo" class="text-muted py-3" style="font-size: 11px;">
                                    <i class="bi bi-diagram-3 fs-3 d-block mb-1 text-secondary"></i>
                                    Belum ada file diunggah (memakai bagan default).
                                </div>
                                <img id="strukturImgPreview" src="" alt="" class="d-none" style="max-height: 150px; max-width: 100%; object-fit: contain; border-radius: 4px;">
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- PENGATURAN PETA LOKASI GOOGLE MAPS (DINAMIS) -->
            <div class="p-3 mb-3 border rounded bg-light">
                <h6 class="fw-bold text-dark mb-2" style="font-size: 11.5px;"><i class="bi bi-geo-alt-fill text-danger me-1"></i> Pengaturan Peta Lokasi (Google Maps Dinamis)</h6>
                <div class="row g-2 align-items-start">
                    <div class="col-md-7">
                        <div class="mb-2">
                            <label class="form-label mb-1">URL Embed / Kode Iframe Google Maps:</label>
                            <textarea name="gmaps_embed" id="gmapsEmbedInput" class="form-control form-control-sm" rows="3" placeholder="Tempel URL https://www.google.com/maps/embed?... atau kode <iframe> penuh dari Google Maps" oninput="previewMap(this.value)"><?= esc($settings['gmaps_embed'] ?? '') ?></textarea>
                            <div id="gmapsWarning" class="text-danger mt-1 d-none" style="font-size: 10.5px;"></div>
                            <div class="text-muted mt-1" style="font-size: 10.5px; line-height: 1.4;">
                                <i class="bi bi-info-circle text-primary"></i> Cara ambil: buka Google Maps → cari lokasi → klik <strong>Bagikan</strong> → tab <strong>Sematkan peta</strong> → salin HTML (<code>&lt;iframe ...&gt;</code>) atau URL <code>src</code>-nya. Sistem otomatis mengambil URL-nya sebelum disimpan (aman dari blokir server).
                            </div>
                        </div>
                        <div class="mb-2">
                            <label class="form-label mb-1">Tautan Tombol "Buka Petunjuk Arah di Google Maps":</label>
                            <input type="text" name="gmaps_link" class="form-control form-control-sm" value="<?= esc($settings['gmaps_link'] ?? 'https://maps.google.com/?q=Pengadilan+Agama+Polewali') ?>" placeholder="https://maps.app.goo.gl/... atau https://maps.google.com/?q=...">
                        </div>
                        <div class="row g-2">
                            <div class="col-6">
                                <label class="form-label mb-1">Koordinat Latitude (Peta Beranda):</label>
                                <input type="text" name="map_lat" class="form-control form-control-sm" value="<?= esc($settings['map_lat'] ?? '-3.4321') ?>" placeholder="-3.4321">
                            </div>
                            <div class="col-6">
                                <label class="form-label mb-1">Koordinat Longitude (Peta Beranda):</label>
                                <input type="text" name="map_lng" class="form-control form-control-sm" value="<?= esc($settings['map_lng'] ?? '119.3456') ?>" placeholder="119.3456">
                            </div>
                        </div>
                        <div class="text-muted mt-1" style="font-size: 10px;">
                            <i class="bi bi-pin-map text-success"></i> Alamat di atas &amp; koordinat ini otomatis memperbarui teks serta titik pin pada <strong>Beranda (Wilayah Yurisdiksi)</strong>, halaman <strong>Wilayah Yurisdiksi</strong>, <strong>Alamat &amp; Kontak</strong>, dan <strong>Footer</strong>.
                        </div>
                    </div>
                    <div class="col-md-5">
                        <label class="form-label mb-1 d-block">Pratinjau Peta:</label>
                        <div class="ratio ratio-16x9 border rounded overflow-hidden bg-white shadow-sm">
                            <iframe id="gmapsPreview" src="<?= esc($settings['gmaps_embed'] ?? '') ?>" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-2 mb-3">
                <div class="col-md-3">
                    <label class="form-label">Tautan SIPP PA Polewali:</label>
                    <input type="text" name="link_sipp" class="form-control" value="<?= esc($settings['link_sipp'] ?? '') ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Tautan e-Court MA RI:</label>
                    <input type="text" name="link_ecourt" class="form-control" value="<?= esc($settings['link_ecourt'] ?? '') ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Tautan Direktori Putusan MA:</label>
                    <input type="text" name="link_putusan" class="form-control" value="<?= esc($settings['link_putusan'] ?? '') ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Tautan Survei Badilag:</label>
                    <input type="text" name="link_survei" class="form-control" value="<?= esc($settings['link_survei'] ?? 'https://survei.badilag.net/') ?>" placeholder="https://survei.badilag.net/">
                </div>
            </div>

            <div class="text-end">
                <button type="submit" class="btn btn-success fw-bold px-4"><i class="bi bi-save me-1"></i> Simpan Pengaturan & Logo</button>
            </div>
        </form>
    </div>
</div>

<script>
function previewLogo(event) {
    const file = event.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const preview = document.getElementById('logoPreview');
            if (preview) {
                preview.src = e.target.result;
            }
        };
        reader.readAsDataURL(file);
    }
}

function previewKetuaFoto(event) {
    const file = event.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const preview = document.getElementById('ketuaFotoPreview');
            if (preview) {
                preview.src = e.target.result;
            }
        };
        reader.readAsDataURL(file);
    }
}

function previewStruktur(event) {
    const file = event.target.files[0];
    const img = document.getElementById('strukturImgPreview');
    const emptyInfo = document.getElementById('strukturEmptyInfo');
    const pdfInfo = document.getElementById('strukturPdfInfo');
    const box = document.getElementById('strukturPreviewBox');
    if (!file || !box) return;

    if (file.type === 'application/pdf') {
        if (img) img.classList.add('d-none');
        if (emptyInfo) emptyInfo.classList.add('d-none');
        if (pdfInfo) pdfInfo.classList.add('d-none');
        let temp = document.getElementById('strukturTempPdf');
        if (!temp) {
            temp = document.createElement('div');
            temp.id = 'strukturTempPdf';
            temp.className = 'py-3 small text-dark';
            box.appendChild(temp);
        }
        temp.innerHTML = '<i class="bi bi-file-earmark-pdf-fill text-danger display-5 d-block mb-1"></i>' +
                         '<span class="fw-semibold"></span>';
        temp.querySelector('span').textContent = file.name;
        return;
    }

    const tempPdf = document.getElementById('strukturTempPdf');
    if (tempPdf) tempPdf.remove();
    if (emptyInfo) emptyInfo.classList.add('d-none');
    if (pdfInfo) pdfInfo.classList.add('d-none');

    if (img) {
        const reader = new FileReader();
        reader.onload = function(e) {
            img.src = e.target.result;
            img.classList.remove('d-none');
        };
        reader.readAsDataURL(file);
    }
}

function extractMapUrl(value) {
    let url = (value || '').trim();
    const match = url.match(/<iframe[^>]+src=["']([^"']+)["']/i);
    if (match && match[1]) {
        const textarea = document.createElement('textarea');
        textarea.innerHTML = match[1];
        url = textarea.value.trim();
    }
    return url;
}

function previewMap(value) {
    const preview = document.getElementById('gmapsPreview');
    const warning = document.getElementById('gmapsWarning');
    const input = document.getElementById('gmapsEmbedInput');
    if (!preview) return;

    const url = extractMapUrl(value);
    if (input && /<iframe/i.test(value) && /^https?:\/\//i.test(url)) {
        input.value = url;
    }

    if (warning) {
        if (url !== '' && !/^https?:\/\//i.test(url)) {
            warning.textContent = 'URL tidak valid. Harus diawali https://www.google.com/maps/embed?... atau kode <iframe> dari Google Maps.';
            warning.classList.remove('d-none');
        } else if (url !== '' && !/\/maps\/embed|output=embed/i.test(url)) {
            warning.textContent = 'Perhatian: tautan ini bukan URL Embed Google Maps. Gunakan menu Bagikan → Sematkan peta agar tampil di kotak peta.';
            warning.classList.remove('d-none');
        } else {
            warning.classList.add('d-none');
        }
    }

    if (url === '' || /^https?:\/\//i.test(url)) {
        preview.src = url;
    }
}

function cleanMapBeforeSubmit() {
    const input = document.getElementById('gmapsEmbedInput');
    if (input) {
        const url = extractMapUrl(input.value);
        if (url === '' || /^https?:\/\//i.test(url)) {
            input.value = url;
        }
    }
    return true;
}
</script>

<?= $this->endSection() ?>
