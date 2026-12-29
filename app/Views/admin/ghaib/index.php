<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h5 class="fw-bold mb-0 text-dark" style="font-size: 13.5px;"><i class="bi bi-megaphone text-danger me-1"></i> Manajemen Panggilan Ghaib</h5>
        <small class="text-muted" style="font-size: 11px;">Publikasi pengumuman panggilan sidang ghaib & relaas (Kriteria 2.4 SK Dirjen Badilag)</small>
    </div>
    <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambahGhaib">
        <i class="bi bi-plus-lg me-1"></i> Tambah Panggilan Ghaib
    </button>
</div>

<div class="card">
    <div class="card-header">
        <span>Daftar Panggilan Ghaib</span>
        <span class="badge bg-secondary"><?= count($panggilan) ?> Data</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>No. Perkara</th>
                        <th>Tergugat/Termohon</th>
                        <th>Penggugat/Pemohon</th>
                        <th>Alamat Terakhir</th>
                        <th>Tgl Sidang</th>
                        <th>Status</th>
                        <th style="width: 80px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($panggilan as $p): ?>
                        <tr>
                            <td class="fw-bold text-primary"><?= esc($p['nomor_perkara']) ?></td>
                            <td class="fw-bold text-danger"><?= esc($p['nama_tergugat']) ?></td>
                            <td><?= esc($p['nama_penggugat']) ?></td>
                            <td class="small text-muted"><?= character_limiter(esc($p['alamat_terakhir']), 40) ?></td>
                            <td class="fw-bold" style="font-size: 11px;"><?= date('d/m/Y', strtotime($p['tanggal_sidang'])) ?></td>
                            <td><span class="badge <?= $p['status'] === 'Aktif' ? 'bg-danger' : 'bg-secondary' ?>"><?= esc($p['status']) ?></span></td>
                            <td>
                                <a href="<?= base_url('admin/panggilan-ghaib/delete/' . $p['id']) ?>" class="btn btn-xs btn-outline-danger" onclick="return confirm('Hapus panggilan ghaib ini?');"><i class="bi bi-trash"></i></a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah Ghaib -->
<div class="modal fade" id="modalTambahGhaib" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="<?= base_url('admin/panggilan-ghaib/store') ?>" method="post">
                <?= csrf_field() ?>
                <div class="modal-header py-2">
                    <h6 class="modal-title fw-bold" style="font-size: 12.5px;">Tambah Panggilan Ghaib Baru</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-2">
                        <label class="form-label">Nomor Perkara:</label>
                        <input type="text" name="nomor_perkara" class="form-control" required placeholder="Contoh: 489/Pdt.G/2026/PA.Pol">
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-6">
                            <label class="form-label">Nama Tergugat / Termohon:</label>
                            <input type="text" name="nama_tergugat" class="form-control" required placeholder="Pihak yang dipanggil ghaib">
                        </div>
                        <div class="col-6">
                            <label class="form-label">Nama Penggugat / Pemohon:</label>
                            <input type="text" name="nama_penggugat" class="form-control" required placeholder="Pihak yang mengajukan">
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Alamat Terakhir Tergugat:</label>
                        <textarea name="alamat_terakhir" class="form-control" rows="2" required placeholder="Dahulu beralamat di..."></textarea>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-6">
                            <label class="form-label">Tanggal Persidangan:</label>
                            <input type="date" name="tanggal_sidang" class="form-control" required value="<?= date('Y-m-d', strtotime('+14 days')) ?>">
                        </div>
                        <div class="col-6">
                            <label class="form-label">Status Panggilan:</label>
                            <select name="status" class="form-select">
                                <option value="Aktif">Aktif</option>
                                <option value="Selesai">Selesai</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Keterangan / Relaas:</label>
                        <input type="text" name="keterangan" class="form-control" placeholder="Panggilan ke-1 melalui website resmi PA Polewali">
                    </div>
                </div>
                <div class="modal-footer py-2">
                    <button type="button" class="btn btn-secondary btn-xs" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger btn-xs"><i class="bi bi-save me-1"></i> Simpan Panggilan Ghaib</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
