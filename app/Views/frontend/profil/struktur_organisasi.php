<?= $this->extend('layouts/frontend') ?>

<?= $this->section('content') ?>
<div class="py-4 bg-light border-bottom">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1 small">
                <li class="breadcrumb-item"><a href="<?= base_url('/') ?>" class="text-success text-decoration-none">Beranda</a></li>
                <li class="breadcrumb-item">Profil Pengadilan</li>
                <li class="breadcrumb-item active" aria-current="page">Struktur Organisasi</li>
            </ol>
        </nav>
        <h2 class="fw-bold text-success font-serif mb-0">Struktur Organisasi Pengadilan Agama Polewali</h2>
    </div>
</div>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-11">
            <div class="card border-0 shadow-sm p-4 mb-4" style="border-radius: 12px;">
                <h5 class="fw-bold text-success text-center mb-4"><i class="bi bi-diagram-3-fill text-warning me-2"></i> Bagan Hierarki Pejabat Struktural Sesuai SK Dirjen Badilag</h5>

                <?php
                    $strukturPath = (string) ($settings['struktur_organisasi_file'] ?? '');
                    $strukturExists = $strukturPath !== '' && is_file(FCPATH . $strukturPath);
                    $strukturExt = $strukturExists ? strtolower(pathinfo($strukturPath, PATHINFO_EXTENSION)) : '';
                    $strukturIsPdf = $strukturExt === 'pdf';
                    $strukturUrl = $strukturExists ? base_url($strukturPath) : '';
                    $strukturKet = trim((string) ($settings['struktur_organisasi_keterangan'] ?? ''));
                ?>

                <?php if ($strukturExists && !$strukturIsPdf): ?>
                    <div class="text-center">
                        <div class="border rounded-3 bg-light p-2 p-md-3 shadow-sm d-inline-block w-100">
                            <img src="<?= esc($strukturUrl) ?>"
                                 alt="Struktur Organisasi Pengadilan Agama Polewali"
                                 title="Klik untuk memperbesar bagan"
                                 role="button"
                                 data-bs-toggle="modal"
                                 data-bs-target="#modalZoomStruktur"
                                 class="img-fluid rounded"
                                 style="max-height: 750px; object-fit: contain; cursor: zoom-in;">
                        </div>
                        <?php if ($strukturKet !== ''): ?>
                            <p class="small text-muted mt-3 mb-2"><i class="bi bi-info-circle text-success me-1"></i> <?= esc($strukturKet) ?></p>
                        <?php endif; ?>
                        <div class="mt-3 d-flex flex-wrap justify-content-center gap-2">
                            <button type="button" class="btn btn-outline-success btn-sm" data-bs-toggle="modal" data-bs-target="#modalZoomStruktur">
                                <i class="bi bi-zoom-in me-1"></i> Perbesar Bagan
                            </button>
                            <a href="<?= esc($strukturUrl) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-outline-secondary btn-sm">
                                <i class="bi bi-box-arrow-up-right me-1"></i> Buka Ukuran Penuh
                            </a>
                            <a href="<?= esc($strukturUrl) ?>" download class="btn btn-success btn-sm">
                                <i class="bi bi-download me-1"></i> Unduh Bagan
                            </a>
                        </div>
                    </div>

                    <!-- Modal Zoom Bagan Struktur Organisasi -->
                    <div class="modal fade" id="modalZoomStruktur" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered modal-xl">
                            <div class="modal-content text-white position-relative p-3" style="background: rgba(15, 23, 42, 0.95); border: 1px solid rgba(255, 255, 255, 0.12); border-radius: 14px;">
                                <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3" data-bs-dismiss="modal" aria-label="Tutup" style="z-index: 2;"></button>
                                <div class="text-center pt-2">
                                    <img src="<?= esc($strukturUrl) ?>" alt="Struktur Organisasi Pengadilan Agama Polewali" class="img-fluid rounded shadow" style="max-height: 82vh; object-fit: contain;">
                                    <?php if ($strukturKet !== ''): ?>
                                        <p class="small text-light opacity-75 mt-2 mb-0"><?= esc($strukturKet) ?></p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php elseif ($strukturExists && $strukturIsPdf): ?>
                    <div class="text-center">
                        <div class="border rounded-3 overflow-hidden shadow-sm mb-3">
                            <iframe src="<?= esc($strukturUrl) ?>" style="width: 100%; height: 680px; border: 0;" title="PDF Struktur Organisasi"></iframe>
                        </div>
                        <?php if ($strukturKet !== ''): ?>
                            <p class="small text-muted mb-2"><i class="bi bi-info-circle text-success me-1"></i> <?= esc($strukturKet) ?></p>
                        <?php endif; ?>
                        <div class="d-flex flex-wrap justify-content-center gap-2">
                            <a href="<?= esc($strukturUrl) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-outline-danger btn-sm">
                                <i class="bi bi-file-earmark-pdf me-1"></i> Buka PDF di Tab Baru
                            </a>
                            <a href="<?= esc($strukturUrl) ?>" download class="btn btn-success btn-sm">
                                <i class="bi bi-download me-1"></i> Unduh PDF
                            </a>
                        </div>
                    </div>
                <?php else: ?>
                    <!-- Diagram Hierarki Visual Default -->
                    <div class="text-center mb-5">
                        <!-- KETUA -->
                        <div class="d-inline-block p-3 bg-success text-white rounded-3 shadow-sm border border-warning" style="min-width: 280px;">
                            <span class="badge bg-warning text-dark mb-1">KETUA PENGADILAN</span>
                            <h6 class="fw-bold mb-0 text-white"><?= esc($settings['ketua_nama'] ?? 'Akbar Ali, S.H.I.') ?></h6>
                            <small class="text-light opacity-75">NIP. <?= esc($settings['ketua_nip'] ?? '198107222007041001') ?></small>
                        </div>

                        <div style="width: 2px; height: 30px; background: #056e4f; margin: 0 auto;"></div>

                        <!-- WAKIL KETUA -->
                        <div class="d-inline-block p-3 bg-light text-dark rounded-3 shadow-sm border border-success" style="min-width: 280px;">
                            <span class="badge bg-success mb-1">WAKIL KETUA</span>
                            <h6 class="fw-bold mb-0 text-success">H. Ahmad Syarif, S.H.I.</h6>
                            <small class="text-muted">NIP. 198305142009121003</small>
                        </div>

                        <div style="width: 2px; height: 30px; background: #056e4f; margin: 0 auto;"></div>

                        <!-- HAKIM & DUA PILAR (PANITERA & SEKRETARIS) -->
                        <div class="row justify-content-center g-3 mt-1">
                            <!-- Hakim -->
                            <div class="col-md-4">
                                <div class="p-3 bg-white rounded-3 shadow-sm border text-center h-100">
                                    <span class="badge bg-secondary mb-2">HAKIM TINGKAT PERTAMA</span>
                                    <ul class="list-unstyled small mb-0 text-start ps-3">
                                        <li class="mb-1">&bull; Dra. Hj. Maryam, M.H.</li>
                                        <li class="mb-1">&bull; Muh. Ridwan, S.H.I., M.H.</li>
                                    </ul>
                                </div>
                            </div>

                            <!-- Panitera (Kepaniteraan) -->
                            <div class="col-md-4">
                                <div class="p-3 bg-light rounded-3 shadow-sm border border-primary text-center h-100">
                                    <span class="badge bg-primary mb-2">PANITERA (KEPANITERAAN)</span>
                                    <h6 class="fw-bold mb-1 text-primary">H. Baharuddin, S.H.</h6>
                                    <hr class="my-2">
                                    <div class="small text-start ps-2">
                                        <p class="mb-1"><strong>Panmud Permohonan:</strong> Dra. Hj. Nurjannah</p>
                                        <p class="mb-1"><strong>Panmud Gugatan:</strong> M. Rusli, S.Ag.</p>
                                        <p class="mb-0"><strong>Panmud Hukum:</strong> Sudirman, S.H.I.</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Sekretaris (Kesekretariatan) -->
                            <div class="col-md-4">
                                <div class="p-3 bg-light rounded-3 shadow-sm border border-warning text-center h-100">
                                    <span class="badge bg-warning text-dark mb-2">SEKRETARIS (KESEKRETARIATAN)</span>
                                    <h6 class="fw-bold mb-1 text-dark">Samsul, S.Ag., M.H.</h6>
                                    <hr class="my-2">
                                    <div class="small text-start ps-2">
                                        <p class="mb-1"><strong>Kasubbag Perencanaan, TI, & Pelaporan:</strong> M. Iqbal, S.Kom.</p>
                                        <p class="mb-1"><strong>Kasubbag Umum & Keuangan:</strong> Hasnawati, S.E.</p>
                                        <p class="mb-0"><strong>Kasubbag Kepegawaian & ORTALA:</strong> Nurjanna, S.H.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
