<?= $this->extend('layouts/frontend') ?>

<?= $this->section('content') ?>
<div class="py-4 bg-light border-bottom">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1 small">
                <li class="breadcrumb-item"><a href="<?= base_url('/') ?>" class="text-success text-decoration-none">Beranda</a></li>
                <li class="breadcrumb-item">Berita & Publikasi</li>
                <li class="breadcrumb-item active" aria-current="page">Ruang Inovasi</li>
            </ol>
        </nav>
        <h2 class="fw-bold text-success font-serif mb-0">Ruang Inovasi Pelayanan Satker & Opini Aparatur</h2>
    </div>
</div>

<div class="container py-5">
    <!-- Poin SK Dirjen Badilag Bab III Poin D.5: Ruang Publikasi Inovasi Satker & Opini/Gagasan Reformasi Birokrasi -->
    <div class="mb-5">
        <h4 class="section-title text-success font-serif">Inovasi Aplikasi Pengadilan Agama Polewali</h4>
        <div class="row g-4">
            <?php foreach ($inovasiList as $ino): ?>
                <div class="col-lg-4 col-md-6">
                    <div class="card border-0 shadow-sm p-4 h-100" style="border-radius: 12px;">
                        <div class="rounded-circle p-3 bg-success bg-opacity-10 text-success d-inline-block mb-3 fs-3 text-center" style="width: 60px; height: 60px;">
                            <i class="bi <?= esc($ino['icon']) ?>"></i>
                        </div>
                        <?php
                            $inoUrl = trim((string) ($ino['url_aplikasi'] ?? ''));
                            $inoIsExt = (bool) preg_match('/^https?:\/\//i', $inoUrl);
                            $inoHref = $inoIsExt ? $inoUrl : base_url($inoUrl);
                            $inoDesc = preg_replace(
                                '/(https?:\/\/[^\s<]+)/i',
                                '<a href="$1" target="_blank" rel="noopener noreferrer" class="text-success text-break">$1</a>',
                                esc($ino['deskripsi'])
                            );
                        ?>
                        <h5 class="fw-bold text-success mb-1"><?= esc($ino['singkatan']) ?></h5>
                        <p class="small text-muted fw-semibold mb-2"><?= esc($ino['nama_aplikasi']) ?></p>
                        <p class="small text-muted mb-3 flex-grow-1"><?= nl2br($inoDesc) ?></p>
                        <a href="<?= esc($inoHref) ?>" <?= $inoIsExt ? 'target="_blank" rel="noopener noreferrer"' : '' ?> class="btn btn-outline-success btn-sm w-100 fw-bold">
                            Buka Layanan <?= $inoIsExt ? '<i class="bi bi-box-arrow-up-right ms-1"></i>' : '' ?>
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <div>
        <h4 class="section-title text-success font-serif">Opini & Gagasan Aparatur Peradilan</h4>
        <div class="row g-4">
            <?php foreach ($artikelInovasi as $art): ?>
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm p-4 h-100" style="border-radius: 12px;">
                        <small class="text-muted d-block mb-1"><?= date('d F Y', strtotime($art['published_at'])) ?></small>
                        <h6 class="fw-bold text-dark mb-2">
                            <a href="<?= base_url('berita/' . $art['slug']) ?>" class="text-dark text-decoration-none">
                                <?= esc($art['title']) ?>
                            </a>
                        </h6>
                        <p class="small text-muted flex-grow-1"><?= character_limiter(strip_tags($art['content']), 120) ?></p>
                        <a href="<?= base_url('berita/' . $art['slug']) ?>" class="small text-success fw-bold text-decoration-none">Baca Artikel &raquo;</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
