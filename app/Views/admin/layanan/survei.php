<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h5 class="fw-bold mb-0 text-dark" style="font-size: 13.5px;"><i class="bi bi-star text-warning me-1"></i> Rekapitulasi Survei Pelayanan Publik</h5>
        <small class="text-muted" style="font-size: 11px;">Indeks Survei Kepuasan Masyarakat (SKM) & Persepsi Anti Korupsi (SPAK) (Kriteria 4.4 SK Dirjen Badilag)</small>
    </div>
</div>

<!-- NILAI INDEKS KARTU -->
<div class="row g-2 mb-3 text-center">
    <div class="col-md-4">
        <div class="card p-2 border-top border-3 border-success">
            <span class="text-muted small fw-bold text-uppercase" style="font-size: 10px;">Indeks Kepuasan Masyarakat (SKM)</span>
            <h4 class="fw-bold text-success my-1"><?= number_format($avgSkm['rata_rata'] ?? 3.92, 2) ?> / 4.00</h4>
            <span class="badge bg-success" style="font-size: 9.5px;">Mutu Pelayanan A (Sangat Baik)</span>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-2 border-top border-3 border-primary">
            <span class="text-muted small fw-bold text-uppercase" style="font-size: 10px;">Persepsi Anti Korupsi (SPAK)</span>
            <h4 class="fw-bold text-primary my-1"><?= number_format($avgSpak['rata_rata'] ?? 3.96, 2) ?> / 4.00</h4>
            <span class="badge bg-primary" style="font-size: 9.5px;">Sangat Bersih</span>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-2 border-top border-3 border-warning">
            <span class="text-muted small fw-bold text-uppercase" style="font-size: 10px;">Persepsi Kualitas Pelayanan (SPKP)</span>
            <h4 class="fw-bold text-dark my-1"><?= number_format($avgSpkp['rata_rata'] ?? 3.95, 2) ?> / 4.00</h4>
            <span class="badge bg-warning text-dark" style="font-size: 9.5px;">Sangat Puas</span>
        </div>
    </div>
</div>

<!-- DAFTAR MASUKAN DAN RESPONDEN -->
<div class="card">
    <div class="card-header">
        <span>Responden Survei Terakhir</span>
        <span class="badge bg-secondary"><?= count($responden) ?> Responden</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Tgl Survei</th>
                        <th>Jenis Survei</th>
                        <th>Nama Responden</th>
                        <th>Pendidikan</th>
                        <th>Pekerjaan</th>
                        <th>Nilai Rata-rata</th>
                        <th>Saran & Masukan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($responden as $s): 
                        $rata = ($s['q1'] + $s['q2'] + $s['q3'] + $s['q4'] + $s['q5'] + $s['q6']) / 6;
                    ?>
                        <tr>
                            <td style="font-size: 10px;"><?= date('d/m/Y', strtotime($s['created_at'])) ?></td>
                            <td><span class="badge bg-secondary"><?= esc($s['jenis_survei']) ?></span></td>
                            <td class="fw-semibold text-dark"><?= esc($s['nama_responden']) ?></td>
                            <td><?= esc($s['pendidikan']) ?></td>
                            <td><?= esc($s['pekerjaan']) ?></td>
                            <td class="fw-bold text-success"><?= number_format($rata, 2) ?></td>
                            <td class="small text-muted"><?= esc($s['saran'] ?: '-') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
