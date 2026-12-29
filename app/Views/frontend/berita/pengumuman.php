<?= $this->extend('layouts/frontend') ?>

<?= $this->section('content') ?>
<div class="py-4 bg-light border-bottom">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1 small">
                <li class="breadcrumb-item"><a href="<?= base_url('/') ?>" class="text-success text-decoration-none">Beranda</a></li>
                <li class="breadcrumb-item">Berita & Publikasi</li>
                <li class="breadcrumb-item active" aria-current="page">Pengumuman</li>
            </ol>
        </nav>
        <h2 class="fw-bold text-success font-serif mb-0">Pengumuman Resmi Pengadilan Agama Polewali</h2>
    </div>
</div>

<div class="container py-5">
    <div class="row g-4">
        <?php foreach ($pengumuman as $p): ?>
            <div class="col-md-6">
                <div class="card border-0 shadow-sm p-4 h-100" style="border-radius: 12px;">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="badge bg-warning text-dark"><i class="bi bi-broadcast me-1"></i> Pengumuman</span>
                        <small class="text-muted"><?= date('d M Y', strtotime($p['published_at'])) ?></small>
                    </div>
                    <h5 class="fw-bold mb-2">
                        <a href="<?= base_url('berita/' . $p['slug']) ?>" class="text-dark text-decoration-none hover-primary">
                            <?= esc($p['title']) ?>
                        </a>
                    </h5>
                    <p class="small text-muted flex-grow-1">
                        <?= character_limiter(strip_tags($p['content']), 140) ?>
                    </p>
                    <a href="<?= base_url('berita/' . $p['slug']) ?>" class="small text-success fw-bold text-decoration-none">
                        Lihat Pengumuman Lengkap &raquo;
                    </a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<?= $this->endSection() ?>
