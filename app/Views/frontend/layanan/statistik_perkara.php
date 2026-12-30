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
    <?php
        $statRingkas = $ringkasan ?? [
            'total_masuk' => 0, 'total_putus' => 0, 'sisa_awal' => 0,
            'sisa_akhir' => 0, 'rasio_total' => 0.0, 'rentang_bulan' => '-',
        ];
    ?>
    <div class="card border-0 shadow-sm p-4 mb-4" style="border-radius: 12px;">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <h5 class="fw-bold text-success font-serif mb-1">Rekapitulasi Perkara Tahun <?= esc($tahun) ?></h5>
                <p class="text-muted small mb-0">Statistik kepatuhan pelaporan bulanan sesuai kriteria baku SK Dirjen Badilag Kriteria 2.3.</p>
            </div>
            <div class="d-flex align-items-center gap-2">
                <?php if (!empty($tahunList)): ?>
                    <form action="<?= base_url('layanan/statistik-perkara') ?>" method="get" class="d-flex align-items-center gap-2">
                        <label class="small text-muted mb-0">Tahun:</label>
                        <select name="tahun" class="form-select form-select-sm" style="width: 95px;" onchange="this.form.submit()">
                            <?php foreach ($tahunList as $t): ?>
                                <option value="<?= (int) $t ?>" <?= (int) $t === (int) $tahun ? 'selected' : '' ?>><?= (int) $t ?></option>
                            <?php endforeach; ?>
                        </select>
                    </form>
                <?php endif; ?>
                <span class="badge bg-success p-2 px-3">Kepatuhan SINOVA 100%</span>
            </div>
        </div>

        <!-- Ringkasan Kartu -->
        <div class="row g-3 mb-4 text-center">
            <div class="col-6 col-md-3">
                <div class="p-3 rounded border bg-primary bg-opacity-10">
                    <small class="text-primary fw-bold text-uppercase d-block" style="font-size: 0.72rem;">Total Masuk</small>
                    <h3 class="fw-bold text-primary my-1"><?= number_format((int) $statRingkas['total_masuk']) ?></h3>
                    <small class="text-muted" style="font-size: 0.7rem;"><?= esc($statRingkas['rentang_bulan']) ?> <?= esc($tahun) ?></small>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="p-3 rounded border bg-success bg-opacity-10">
                    <small class="text-success fw-bold text-uppercase d-block" style="font-size: 0.72rem;">Total Putus</small>
                    <h3 class="fw-bold text-success my-1"><?= number_format((int) $statRingkas['total_putus']) ?></h3>
                    <small class="text-muted" style="font-size: 0.7rem;"><?= esc($statRingkas['rentang_bulan']) ?> <?= esc($tahun) ?></small>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="p-3 rounded border bg-danger bg-opacity-10">
                    <small class="text-danger fw-bold text-uppercase d-block" style="font-size: 0.72rem;">Sisa Akhir</small>
                    <h3 class="fw-bold text-danger my-1"><?= number_format((int) $statRingkas['sisa_akhir']) ?></h3>
                    <small class="text-muted" style="font-size: 0.7rem;">Bulan Terakhir</small>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="p-3 rounded border bg-warning bg-opacity-10">
                    <small class="text-warning-emphasis fw-bold text-uppercase d-block" style="font-size: 0.72rem;">Rasio Penyelesaian</small>
                    <h3 class="fw-bold text-dark my-1"><?= number_format((float) $statRingkas['rasio_total'], 2) ?>%</h3>
                    <small class="text-muted" style="font-size: 0.7rem;"><?= $statRingkas['rasio_total'] >= 90 ? 'Sangat Tinggi' : ($statRingkas['rasio_total'] >= 75 ? 'Baik' : 'Perlu Ditingkatkan') ?></small>
                </div>
            </div>
        </div>

        <!-- Grafik Interaktif (Dinamis) -->
        <?php if (!empty($statistik)): ?>
            <div class="p-3 bg-light rounded border shadow-sm mb-4">
                <h6 class="fw-bold text-dark mb-2"><i class="bi bi-bar-chart-fill text-success me-1"></i> Grafik Perkara Masuk, Putus, &amp; Sisa Tahun <?= esc($tahun) ?></h6>
                <div style="height: 320px; position: relative;">
                    <canvas id="statistikPageChart"></canvas>
                </div>
            </div>
        <?php endif; ?>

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
                    <?php if (!empty($statistik)): ?>
                        <?php foreach ($statistik as $s): ?>
                            <tr>
                                <td class="fw-bold text-start ps-3"><?= esc($s['bulan']) ?></td>
                                <td><?= (int) $s['sisa_lalu'] ?></td>
                                <td class="text-primary fw-bold"><?= (int) $s['masuk'] ?></td>
                                <td class="text-success fw-bold"><?= (int) $s['putus'] ?></td>
                                <td class="text-danger fw-bold"><?= (int) $s['sisa_sekarang'] ?></td>
                                <td><span class="badge bg-success"><?= number_format((float) $s['rasio_penyelesaian'], 2) ?>%</span></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="py-4 text-muted">Belum ada data statistik perkara untuk tahun <?= esc($tahun) ?>.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
                <?php if (!empty($statistik)): ?>
                    <tfoot class="table-light fw-bold">
                        <tr>
                            <td class="text-start ps-3">TOTAL REKAPITULASI</td>
                            <td><?= (int) $statRingkas['sisa_awal'] ?></td>
                            <td class="text-primary"><?= (int) $statRingkas['total_masuk'] ?></td>
                            <td class="text-success"><?= (int) $statRingkas['total_putus'] ?></td>
                            <td class="text-danger"><?= (int) $statRingkas['sisa_akhir'] ?></td>
                            <td>
                                <span class="badge bg-success">
                                    <?= number_format((float) $statRingkas['rasio_total'], 2) ?>%
                                    (<?= $statRingkas['rasio_total'] >= 90 ? 'Sangat Tinggi' : ($statRingkas['rasio_total'] >= 75 ? 'Baik' : 'Cukup') ?>)
                                </span>
                            </td>
                        </tr>
                    </tfoot>
                <?php endif; ?>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<?php if (!empty($statistik)): ?>
<script>
    const statCtx = document.getElementById('statistikPageChart');
    if (statCtx && typeof Chart !== 'undefined') {
        new Chart(statCtx, {
            type: 'bar',
            data: {
                labels: <?= json_encode(array_map(static fn ($r) => (string) $r['bulan'], $statistik)) ?>,
                datasets: [
                    {
                        label: 'Perkara Masuk',
                        data: <?= json_encode(array_map(static fn ($r) => (int) $r['masuk'], $statistik)) ?>,
                        backgroundColor: '#056e4f',
                        borderRadius: 4
                    },
                    {
                        label: 'Perkara Putus',
                        data: <?= json_encode(array_map(static fn ($r) => (int) $r['putus'], $statistik)) ?>,
                        backgroundColor: '#ff9900',
                        borderRadius: 4
                    },
                    {
                        label: 'Sisa Perkara',
                        data: <?= json_encode(array_map(static fn ($r) => (int) $r['sisa_sekarang'], $statistik)) ?>,
                        backgroundColor: '#64748b',
                        borderRadius: 4
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'top', labels: { font: { family: 'Inter', size: 12 } } }
                },
                scales: {
                    y: { beginAtZero: true, grid: { color: '#e2e8f0' } },
                    x: { grid: { display: false } }
                }
            }
        });
    }
</script>
<?php endif; ?>
<?= $this->endSection() ?>
