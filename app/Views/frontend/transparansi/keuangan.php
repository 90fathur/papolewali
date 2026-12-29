<?= $this->extend('layouts/frontend') ?>

<?= $this->section('content') ?>
<div class="py-4 bg-light border-bottom">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1 small">
                <li class="breadcrumb-item"><a href="<?= base_url('/') ?>" class="text-success text-decoration-none">Beranda</a></li>
                <li class="breadcrumb-item">Transparansi</li>
                <li class="breadcrumb-item active" aria-current="page">Laporan Keuangan</li>
            </ol>
        </nav>
        <h2 class="fw-bold text-success font-serif mb-0">Transparansi Keuangan (DIPA, LRA, CALK)</h2>
    </div>
</div>

<div class="container py-5">
    <div class="row g-4">
        <!-- DIPA -->
        <div class="col-lg-12">
            <div class="card border-0 shadow-sm p-4 mb-4" style="border-radius: 12px;">
                <h5 class="fw-bold text-success mb-3"><i class="bi bi-wallet2 text-warning me-2"></i> Daftar Isian Pelaksanaan Anggaran (DIPA 01 & DIPA 04)</h5>
                <div class="table-responsive">
                    <table class="table table-hover align-middle small">
                        <thead class="table-success">
                            <tr><th>Nama DIPA</th><th>Tahun Anggaran</th><th>Keterangan</th><th>Dokumen</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($dipa as $d): ?>
                                <tr>
                                    <td class="fw-bold text-dark"><?= esc($d['judul']) ?></td>
                                    <td><span class="badge bg-secondary"><?= esc($d['tahun']) ?></span></td>
                                    <td class="text-muted"><?= esc($d['keterangan']) ?></td>
                                    <td><a href="#" class="btn btn-sm btn-outline-success" onclick="alert('Mengunduh <?= esc($d['judul']) ?>'); return false;"><i class="bi bi-download me-1"></i> Unduh</a></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- LRA & CALK -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm p-4 h-100" style="border-radius: 12px;">
                <h5 class="fw-bold text-primary mb-3"><i class="bi bi-pie-chart-fill text-primary me-2"></i> Laporan Realisasi Anggaran (LRA)</h5>
                <ul class="list-group list-group-flush small">
                    <?php foreach ($lra as $d): ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <div>
                                <h6 class="fw-bold mb-0 text-dark"><?= esc($d['judul']) ?></h6>
                                <small class="text-muted">Tahun: <?= esc($d['tahun']) ?></small>
                            </div>
                            <a href="#" class="btn btn-sm btn-outline-primary" onclick="alert('Mengunduh LRA'); return false;"><i class="bi bi-download"></i></a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card border-0 shadow-sm p-4 h-100" style="border-radius: 12px;">
                <h5 class="fw-bold text-warning-emphasis mb-3"><i class="bi bi-journal-check text-warning me-2"></i> Catatan Atas Laporan Keuangan (CALK)</h5>
                <ul class="list-group list-group-flush small">
                    <?php foreach ($calk as $d): ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <div>
                                <h6 class="fw-bold mb-0 text-dark"><?= esc($d['judul']) ?></h6>
                                <small class="text-muted">Tahun: <?= esc($d['tahun']) ?></small>
                            </div>
                            <a href="#" class="btn btn-sm btn-outline-warning" onclick="alert('Mengunduh CALK'); return false;"><i class="bi bi-download"></i></a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
