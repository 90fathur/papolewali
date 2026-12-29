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

<?php
$resolvePegawaiFoto = static function (array $p) use ($settings): string {
    $foto = (string) ($p['foto'] ?? '');
    if ($foto !== '' && is_file(FCPATH . 'uploads/pegawai/' . $foto)) {
        return base_url('uploads/pegawai/' . $foto);
    }
    $isKetua = ($p['kategori'] ?? '') === 'Pimpinan'
        && stripos((string) ($p['jabatan'] ?? ''), 'ketua') !== false
        && stripos((string) ($p['jabatan'] ?? ''), 'wakil') === false;
    if ($isKetua && !empty($settings['ketua_foto']) && is_file(FCPATH . $settings['ketua_foto'])) {
        return base_url($settings['ketua_foto']);
    }
    return '';
};
?>

<style>
    .foto-zoomable {
        cursor: zoom-in;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .foto-zoomable:hover {
        transform: scale(1.08);
        box-shadow: 0 6px 16px rgba(0, 0, 0, 0.2) !important;
    }
    .modal-zoom-foto .modal-content {
        background: rgba(15, 23, 42, 0.94);
        border: 1px solid rgba(255, 255, 255, 0.12);
        border-radius: 14px;
        backdrop-filter: blur(6px);
    }
    .modal-zoom-foto img {
        max-height: 72vh;
        width: auto;
        max-width: 100%;
        object-fit: contain;
        border-radius: 10px;
    }
</style>

<div class="container py-5">
    <!-- Pimpinan -->
    <div class="mb-5">
        <h4 class="section-title text-success font-serif">Pimpinan Pengadilan</h4>
        <div class="row g-4">
            <?php foreach ($pimpinan as $p): ?>
                <?php $fotoUrl = $resolvePegawaiFoto($p); ?>
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm p-4 h-100" style="border-radius: 12px;">
                        <div class="d-flex align-items-center gap-3">
                            <?php if ($fotoUrl !== ''): ?>
                                <img src="<?= esc($fotoUrl) ?>"
                                     alt="<?= esc($p['nama']) ?>"
                                     title="Klik untuk memperbesar foto"
                                     class="rounded-circle shadow-sm flex-shrink-0 foto-zoomable"
                                     data-foto-src="<?= esc($fotoUrl, 'attr') ?>"
                                     data-foto-nama="<?= esc($p['nama'], 'attr') ?>"
                                     data-foto-jabatan="<?= esc($p['jabatan'], 'attr') ?>"
                                     style="width: 75px; height: 75px; object-fit: cover; object-position: top center; border: 3px solid #ff9900;">
                            <?php else: ?>
                                <div class="rounded-circle bg-success text-white p-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 75px; height: 75px; font-size: 30px;">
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
                <?php $fotoUrl = $resolvePegawaiFoto($p); ?>
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm p-4 h-100" style="border-radius: 12px;">
                        <div class="d-flex align-items-center gap-3">
                            <?php if ($fotoUrl !== ''): ?>
                                <img src="<?= esc($fotoUrl) ?>"
                                     alt="<?= esc($p['nama']) ?>"
                                     title="Klik untuk memperbesar foto"
                                     class="rounded-circle shadow-sm flex-shrink-0 foto-zoomable"
                                     data-foto-src="<?= esc($fotoUrl, 'attr') ?>"
                                     data-foto-nama="<?= esc($p['nama'], 'attr') ?>"
                                     data-foto-jabatan="<?= esc($p['jabatan'], 'attr') ?>"
                                     style="width: 68px; height: 68px; object-fit: cover; object-position: top center; border: 2px solid #0d6efd;">
                            <?php else: ?>
                                <div class="rounded-circle bg-primary text-white p-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 68px; height: 68px; font-size: 24px;">
                                    <i class="bi bi-person-badge"></i>
                                </div>
                            <?php endif; ?>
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
                    <?php $fotoUrl = $resolvePegawaiFoto($p); ?>
                    <div class="list-group-item p-3 d-flex align-items-center gap-3">
                        <?php if ($fotoUrl !== ''): ?>
                            <img src="<?= esc($fotoUrl) ?>"
                                 alt="<?= esc($p['nama']) ?>"
                                 title="Klik untuk memperbesar foto"
                                 class="rounded-circle shadow-sm flex-shrink-0 foto-zoomable"
                                 data-foto-src="<?= esc($fotoUrl, 'attr') ?>"
                                 data-foto-nama="<?= esc($p['nama'], 'attr') ?>"
                                 data-foto-jabatan="<?= esc($p['jabatan'], 'attr') ?>"
                                 style="width: 52px; height: 52px; object-fit: cover; object-position: top center; border: 2px solid #6c757d;">
                        <?php else: ?>
                            <div class="rounded-circle bg-secondary text-white d-flex align-items-center justify-content-center flex-shrink-0" style="width: 52px; height: 52px; font-size: 20px;">
                                <i class="bi bi-person-fill"></i>
                            </div>
                        <?php endif; ?>
                        <div>
                            <h6 class="fw-bold mb-1 text-success"><?= esc($p['nama']) ?></h6>
                            <small class="badge bg-secondary mb-1"><?= esc($p['jabatan']) ?></small>
                            <div class="small text-muted">NIP: <?= esc($p['nip']) ?> &bull; Gol: <?= esc($p['pangkat_gol']) ?></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="col-lg-6">
            <h4 class="section-title text-success font-serif">Jajaran Kesekretariatan</h4>
            <div class="list-group shadow-sm">
                <?php foreach ($kesekretariatan as $p): ?>
                    <?php $fotoUrl = $resolvePegawaiFoto($p); ?>
                    <div class="list-group-item p-3 d-flex align-items-center gap-3">
                        <?php if ($fotoUrl !== ''): ?>
                            <img src="<?= esc($fotoUrl) ?>"
                                 alt="<?= esc($p['nama']) ?>"
                                 title="Klik untuk memperbesar foto"
                                 class="rounded-circle shadow-sm flex-shrink-0 foto-zoomable"
                                 data-foto-src="<?= esc($fotoUrl, 'attr') ?>"
                                 data-foto-nama="<?= esc($p['nama'], 'attr') ?>"
                                 data-foto-jabatan="<?= esc($p['jabatan'], 'attr') ?>"
                                 style="width: 52px; height: 52px; object-fit: cover; object-position: top center; border: 2px solid #f59e0b;">
                        <?php else: ?>
                            <div class="rounded-circle bg-warning text-dark d-flex align-items-center justify-content-center flex-shrink-0" style="width: 52px; height: 52px; font-size: 20px;">
                                <i class="bi bi-person-fill"></i>
                            </div>
                        <?php endif; ?>
                        <div>
                            <h6 class="fw-bold mb-1 text-success"><?= esc($p['nama']) ?></h6>
                            <small class="badge bg-warning text-dark mb-1"><?= esc($p['jabatan']) ?></small>
                            <div class="small text-muted">NIP: <?= esc($p['nip']) ?> &bull; Gol: <?= esc($p['pangkat_gol']) ?></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<!-- Modal Zoom Foto Aparatur -->
<div class="modal fade modal-zoom-foto" id="modalZoomFoto" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content text-white position-relative p-3">
            <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3" data-bs-dismiss="modal" aria-label="Tutup" style="z-index: 2;"></button>
            <div class="text-center pt-2">
                <img id="zoomFotoImg" src="" alt="Foto Aparatur" class="shadow">
                <div class="mt-3">
                    <h5 id="zoomFotoNama" class="fw-bold mb-1"></h5>
                    <span id="zoomFotoJabatan" class="badge bg-warning text-dark"></span>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const modalEl = document.getElementById('modalZoomFoto');
    if (!modalEl || typeof bootstrap === 'undefined') return;
    const zoomModal = new bootstrap.Modal(modalEl);
    const imgEl = document.getElementById('zoomFotoImg');
    const namaEl = document.getElementById('zoomFotoNama');
    const jabatanEl = document.getElementById('zoomFotoJabatan');

    document.querySelectorAll('.foto-zoomable').forEach(function (el) {
        el.addEventListener('click', function () {
            imgEl.src = this.dataset.fotoSrc || this.src;
            imgEl.alt = this.dataset.fotoNama || this.alt || 'Foto Aparatur';
            namaEl.textContent = this.dataset.fotoNama || this.alt || '';
            jabatanEl.textContent = this.dataset.fotoJabatan || '';
            zoomModal.show();
        });
    });
});
</script>
<?= $this->endSection() ?>
