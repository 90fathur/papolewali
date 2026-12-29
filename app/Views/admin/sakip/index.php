<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h5 class="fw-bold mb-0 text-dark" style="font-size: 13.5px;"><i class="bi bi-file-earmark-bar-graph text-warning me-1"></i> Manajemen Dokumen SAKIP & Keuangan</h5>
        <small class="text-muted" style="font-size: 11px;">Pengelolaan dokumen Renstra, RKT, IKU, LKjIP, DIPA, LRA, CALK (SK Dirjen Badilag Kriteria 3.2 - 3.11)</small>
    </div>
    <button class="btn btn-warning btn-sm text-dark fw-bold" data-bs-toggle="modal" data-bs-target="#modalTambahSakip">
        <i class="bi bi-plus-lg me-1"></i> Unggah Dokumen Baru
    </button>
</div>

<div class="card">
    <div class="card-header">
        <span>Daftar Dokumen Akuntabilitas</span>
        <span class="badge bg-secondary"><?= count($dokumen) ?> Berkas</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Kategori</th>
                        <th>Judul Dokumen</th>
                        <th>Tahun</th>
                        <th>Nama File</th>
                        <th>Keterangan</th>
                        <th style="width: 80px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($dokumen as $d): ?>
                        <tr>
                            <td><span class="badge bg-success"><?= esc($d['kategori']) ?></span></td>
                            <td class="fw-semibold text-dark"><?= esc($d['judul']) ?></td>
                            <td><span class="badge bg-secondary"><?= esc($d['tahun']) ?></span></td>
                            <td class="text-muted" style="font-size: 10.5px;"><?= esc($d['file_url']) ?></td>
                            <td class="small text-muted"><?= esc($d['keterangan']) ?></td>
                            <td>
                                <a href="<?= base_url('admin/sakip/delete/' . $d['id']) ?>" class="btn btn-xs btn-outline-danger" onclick="return confirm('Hapus dokumen ini?');"><i class="bi bi-trash"></i></a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah SAKIP -->
<div class="modal fade" id="modalTambahSakip" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="<?= base_url('admin/sakip/store') ?>" method="post">
                <?= csrf_field() ?>
                <div class="modal-header py-2">
                    <h6 class="modal-title fw-bold" style="font-size: 12.5px;">Unggah Dokumen SAKIP / Keuangan</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-2 mb-2">
                        <div class="col-7">
                            <label class="form-label">Kategori Dokumen:</label>
                            <select name="kategori" class="form-select" required>
                                <option value="Renstra">Renstra (Rencana Strategis)</option>
                                <option value="RKT">RKT (Rencana Kinerja Tahunan)</option>
                                <option value="Rencana Aksi">Rencana Aksi Kinerja</option>
                                <option value="PK">PK (Perjanjian Kinerja)</option>
                                <option value="IKU">IKU & Reviu IKU</option>
                                <option value="LKjIP">LKjIP (Laporan Kinerja Instansi)</option>
                                <option value="DIPA">DIPA (01 / 04)</option>
                                <option value="LRA">LRA (Laporan Realisasi Anggaran)</option>
                                <option value="CALK">CALK (Catatan Atas Lap. Keuangan)</option>
                                <option value="PBJ">PBJ (Pengadaan Barang & Jasa)</option>
                                <option value="Laporan Tahunan">Laporan Tahunan Kegiatan</option>
                            </select>
                        </div>
                        <div class="col-5">
                            <label class="form-label">Tahun Periode:</label>
                            <input type="text" name="tahun" class="form-control" required value="<?= date('Y') ?>" placeholder="Contoh: 2026">
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Judul Lengkap Dokumen:</label>
                        <input type="text" name="judul" class="form-control" required placeholder="Masukkan judul resmi dokumen...">
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Nama File PDF / Link Dokumen:</label>
                        <input type="text" name="file_url" class="form-control" required placeholder="dokumen-sakip-2026.pdf">
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Keterangan Tambahan:</label>
                        <input type="text" name="keterangan" class="form-control" placeholder="Dokumen resmi yang disahkan...">
                    </div>
                </div>
                <div class="modal-footer py-2">
                    <button type="button" class="btn btn-secondary btn-xs" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning btn-xs text-dark fw-bold"><i class="bi bi-save me-1"></i> Simpan Dokumen</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
