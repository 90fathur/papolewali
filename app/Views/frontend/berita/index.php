<?= $this->extend('layouts/frontend') ?>

<?= $this->section('content') ?>
<div class="py-4 bg-light border-bottom">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1 small">
                <li class="breadcrumb-item"><a href="<?= base_url('/') ?>" class="text-success text-decoration-none">Beranda</a></li>
                <li class="breadcrumb-item">Berita & Publikasi</li>
                <li class="breadcrumb-item active" aria-current="page">Kabar Pengadilan</li>
            </ol>
        </nav>
        <h2 class="fw-bold text-success font-serif mb-0">Kabar Berita & Publikasi Peradilan</h2>
    </div>
</div>

<div class="container py-5">
    <!-- Filter Kategori Dinamis -->
    <div class="d-flex flex-wrap gap-2 mb-4">
        <a href="<?= base_url('berita') ?>" class="btn btn-sm <?= empty($selectedKategori) ? 'btn-success fw-bold' : 'btn-outline-secondary' ?>">
            <i class="bi bi-grid-fill me-1"></i> Semua Kategori
        </a>
        <?php if (!empty($kategoriList)): ?>
            <?php foreach ($kategoriList as $k): ?>
                <a href="<?= base_url('berita?kategori=' . urlencode($k['nama_kategori'])) ?>" class="btn btn-sm <?= $selectedKategori === $k['nama_kategori'] ? 'btn-success fw-bold' : 'btn-outline-secondary' ?>">
                    <?= esc($k['nama_kategori']) ?>
                </a>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <div class="row g-4">
        <?php if (!empty($posts)): ?>
            <?php foreach ($posts as $b): ?>
                <div class="col-lg-4 col-md-6">
                    <div class="card h-100 border-0 shadow-sm overflow-hidden" style="border-radius: 12px;">
                        <div style="height: 180px; background: #e2e8f0; display: flex; align-items: center; justify-content: center; position: relative;">
                            <i class="bi bi-newspaper fs-1 text-secondary opacity-50"></i>
                            <span class="position-absolute top-0 start-0 m-2 badge bg-success text-white">
                                <?= esc($b['category']) ?>
                            </span>
                        </div>
                        <div class="card-body p-3 d-flex flex-column">
                            <small class="text-muted mb-2" style="font-size: 0.75rem;">
                                <i class="bi bi-clock me-1"></i> <?= date('d M Y', strtotime($b['published_at'])) ?> &bull; <i class="bi bi-eye ms-1"></i> <?= $b['views'] ?> Dilihat
                            </small>
                            <h6 class="fw-bold mb-2 text-dark" style="font-size: 0.95rem; line-height: 1.4;">
                                <a href="<?= base_url('berita/' . $b['slug']) ?>" class="text-dark text-decoration-none">
                                    <?= esc($b['title']) ?>
                                </a>
                            </h6>
                            <p class="text-muted small mb-3 flex-grow-1" style="font-size: 0.8rem;">
                                <?= character_limiter(strip_tags($b['content']), 110) ?>
                            </p>
                            <a href="<?= base_url('berita/' . $b['slug']) ?>" class="text-success fw-semibold small text-decoration-none">
                                Baca Selengkapnya &raquo;
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12 text-center py-5">
                <i class="bi bi-newspaper display-3 text-secondary opacity-50 d-block mb-3"></i>
                <h5 class="fw-bold text-dark">Belum Ada Artikel pada Kategori Ini</h5>
                <p class="text-muted small">Silakan pilih kategori lainnya atau kembali ke halaman utama.</p>
                <a href="<?= base_url('berita') ?>" class="btn btn-outline-success btn-sm">Lihat Semua Berita</a>
            </div>
        <?php endif; ?>
    </div>

    <!-- Pagination -->
    <div class="mt-5 d-flex justify-content-center">
        <?= $pager->links() ?>
    </div>
</div>
<?= $this->endSection() ?>
