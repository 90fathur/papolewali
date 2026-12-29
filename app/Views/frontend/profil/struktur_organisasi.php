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

                <!-- Diagram Hierarki Visual -->
                <div class="text-center mb-5">
                    <!-- KETUA -->
                    <div class="d-inline-block p-3 bg-success text-white rounded-3 shadow-sm border border-warning" style="min-width: 280px;">
                        <span class="badge bg-warning text-dark mb-1">KETUA PENGADILAN</span>
                        <h6 class="fw-bold mb-0 text-white"><?= esc($settings['ketua_nama'] ?? 'M. Zaenal Fanani, S.H.I., M.H.') ?></h6>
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
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
