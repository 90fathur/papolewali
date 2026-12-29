<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h5 class="fw-bold mb-0 text-dark" style="font-size: 13.5px;"><i class="bi bi-person-badge text-success me-1"></i> Manajemen LHKPN & LHKASN Pejabat</h5>
        <small class="text-muted" style="font-size: 11px;">Transparansi ikhtisar harta kekayaan pejabat pengadilan (Kriteria 3.1 SK Dirjen Badilag)</small>
    </div>
    <button class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambahLhkpn">
        <i class="bi bi-plus-lg me-1"></i> Tambah Data LHKPN
    </button>
</div>

<div class="card">
    <div class="card-header">
        <span>Daftar Kepatuhan LHKPN</span>
        <span class="badge bg-secondary"><?= count($lhkpn) ?> Pejabat</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Nama Pejabat</th>
                        <th>Jabatan</th>
                        <th>Tahun Lapor</th>
                        <th>Status KPK</th>
                        <th>File / Tautan</th>
                        <th style="width: 80px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($lhkpn as $l): ?>
                        <tr>
                            <td class="fw-bold text-dark"><?= esc($l['nama_pejabat']) ?></td>
                            <td><?= esc($l['jabatan']) ?></td>
                            <td class="fw-bold text-success"><?= esc($l['tahun']) ?></td>
                            <td><span class="badge bg-success"><?= esc($l['status_verifikasi']) ?></span></td>
                            <td class="text-muted" style="font-size: 10.5px;"><?= esc($l['file_url']) ?></td>
                            <td>
                                <a href="<?= base_url('admin/lhkpn/delete/' . $l['id']) ?>" class="btn btn-xs btn-outline-danger" onclick="return confirm('Hapus data LHKPN ini?');"><i class="bi bi-trash"></i></a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah LHKPN -->
<div class="modal fade" id="modalTambahLhkpn" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="<?= base_url('admin/lhkpn/store') ?>" method="post">
                <?= csrf_field() ?>
                <div class="modal-header py-2">
                    <h6 class="modal-title fw-bold" style="font-size: 12.5px;">Tambah Data LHKPN Pejabat</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-2">
                        <label class="form-label">Nama Pejabat Beserta Gelar:</label>
                        <input type="text" name="nama_pejabat" class="form-control" required placeholder="Contoh: M. Zaenal Fanani, S.H.I., M.H.">
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-8">
                            <label class="form-label">Jabatan Struktural/Fungsional:</label>
                            <input type="text" name="jabatan" class="form-control" required placeholder="Contoh: Ketua Pengadilan Agama Polewali">
                        </div>
                        <div class="col-4">
                            <label class="form-label">Tahun Lapor:</label>
                            <input type="number" name="tahun" class="form-control" required value="<?= date('Y') - 1 ?>">
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Nama File / Tautan Ikhtisar KPK:</label>
                        <input type="text" name="file_url" class="form-control" required placeholder="ikhtisar-lhkpn-pejabat.pdf">
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Status Verifikasi KPK:</label>
                        <select name="status_verifikasi" class="form-select">
                            <option value="Terverifikasi KPK Lengkap">Terverifikasi KPK Lengkap</option>
                            <option value="Sedang Diverifikasi">Sedang Diverifikasi</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer py-2">
                    <button type="button" class="btn btn-secondary btn-xs" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success btn-xs"><i class="bi bi-save me-1"></i> Simpan Data LHKPN</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
