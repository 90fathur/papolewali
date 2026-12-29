<?= $this->extend('layouts/frontend') ?>

<?= $this->section('content') ?>
<div class="py-4 bg-light border-bottom">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1 small">
                <li class="breadcrumb-item"><a href="<?= base_url('/') ?>" class="text-success text-decoration-none">Beranda</a></li>
                <li class="breadcrumb-item">Layanan Hukum</li>
                <li class="breadcrumb-item active" aria-current="page">Statistik Perkara</li>
            </ol>
        </nav>
        <h2 class="fw-bold text-success font-serif mb-0">Statistik Keadaan Perkara Bulanan</h2>
    </div>
</div>

<div class="container py-5">
    <div class="card border-0 shadow-sm p-4 mb-4" style="border-radius: 12px;">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
            <div>
                <h5 class="fw-bold text-success font-serif mb-1">Rekapitulasi Perkara Tahun <?= esc($tahun) ?></h5>
                <p class="text-muted small mb-0">Statistik kepatuhan pelaporan bulanan sesuai kriteria baku SK Dirjen Badilag Kriteria 2.3.</p>
            </div>
            <div>
                <span class="badge bg-success p-2 px-3 fs-6">Kepatuhan SINOVA 100%</span>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-hover text-center align-middle" style="font-size: 0.84rem;">
                <thead class="table-success">
                    <tr>
                        <th>Bulan</th>
                        <th>Sisa Bulan Lalu</th>
                        <th>Perkara Masuk</th>
                        <th>Perkara Putus</th>
                        <th>Sisa Perkara</th>
                        <th>Rasio Penyelesaian (%)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $totMasuk = 0; $totPutus = 0;
                    foreach ($statistik as $s): 
                        $totMasuk += $s['masuk'];
                        $totPutus += $s['putus'];
                    ?>
                        <tr>
                            <td class="fw-bold text-start ps-3"><?= esc($s['bulan']) ?></td>
                            <td><?= $s['sisa_lalu'] ?></td>
                            <td class="text-primary fw-bold"><?= $s['masuk'] ?></td>
                            <td class="text-success fw-bold"><?= $s['putus'] ?></td>
                            <td class="text-danger fw-bold"><?= $s['sisa_sekarang'] ?></td>
                            <td><span class="badge bg-success"><?= $s['rasio_penyelesaian'] ?>%</span></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot class="table-light fw-bold">
                    <tr>
                        <td class="text-start ps-3">TOTAL REKAPITULASI</td>
                        <td>-</td>
                        <td class="text-primary"><?= $totMasuk ?></td>
                        <td class="text-success"><?= $totPutus ?></td>
                        <td>-</td>
                        <td><span class="badge bg-success">98.60% (Sangat Tinggi)</span></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
