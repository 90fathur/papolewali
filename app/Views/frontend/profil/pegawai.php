<?= $this->extend('layouts/frontend') ?>

<?= $this->section('content') ?>
<div class="py-4 bg-light border-bottom">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1 small">
                <li class="breadcrumb-item"><a href="<?= base_url('/') ?>" class="text-success text-decoration-none">Beranda</a></li>
                <li class="breadcrumb-item">Profil Pengadilan</li>
                <li class="breadcrumb-item active" aria-current="page">Profil Pimpinan & Aparatur</li>
            </ol>
        </nav>
        <h2 class="fw-bold text-success font-serif mb-0">Profil Aparatur & Pimpinan Pengadilan</h2>
    </div>
</div>

<div class="container py-5">
    <!-- Pimpinan -->
    <div class="mb-5">
        <h4 class="section-title text-success font-serif">Pimpinan Pengadilan</h4>
        <div class="row g-4">
            <?php foreach ($pimpinan as $p): ?>
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm p-4 h-100" style="border-radius: 12px;">
                        <div class="d-flex align-items-center gap-3">
                            <?php if (!empty($p['foto']) && file_exists(FCPATH . 'uploads/pegawai/' . $p['foto'])): ?>
                                <img src="<?= base_url('uploads/pegawai/' . esc($p['foto'])) ?>" alt="<?= esc($p['nama']) ?>" class="rounded-circle shadow-sm flex-shrink-0" style="width: 75px; height: 75px; object-fit: cover; object-position: top center; border: 3px solid #ff9900;">
                            <?php else: ?>
                                <div class="rounded-circle bg-success text-white p-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 70px; height: 70px; font-size: 30px;">
                                    <i class="bi bi-person-fill"></i>
                                </div>
                            <?php endif; ?>
                            <div>
                                <span class="badge bg-warning text-dark mb-1"><?= esc($p['jabatan']) ?></span>
                                <h5 class="fw-bold mb-0 text-success"><?= esc($p['nama']) ?></h5>
                                <small class="text-muted d-block">NIP: <?= esc($p['nip']) ?></small>
                                <small class="text-muted d-block">Pangkat/Gol: <?= esc($p['pangkat_gol']) ?></small>
                            </div>
                        </div>
                        <hr class="my-3">
                        <div class="small">
                            <p class="mb-1"><strong>Pendidikan:</strong> <?= esc($p['pendidikan_terakhir']) ?></p>
                            <p class="mb-0 text-muted"><strong>Riwayat:</strong> <?= esc($p['riwayat_jabatan']) ?></p>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Hakim -->
    <div class="mb-5">
        <h4 class="section-title text-success font-serif">Majelis Hakim</h4>
        <div class="row g-4">
            <?php foreach ($hakim as $p): ?>
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm p-4 h-100" style="border-radius: 12px;">
                        <div class="d-flex align-items-center gap-3">
                            <div class="rounded-circle bg-primary text-white p-3 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px; font-size: 24px;">
                                <i class="bi bi-person-badge"></i>
                            </div>
                            <div>
                                <span class="badge bg-primary mb-1"><?= esc($p['jabatan']) ?></span>
                                <h6 class="fw-bold mb-0 text-dark"><?= esc($p['nama']) ?></h6>
                                <small class="text-muted d-block">NIP: <?= esc($p['nip']) ?></small>
                                <small class="text-muted d-block">Pangkat/Gol: <?= esc($p['pangkat_gol']) ?></small>
                            </div>
                        </div>
                        <hr class="my-3">
                        <div class="small">
                            <p class="mb-1"><strong>Pendidikan:</strong> <?= esc($p['pendidikan_terakhir']) ?></p>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Kepaniteraan & Kesekretariatan -->
    <div class="row g-4">
        <div class="col-lg-6">
            <h4 class="section-title text-success font-serif">Jajaran Kepaniteraan</h4>
            <div class="list-group shadow-sm">
                <?php foreach ($kepaniteraan as $p): ?>
                    <div class="list-group-item p-3">
                        <h6 class="fw-bold mb-1 text-success"><?= esc($p['nama']) ?></h6>
                        <small class="badge bg-secondary mb-1"><?= esc($p['jabatan']) ?></small>
                        <div class="small text-muted">NIP: <?= esc($p['nip']) ?> &bull; Gol: <?= esc($p['pangkat_gol']) ?></div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="col-lg-6">
            <h4 class="section-title text-success font-serif">Jajaran Kesekretariatan</h4>
            <div class="list-group shadow-sm">
                <?php foreach ($kesekretariatan as $p): ?>
                    <div class="list-group-item p-3">
                        <h6 class="fw-bold mb-1 text-success"><?= esc($p['nama']) ?></h6>
                        <small class="badge bg-warning text-dark mb-1"><?= esc($p['jabatan']) ?></small>
                        <div class="small text-muted">NIP: <?= esc($p['nip']) ?> &bull; Gol: <?= esc($p['pangkat_gol']) ?></div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
