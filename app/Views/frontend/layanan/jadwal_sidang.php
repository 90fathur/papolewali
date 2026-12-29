<?= $this->extend('layouts/frontend') ?>

<?= $this->section('content') ?>
<div class="py-4 bg-light border-bottom">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1 small">
                <li class="breadcrumb-item"><a href="<?= base_url('/') ?>" class="text-success text-decoration-none">Beranda</a></li>
                <li class="breadcrumb-item">Layanan Hukum</li>
                <li class="breadcrumb-item active" aria-current="page">Jadwal Sidang</li>
            </ol>
        </nav>
        <h2 class="fw-bold text-success font-serif mb-0">Agenda dan Jadwal Persidangan</h2>
    </div>
</div>

<div class="container py-5">
    <!-- Filter Bar -->
    <div class="card border-0 shadow-sm p-3 mb-4" style="border-radius: 10px;">
        <form method="get" action="<?= base_url('layanan/jadwal-sidang') ?>" class="row g-2 align-items-center">
            <div class="col-md-4">
                <label class="form-label small fw-bold text-muted mb-1">Tanggal Persidangan:</label>
                <input type="date" name="tanggal" class="form-control form-control-sm" value="<?= esc($filterTanggal) ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-bold text-muted mb-1">Ruang Sidang:</label>
                <select name="ruang" class="form-select form-select-sm">
                    <option value="">-- Semua Ruangan --</option>
                    <option value="Ruang Sidang Utama" <?= $filterRuang === 'Ruang Sidang Utama' ? 'selected' : '' ?>>Ruang Sidang Utama</option>
                    <option value="Ruang Sidang Garuda" <?= $filterRuang === 'Ruang Sidang Garuda' ? 'selected' : '' ?>>Ruang Sidang Garuda</option>
                </select>
            </div>
            <div class="col-md-4 d-flex align-items-end gap-2">
                <button type="submit" class="btn btn-success btn-sm fw-semibold"><i class="bi bi-filter me-1"></i> Terapkan Filter</button>
                <a href="<?= base_url('layanan/jadwal-sidang') ?>" class="btn btn-outline-secondary btn-sm">Reset</a>
            </div>
        </form>
    </div>

    <!-- Tabel Jadwal Sidang (Kriteria 2.2 SK Dirjen Badilag) -->
    <div class="card border-0 shadow-sm overflow-hidden" style="border-radius: 12px;">
        <div class="card-header bg-success text-white py-3 px-4 d-flex justify-content-between align-items-center">
            <h6 class="mb-0 fw-bold"><i class="bi bi-calendar3 me-2 text-warning"></i> Daftar Sidang: <?= date('d F Y', strtotime($filterTanggal)) ?></h6>
            <span class="badge bg-warning text-dark"><?= count($jadwal) ?> Perkara</span>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="font-size: 0.85rem;">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Nomor Perkara</th>
                        <th>Ruang Sidang</th>
                        <th>Majelis Hakim</th>
                        <th>Panitera Pengganti</th>
                        <th>Jenis Perkara</th>
                        <th>Agenda Persidangan</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($jadwal)): ?>
                        <?php foreach ($jadwal as $idx => $j): ?>
                            <tr>
                                <td><?= $idx + 1 ?></td>
                                <td class="fw-bold text-primary"><?= esc($j['nomor_perkara']) ?></td>
                                <td><span class="badge bg-secondary-subtle text-secondary-emphasis"><?= esc($j['ruang_sidang']) ?></span></td>
                                <td class="small"><?= esc($j['majelis_hakim']) ?></td>
                                <td class="small text-muted"><?= esc($j['panitera_pengganti']) ?></td>
                                <td><?= esc($j['jenis_perkara']) ?></td>
                                <td class="small text-muted"><?= esc($j['agenda']) ?></td>
                                <td>
                                    <?php if ($j['status'] === 'Sedang Sidang'): ?>
                                        <span class="badge bg-danger"><i class="bi bi-record-circle me-1"></i> Sedang Sidang</span>
                                    <?php elseif ($j['status'] === 'Selesai'): ?>
                                        <span class="badge bg-success">Selesai</span>
                                    <?php else: ?>
                                        <span class="badge bg-warning text-dark">Akan Sidang</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">
                                <i class="bi bi-calendar-x fs-1 d-block mb-2 text-secondary"></i>
                                Tidak ada persidangan yang terjadwal untuk kriteria tanggal ini.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
