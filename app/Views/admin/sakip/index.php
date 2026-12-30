<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<?php
$kategoriOptions = [
    'Renstra'         => 'Renstra (Rencana Strategis)',
    'RKT'             => 'RKT (Rencana Kinerja Tahunan)',
    'Rencana Aksi'    => 'Rencana Aksi Kinerja',
    'PK'              => 'PK (Perjanjian Kinerja)',
    'IKU'             => 'IKU & Reviu IKU',
    'LKjIP'           => 'LKjIP (Laporan Kinerja Instansi)',
    'DIPA'            => 'DIPA (01 / 04)',
    'LRA'             => 'LRA (Laporan Realisasi Anggaran)',
    'CALK'            => 'CALK (Catatan Atas Lap. Keuangan)',
    'PBJ'             => 'PBJ (Pengadaan Barang & Jasa)',
    'Laporan Tahunan' => 'Laporan Tahunan Kegiatan',
];
$resolveSakipHref = static function (string $raw): string {
    $raw = trim($raw);
    if ($raw === '') return '';
    if (preg_match('/^https?:\/\//i', $raw)) return $raw;
    if (is_file(FCPATH . $raw)) return base_url($raw);
    if (is_file(FCPATH . 'uploads/dokumen/' . $raw)) return base_url('uploads/dokumen/' . $raw);
    return '';
};
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h5 class="fw-bold mb-0 text-dark" style="font-size: 13.5px;"><i class="bi bi-file-earmark-bar-graph text-warning me-1"></i> Manajemen Dokumen SAKIP &amp; Keuangan</h5>
        <small class="text-muted" style="font-size: 11px;">Pengelolaan Renstra, RKT, IKU, LKjIP, DIPA, LRA, CALK, PBJ, &amp; Laporan Tahunan (Kriteria 3.2 - 3.11)</small>
    </div>
    <div class="d-flex flex-wrap align-items-center gap-2">
        <form action="<?= base_url('admin/sakip') ?>" method="get" class="d-flex align-items-center gap-1">
            <select name="kategori" class="form-select form-select-sm" style="width: 155px;" onchange="this.form.submit()">
                <option value="">Semua Kategori</option>
                <?php foreach ($kategoriOptions as $katVal => $katLabel): ?>
                    <option value="<?= esc($katVal) ?>" <?= ($selectedKat ?? '') === $katVal ? 'selected' : '' ?>><?= esc($katVal) ?></option>
                <?php endforeach; ?>
            </select>
        </form>
        <button class="btn btn-warning btn-sm text-dark fw-bold" data-bs-toggle="modal" data-bs-target="#modalTambahSakip">
            <i class="bi bi-plus-lg me-1"></i> Unggah Dokumen Baru
        </button>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <span>Daftar Dokumen Akuntabilitas &amp; Keuangan <?= !empty($selectedKat) ? '— ' . esc($selectedKat) : '' ?></span>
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
                        <th>File / Tautan</th>
                        <th>Keterangan</th>
                        <th style="width: 90px;" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($dokumen as $d): ?>
                        <?php $docHref = $resolveSakipHref((string) ($d['file_url'] ?? '')); ?>
                        <tr>
                            <td><span class="badge bg-success"><?= esc($d['kategori']) ?></span></td>
                            <td class="fw-semibold text-dark"><?= esc($d['judul']) ?></td>
                            <td><span class="badge bg-secondary"><?= esc($d['tahun']) ?></span></td>
                            <td style="font-size: 10.5px;">
                                <?php if ($docHref !== ''): ?>
                                    <a href="<?= esc($docHref) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-xs btn-outline-success">
                                        <i class="bi bi-box-arrow-up-right me-1"></i> Buka File
                                    </a>
                                <?php else: ?>
                                    <span class="text-muted"><?= esc($d['file_url'] ?: 'Belum diunggah') ?></span>
                                <?php endif; ?>
                            </td>
                            <td class="small text-muted"><?= esc($d['keterangan']) ?></td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-1">
                                    <button type="button"
                                        class="btn btn-xs btn-outline-primary btn-edit-sakip"
                                        title="Edit / Upload Ulang File"
                                        data-id="<?= (int) $d['id'] ?>"
                                        data-kategori="<?= esc($d['kategori'], 'attr') ?>"
                                        data-judul="<?= esc($d['judul'], 'attr') ?>"
                                        data-tahun="<?= esc($d['tahun'], 'attr') ?>"
                                        data-file-url="<?= esc($d['file_url'] ?? '', 'attr') ?>"
                                        data-keterangan="<?= esc($d['keterangan'] ?? '', 'attr') ?>">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>
                                    <a href="<?= base_url('admin/sakip/delete/' . $d['id']) ?>" class="btn btn-xs btn-outline-danger" title="Hapus" onclick="return confirm('Hapus dokumen ini?');"><i class="bi bi-trash"></i></a>
                                </div>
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
            <form action="<?= base_url('admin/sakip/store') ?>" method="post" enctype="multipart/form-data">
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
                                <?php foreach ($kategoriOptions as $katVal => $katLabel): ?>
                                    <option value="<?= esc($katVal) ?>" <?= ($selectedKat ?? '') === $katVal ? 'selected' : '' ?>><?= esc($katLabel) ?></option>
                                <?php endforeach; ?>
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
                    <div class="p-2 mb-2 border rounded bg-light">
                        <label class="form-label mb-1"><i class="bi bi-upload text-success me-1"></i> Unggah File PDF / Dokumen (maks. 10 MB):</label>
                        <input type="file" name="dokumen_file" class="form-control form-control-sm mb-2" accept=".pdf,.doc,.docx,.xls,.xlsx,.png,.jpg,.jpeg,.webp">
                        <label class="form-label mb-1">Atau Tempel Link Eksternal (Google Drive / SIRUP):</label>
                        <input type="text" name="file_url" class="form-control form-control-sm" placeholder="https://drive.google.com/file/d/...">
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

