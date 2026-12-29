<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h5 class="fw-bold mb-0 text-dark" style="font-size: 13.5px;"><i class="bi bi-info-circle text-success me-1"></i> Pengelolaan Permohonan Informasi (PPID)</h5>
        <small class="text-muted" style="font-size: 11px;">Tindak lanjut permohonan informasi publik masyarakat (Kriteria 4.1 SK Dirjen Badilag)</small>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <span>Daftar Permohonan PPID Masuk</span>
        <span class="badge bg-secondary"><?= count($permohonan) ?> Permohonan</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>No. Reg</th>
                        <th>Pemohon & Kontak</th>
                        <th>Pekerjaan</th>
                        <th>Rincian Informasi</th>
                        <th>Tujuan</th>
                        <th>Status</th>
                        <th>Tgl Masuk</th>
                        <th style="width: 140px;">Tindak Lanjut</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($permohonan as $p): ?>
                        <tr>
                            <td class="fw-bold text-primary"><?= esc($p['nomor_registrasi']) ?></td>
                            <td>
                                <strong class="d-block text-dark"><?= esc($p['nama_pemohon']) ?></strong>
                                <small class="text-muted"><?= esc($p['email']) ?> | <?= esc($p['no_telp']) ?></small>
                            </td>
                            <td><?= esc($p['pekerjaan']) ?></td>
                            <td class="small"><?= character_limiter(esc($p['rincian_informasi']), 45) ?></td>
                            <td class="small text-muted"><?= character_limiter(esc($p['tujuan_penggunaan']), 30) ?></td>
                            <td>
                                <span class="badge <?= $p['status'] === 'Dikabulkan' ? 'bg-success' : ($p['status'] === 'Ditolak' ? 'bg-danger' : 'bg-warning text-dark') ?>">
                                    <?= esc($p['status']) ?>
                                </span>
                            </td>
                            <td style="font-size: 10px;"><?= date('d/m/Y', strtotime($p['created_at'])) ?></td>
                            <td>
                                <form action="<?= base_url('admin/ppid/update/' . $p['id']) ?>" method="post" class="d-flex gap-1">
                                    <?= csrf_field() ?>
                                    <select name="status" class="form-select form-select-xs" style="font-size: 10.5px; padding: 2px 4px;">
                                        <option value="Menunggu" <?= $p['status'] === 'Menunggu' ? 'selected' : '' ?>>Menunggu</option>
                                        <option value="Diproses" <?= $p['status'] === 'Diproses' ? 'selected' : '' ?>>Diproses</option>
                                        <option value="Dikabulkan" <?= $p['status'] === 'Dikabulkan' ? 'selected' : '' ?>>Dikabulkan</option>
                                        <option value="Ditolak" <?= $p['status'] === 'Ditolak' ? 'selected' : '' ?>>Ditolak</option>
                                    </select>
                                    <button type="submit" class="btn btn-xs btn-primary" title="Update"><i class="bi bi-check"></i></button>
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
