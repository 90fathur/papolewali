<?= $this->extend('layouts/frontend') ?>

<?= $this->section('content') ?>
<div class="py-4 bg-light border-bottom">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1 small">
                <li class="breadcrumb-item"><a href="<?= base_url('/') ?>" class="text-success text-decoration-none">Beranda</a></li>
                <li class="breadcrumb-item">Profil Pengadilan</li>
                <li class="breadcrumb-item active" aria-current="page">Tugas Pokok & Fungsi</li>
            </ol>
        </nav>
        <h2 class="fw-bold text-success font-serif mb-0">Tugas Pokok dan Fungsi Pengadilan</h2>
    </div>
</div>

<div class="container py-5">
    <?php
        $_dynPageSlug = 'tugas_fungsi';
        $_dynCustomActive = (($settings["page_{$_dynPageSlug}_mode"] ?? 'default') === 'custom')
            && trim(strip_tags((string) ($settings["page_{$_dynPageSlug}_konten"] ?? ''), '<img><iframe><table>')) !== '';
        echo view('frontend/partials/dynamic_page_content', ['pageSlug' => $_dynPageSlug, 'settings' => $settings ?? []]);
    ?>
    <?php if (!$_dynCustomActive): ?>
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <!-- Dasar Hukum -->
            <div class="alert alert-success d-flex align-items-center mb-4" role="alert">
                <i class="bi bi-info-circle-fill fs-4 me-3"></i>
                <div class="small">
                    Berdasarkan <strong>Undang-Undang Nomor 7 Tahun 1989</strong> tentang Peradilan Agama sebagaimana telah diubah dengan <strong>UU Nomor 3 Tahun 2006</strong> dan perubahan kedua dengan <strong>UU Nomor 50 Tahun 2009</strong>.
                </div>
            </div>

            <!-- Tugas Pokok -->
            <div class="card border-0 shadow-sm mb-4" style="border-radius: 12px;">
                <div class="card-header bg-success text-white py-3 px-4">
                    <h5 class="fw-bold mb-0"><i class="bi bi-hammer text-warning me-2"></i> Tugas Pokok Pengadilan Agama</h5>
                </div>
                <div class="card-body p-4">
                    <p class="text-muted leading-relaxed">
                        Pengadilan Agama Polewali Kelas I B bertugas memeriksa, memutus, dan menyelesaikan perkara-perkara di tingkat pertama antara orang-orang yang beragama Islam di bidang:
                    </p>
                    <div class="row g-3">
                        <div class="col-md-4 col-6">
                            <div class="p-3 border rounded bg-light text-center h-100">
                                <i class="bi bi-heart text-danger fs-3 mb-2 d-block"></i>
                                <h6 class="fw-bold mb-1">Perkawinan</h6>
                                <small class="text-muted">Izin poligami, cerai talak, cerai gugat, itsbat nikah, dispensasi kawin, wali adhal.</small>
                            </div>
                        </div>
                        <div class="col-md-4 col-6">
                            <div class="p-3 border rounded bg-light text-center h-100">
                                <i class="bi bi-diagram-3 text-primary fs-3 mb-2 d-block"></i>
                                <h6 class="fw-bold mb-1">Waris & Wasiat</h6>
                                <small class="text-muted">Penetapan ahli waris, pembagian harta peninggalan, dan wasiat perdata Islam.</small>
                            </div>
                        </div>
                        <div class="col-md-4 col-6">
                            <div class="p-3 border rounded bg-light text-center h-100">
                                <i class="bi bi-gift text-warning fs-3 mb-2 d-block"></i>
                                <h6 class="fw-bold mb-1">Hibah & Wakaf</h6>
                                <small class="text-muted">Sengketa tanah wakaf, permohonan hibah dan peralihan hak kebendaan.</small>
                            </div>
                        </div>
                        <div class="col-md-4 col-6">
                            <div class="p-3 border rounded bg-light text-center h-100">
                                <i class="bi bi-cash-coin text-success fs-3 mb-2 d-block"></i>
                                <h6 class="fw-bold mb-1">Zakat & Shadaqah</h6>
                                <small class="text-muted">Penyelesaian sengketa pengelolaan zakat dan shadaqah sesuai syariah.</small>
                            </div>
                        </div>
                        <div class="col-md-4 col-6">
                            <div class="p-3 border rounded bg-light text-center h-100">
                                <i class="bi bi-bank text-info fs-3 mb-2 d-block"></i>
                                <h6 class="fw-bold mb-1">Ekonomi Syariah</h6>
                                <small class="text-muted">Perbankan syariah, asuransi, reasuransi, sekuritas, dan obligasi syariah.</small>
                            </div>
                        </div>
                        <div class="col-md-4 col-6">
                            <div class="p-3 border rounded bg-light text-center h-100">
                                <i class="bi bi-moon-stars text-secondary fs-3 mb-2 d-block"></i>
                                <h6 class="fw-bold mb-1">Rukyatul Hilal</h6>
                                <small class="text-muted">Penetapan hisab dan kesaksian rukyat penentuan awal bulan Hijriah.</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Fungsi Pengadilan -->
            <div class="card border-0 shadow-sm" style="border-radius: 12px;">
                <div class="card-header bg-dark text-white py-3 px-4">
                    <h5 class="fw-bold mb-0 text-warning"><i class="bi bi-gear-wide-connected me-2"></i> Fungsi-Fungsi Pengadilan Agama</h5>
                </div>
                <div class="card-body p-4">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item py-3">
                            <h6 class="fw-bold text-success mb-1">1. Fungsi Mengadili (Judicial Function)</h6>
                            <p class="text-muted small mb-0">Menerima, memeriksa, mengadili dan menyelesaikan perkara-perkara yang menjadi kewenangan Pengadilan Agama dalam tingkat pertama.</p>
                        </li>
                        <li class="list-group-item py-3">
                            <h6 class="fw-bold text-success mb-1">2. Fungsi Pembinaan dan Pengawasan</h6>
                            <p class="text-muted small mb-0">Memberikan pengarahan, bimbingan dan petunjuk kepada jajaran aparatur serta pengawasan internal terhadap penyelenggaraan peradilan.</p>
                        </li>
                        <li class="list-group-item py-3">
                            <h6 class="fw-bold text-success mb-1">3. Fungsi Administratif</h6>
                            <p class="text-muted small mb-0">Menyelenggarakan administrasi peradilan (kepaniteraan) dan administrasi umum, keuangan, kepegawaian, serta rencana program (kesekretariatan).</p>
                        </li>
                        <li class="list-group-item py-3">
                            <h6 class="fw-bold text-success mb-1">4. Fungsi Pelayanan Keterbukaan Informasi</h6>
                            <p class="text-muted small mb-0">Memberikan pelayanan informasi hukum dan bantuan hukum kepada masyarakat pencari keadilan serta Posbakum.</p>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
