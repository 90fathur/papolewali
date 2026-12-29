<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h5 class="fw-bold mb-0 text-dark" style="font-size: 13.5px;"><i class="bi bi-images text-warning me-1"></i> Manajemen Banner Slider Digital</h5>
        <small class="text-muted" style="font-size: 11px;">Atur banner carousel halaman depan (Kriteria SK Dirjen Badilag: Maksimal 3-5 slides ringan)</small>
    </div>
    <button class="btn btn-warning btn-sm text-dark fw-bold" data-bs-toggle="modal" data-bs-target="#modalTambahSlider">
        <i class="bi bi-plus-lg me-1"></i> Tambah Slide Baru
    </button>
</div>

<div class="card">
    <div class="card-header">
        <span>Daftar Slide Banner Beranda</span>
        <span class="badge bg-secondary"><?= count($sliders) ?> Slide</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th style="width: 40px;">Urutan</th>
                        <th>Judul Banner</th>
                        <th>Subjudul / Pesan Utama</th>
                        <th>Tautan Tujuan</th>
                        <th>Status</th>
                        <th style="width: 80px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($sliders as $s): ?>
                        <tr>
                            <td class="fw-bold text-center"><?= $s['urutan'] ?></td>
                            <td class="fw-bold text-dark"><?= esc($s['title']) ?></td>
                            <td class="small text-muted"><?= esc($s['subtitle']) ?></td>
                            <td><code><?= esc($s['link_url']) ?></code></td>
                            <td>
                                <span class="badge <?= $s['is_active'] ? 'bg-success' : 'bg-secondary' ?>">
                                    <?= $s['is_active'] ? 'Aktif' : 'Nonaktif' ?>
                                </span>
                            </td>
                            <td>
                                <a href="<?= base_url('admin/slider/delete/' . $s['id']) ?>" class="btn btn-xs btn-outline-danger" onclick="return confirm('Hapus slide ini?');" title="Hapus"><i class="bi bi-trash"></i></a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah Slider -->
<div class="modal fade" id="modalTambahSlider" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="<?= base_url('admin/slider/store') ?>" method="post">
                <?= csrf_field() ?>
                <div class="modal-header py-2">
                    <h6 class="modal-title fw-bold" style="font-size: 12.5px;">Tambah Banner Slide Baru</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-2">
                        <label class="form-label">Judul Utama Banner:</label>
                        <input type="text" name="title" class="form-control" required placeholder="Contoh: Layanan Peradilan Elektronik">
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Subjudul / Deskripsi Singkat:</label>
                        <textarea name="subtitle" class="form-control" rows="2" required placeholder="Pesan ajakan atau informasi penting..."></textarea>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-8">
                            <label class="form-label">URL Tautan Tujuan:</label>
                            <input type="text" name="link_url" class="form-control" value="/layanan/ecourt">
                        </div>
                        <div class="col-4">
                            <label class="form-label">Nomor Urutan:</label>
                            <input type="number" name="urutan" class="form-control" value="1">
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Status Tayang:</label>
                        <select name="is_active" class="form-select">
                            <option value="1">Aktif Ditampilkan</option>
                            <option value="0">Disembunyikan</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer py-2">
                    <button type="button" class="btn btn-secondary btn-xs" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning btn-xs text-dark fw-bold"><i class="bi bi-save me-1"></i> Simpan Slide</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