<!-- Modal Edit SAKIP -->
<div class="modal fade" id="modalEditSakip" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="formEditSakip" action="" method="post" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <div class="modal-header py-2">
                    <h6 class="modal-title fw-bold" style="font-size: 12.5px;"><i class="bi bi-pencil-square text-primary me-1"></i> Edit Dokumen SAKIP / Keuangan</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-2 mb-2">
                        <div class="col-7">
                            <label class="form-label">Kategori Dokumen:</label>
                            <select name="kategori" id="editSakipKategori" class="form-select" required>
                                <?php foreach ($kategoriOptions as $katVal => $katLabel): ?>
                                    <option value="<?= esc($katVal) ?>"><?= esc($katLabel) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-5">
                            <label class="form-label">Tahun Periode:</label>
                            <input type="text" name="tahun" id="editSakipTahun" class="form-control" required>
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Judul Lengkap Dokumen:</label>
                        <input type="text" name="judul" id="editSakipJudul" class="form-control" required>
                    </div>
                    <div class="p-2 mb-2 border rounded bg-light">
                        <label class="form-label mb-1"><i class="bi bi-upload text-success me-1"></i> Ganti / Unggah File Baru (maks. 10 MB):</label>
                        <input type="file" name="dokumen_file" class="form-control form-control-sm mb-2" accept=".pdf,.doc,.docx,.xls,.xlsx,.png,.jpg,.jpeg,.webp">
                        <label class="form-label mb-1">Atau Ubah Link / Path Dokumen:</label>
                        <input type="text" name="file_url" id="editSakipUrl" class="form-control form-control-sm" placeholder="https://drive.google.com/...">
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Keterangan Tambahan:</label>
                        <input type="text" name="keterangan" id="editSakipKeterangan" class="form-control">
                    </div>
                </div>
                <div class="modal-footer py-2">
                    <button type="button" class="btn btn-secondary btn-xs" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-xs"><i class="bi bi-save me-1"></i> Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const modalEl = document.getElementById('modalEditSakip');
    if (!modalEl) return;
    const editModal = new bootstrap.Modal(modalEl);
    const baseUpdateUrl = '<?= base_url('admin/sakip/update/') ?>';

    document.querySelectorAll('.btn-edit-sakip').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const d = this.dataset;
            document.getElementById('formEditSakip').action = baseUpdateUrl + d.id;
            document.getElementById('editSakipKategori').value = d.kategori || 'DIPA';
            document.getElementById('editSakipJudul').value = d.judul || '';
            document.getElementById('editSakipTahun').value = d.tahun || '';
            document.getElementById('editSakipUrl').value = d.fileUrl || '';
            document.getElementById('editSakipKeterangan').value = d.keterangan || '';
            editModal.show();
        });
    });
});
</script>

<?= $this->endSection() ?>
