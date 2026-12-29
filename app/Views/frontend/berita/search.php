<?= $this->extend('layouts/frontend') ?>

<?= $this->section('content') ?>
<div class="py-4 bg-light border-bottom">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1 small">
                <li class="breadcrumb-item"><a href="<?= base_url('/') ?>" class="text-success text-decoration-none">Beranda</a></li>
                <li class="breadcrumb-item active" aria-current="page">Pencarian</li>
            </ol>
        </nav>
        <h2 class="fw-bold text-success font-serif mb-0">Hasil Pencarian: "<?= esc($query) ?>"</h2>
    </div>
</div>

<div class="container py-5">
    <!-- Poin Kriteria SK Dirjen Badilag: Kolom pencarian internal berfungsi baik dan hierarkis -->
    <div class="card border-0 shadow-sm p-4 mb-4" style="border-radius: 12px;">
        <form action="<?= base_url('search') ?>" method="get" class="d-flex gap-2">
            <input type="text" name="q" class="form-control" value="<?= esc($query) ?>" placeholder="Ketik kata kunci pencarian...">
            <button type="submit" class="btn btn-success fw-bold px-4"><i class="bi bi-search"></i> Cari</button>
        </form>
    </div>

    <?php if (!empty($results)): ?>
        <p class="text-muted small mb-3">Ditemukan <strong><?= count($results) ?></strong> hasil yang relevan:</p>
        <div class="list-group shadow-sm">
            <?php foreach ($results as $r): ?>
                <a href="<?= base_url('berita/' . $r['slug']) ?>" class="list-group-item list-group-item-action p-4 border-bottom">
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <span class="badge bg-success"><?= esc($r['category']) ?></span>
                        <small class="text-muted"><?= date('d M Y', strtotime($r['published_at'])) ?></small>
                    </div>
                    <h5 class="fw-bold text-dark mb-2"><?= esc($r['title']) ?></h5>
                    <p class="small text-muted mb-0"><?= character_limiter(strip_tags($r['content']), 180) ?></p>
                </a>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="text-center py-5 bg-white rounded shadow-sm">
            <i class="bi bi-search display-3 text-secondary opacity-50 d-block mb-3"></i>
            <h5 class="fw-bold text-dark mb-1">Tidak Ada Hasil Ditemukan</h5>
            <p class="text-muted small">Coba masukkan kata kunci yang berbeda, seperti <em>SIPP</em>, <em>sidang</em>, <em>akta cerai</em>, atau <em>posbakum</em>.</p>
        </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
