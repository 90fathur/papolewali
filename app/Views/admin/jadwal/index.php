<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h5 class="fw-bold mb-0 text-dark" style="font-size: 13.5px;"><i class="bi bi-calendar-check text-primary me-1"></i> Manajemen Jadwal Persidangan</h5>
        <small class="text-muted" style="font-size: 11px;">Sinkronisasi agenda sidang harian (Kriteria 2.2 SK Dirjen Badilag)</small>
    </div>
    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambahJadwal">
        <i class="bi bi-plus-lg me-1"></i> Tambah Jadwal Sidang
    </button>
</div>

<div class="card">
    <div class="card-header">
        <span>Daftar Agenda Persidangan</span>
        <span class="badge bg-secondary"><?= count($jadwal) ?> Perkara</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Tgl Sidang</th>
                        <th>Nomor Perkara</th>
                        <th>Ruang</th>
                        <th>Majelis Hakim</th>
                        <th>Jenis Perkara</th>
                        <th>Agenda</th>
                        <th>Status</th>
                        <th style="width: 80px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($jadwal as $j): ?>
                        <tr>
                            <td class="fw-bold" style="font-size: 11px;"><?= date('d/m/Y', strtotime($j['tanggal_sidang'])) ?></td>
                            <td class="fw-bold text-primary"><?= esc($j['nomor_perkara']) ?></td>
                            <td><span class="badge bg-light text-dark border"><?= esc($j['ruang_sidang']) ?></span></td>
                            <td class="small"><?= esc($j['majelis_hakim']) ?></td>
                            <td><?= esc($j['jenis_perkara']) ?></td>
                            <td class="text-muted small"><?= esc($j['agenda']) ?></td>
                            <td>
                                <span class="badge <?= $j['status'] === 'Sedang Sidang' ? 'bg-danger' : ($j['status'] === 'Selesai' ? 'bg-success' : 'bg-warning text-dark') ?>">
                                    <?= esc($j['status']) ?>
                                </span>
                            </td>
                            <td>
                                <a href="<?= base_url('admin/jadwal-sidang/delete/' . $j['id']) ?>" class="btn btn-xs btn-outline-danger" onclick="return confirm('Hapus jadwal sidang ini?');"><i class="bi bi-trash"></i></a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah Jadwal -->
<div class="modal fade" id="modalTambahJadwal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="<?= base_url('admin/jadwal-sidang/store') ?>" method="post">
                <?= csrf_field() ?>
                <div class="modal-header py-2">
                    <h6 class="modal-title fw-bold" style="font-size: 12.5px;">Tambah Jadwal Sidang Baru</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-2 mb-2">
                        <div class="col-6">
                            <label class="form-label">Tanggal Sidang:</label>
                            <input type="date" name="tanggal_sidang" class="form-control" required value="<?= date('Y-m-d') ?>">
                        </div>
                        <div class="col-6">
                            <label class="form-label">Ruang Sidang:</label>
                            <select name="ruang_sidang" class="form-select">
                                <option value="Ruang Sidang Utama">Ruang Sidang Utama</option>
                                <option value="Ruang Sidang Garuda">Ruang Sidang Garuda</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Nomor Perkara:</label>
                        <input type="text" name="nomor_perkara" class="form-control" required placeholder="Contoh: 512/Pdt.G/2026/PA.Pol">
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Jenis Perkara:</label>
                        <input type="text" name="jenis_perkara" class="form-control" required placeholder="Contoh: Cerai Gugat / Itsbat Nikah">
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Majelis Hakim:</label>
                        <input type="text" name="majelis_hakim" class="form-control" required value="M. Zaenal Fanani, S.H.I., M.H. (Ketua Majelis)">
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Panitera Pengganti:</label>
                        <input type="text" name="panitera_pengganti" class="form-control" required value="H. Baharuddin, S.H.">
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-8">
                            <label class="form-label">Agenda Persidangan:</label>
                            <input type="text" name="agenda" class="form-control" required placeholder="Contoh: Pembuktian Penggugat">
                        </div>
                        <div class="col-4">
                            <label class="form-label">Status Sidang:</label>
                            <select name="status" class="form-select">
                                <option value="Akan Sidang">Akan Sidang</option>
                                <option value="Sedang Sidang">Sedang Sidang</option>
                                <option value="Selesai">Selesai</option>
                                <option value="Ditunda">Ditunda</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer py-2">
                    <button type="button" class="btn btn-secondary btn-xs" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-xs"><i class="bi bi-save me-1"></i> Simpan Jadwal</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
