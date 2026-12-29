<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h5 class="fw-bold mb-0 text-dark" style="font-size: 13.5px;"><i class="bi bi-shield-exclamation text-danger me-1"></i> Pengelolaan Pengaduan Masyarakat (SIWAS)</h5>
        <small class="text-muted" style="font-size: 11px;">Rekapitulasi pengaduan dan penetapan hukuman disiplin hasil pengawasan (Kriteria 4.2 & 4.3 SK Dirjen Badilag)</small>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <span>Daftar Pengaduan Whistleblowing</span>
        <span class="badge bg-secondary"><?= count($pengaduan) ?> Laporan</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>No. Tiket</th>
                        <th>Inisial Pelapor</th>
                        <th>Jenis Dugaan Pelanggaran</th>
                        <th>Kronologi Laporan</th>
                        <th>Status</th>
                        <th>Tindak Lanjut / Pemeriksaan</th>
                        <th>Hukuman Disiplin</th>
                        <th style="width: 140px;">Update Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($pengaduan as $r): ?>
                        <tr>
                            <td class="fw-bold text-danger"><?= esc($r['nomor_tiket']) ?></td>
                            <td><?= esc($r['inisial_pelapor']) ?></td>
                            <td class="small fw-semibold"><?= esc($r['jenis_pelanggaran']) ?></td>
                            <td class="small text-muted"><?= character_limiter(esc($r['deskripsi']), 50) ?></td>
                            <td>
                                <span class="badge <?= $r['status'] === 'Diterima' ? 'bg-secondary' : ($r['status'] === 'Investigasi' ? 'bg-warning text-dark' : 'bg-success') ?>">
                                    <?= esc($r['status']) ?>
                                </span>
                            </td>
                            <td class="small"><?= esc($r['tindak_lanjut'] ?: '-') ?></td>
                            <td class="small text-danger fw-semibold"><?= esc($r['hukuman_disiplin'] ?: '-') ?></td>
                            <td>
                                <form action="<?= base_url('admin/pengaduan/update/' . $r['id']) ?>" method="post">
                                    <?= csrf_field() ?>
                                    <div class="input-group input-group-sm">
                                        <select name="status" class="form-select form-select-xs" style="font-size: 10px;">
                                            <option value="Diterima" <?= $r['status'] === 'Diterima' ? 'selected' : '' ?>>Diterima</option>
                                            <option value="Investigasi" <?= $r['status'] === 'Investigasi' ? 'selected' : '' ?>>Investigasi</option>
                                            <option value="Selesai Ditegur" <?= $r['status'] === 'Selesai Ditegur' ? 'selected' : '' ?>>Selesai Ditegur</option>
                                            <option value="Diberikan Sanksi" <?= $r['status'] === 'Diberikan Sanksi' ? 'selected' : '' ?>>Diberikan Sanksi</option>
                                        </select>
                                        <button type="submit" class="btn btn-xs btn-primary"><i class="bi bi-save"></i></button>
                                    </div>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
