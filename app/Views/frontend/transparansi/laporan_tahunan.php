<?= $this->extend('layouts/frontend') ?>

<?= $this->section('content') ?>
<div class="py-4 bg-light border-bottom">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1 small">
                <li class="breadcrumb-item"><a href="<?= base_url('/') ?>" class="text-success text-decoration-none">Beranda</a></li>
                <li class="breadcrumb-item">Transparansi</li>
                <li class="breadcrumb-item active" aria-current="page">Laporan Tahunan</li>
            </ol>
        </nav>
        <h2 class="fw-bold text-success font-serif mb-0">Laporan Pelaksanaan Kegiatan (Laporan Tahunan)</h2>
    </div>
</div>

<div class="container py-5">
    <?php
    $resolveDocUrl = static function (string $raw): string {
        $raw = trim($raw);
        if ($raw === '') return '';
        if (preg_match('/^https?:\/\//i', $raw)) return $raw;
        if (is_file(FCPATH . $raw)) return base_url($raw);
        if (is_file(FCPATH . 'uploads/dokumen/' . $raw)) return base_url('uploads/dokumen/' . $raw);
        return '';
    };
    ?>
    <div class="card border-0 shadow-sm p-4 mb-4" style="border-radius: 12px;">
        <h5 class="fw-bold text-success mb-3"><i class="bi bi-book-fill text-warning me-2"></i> Laporan Tahunan Pelaksanaan Kegiatan 5 Tahun Terakhir</h5>
        <p class="small text-muted">Sesuai Kriteria 1.2 SK Dirjen Badilag, memuat buku pertanggungjawaban kinerja penanganan perkara dan pengelolaan anggaran.</p>

        <div class="row g-4">
            <?php foreach ($laptah as $d): ?>
                <?php $docUrl = $resolveDocUrl((string) ($d['file_url'] ?? '')); ?>
                <div class="col-md-6">
                    <div class="p-3 bg-light rounded border h-100 d-flex justify-content-between align-items-center gap-2">
                        <div>
                            <span class="badge bg-success mb-1">Tahun <?= esc($d['tahun']) ?></span>
                            <h6 class="fw-bold mb-1 text-dark"><?= esc($d['judul']) ?></h6>
                            <small class="text-muted"><?= esc($d['keterangan']) ?></small>
                        </div>
                        <?php if ($docUrl !== ''): ?>
                            <a href="<?= esc($docUrl) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-success flex-shrink-0">
                                <i class="bi bi-download"></i> Unduh
                            </a>
                        <?php else: ?>
                            <span class="badge bg-white text-muted border flex-shrink-0">Belum ada file</span>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
