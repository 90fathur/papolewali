<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h5 class="fw-bold mb-0 text-dark" style="font-size: 13.5px;"><i class="bi bi-pencil-square text-success me-1"></i> Tulis Konten Berita Baru</h5>
        <small class="text-muted" style="font-size: 11px;">Gunakan text editor terintegrasi untuk memformat tulisan dan menyisipkan tabel/gambar</small>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= base_url('admin/kategori') ?>" class="btn btn-outline-success btn-xs">
            <i class="bi bi-tags me-1"></i> Kelola Kategori Dinamis
        </a>
        <a href="<?= base_url('admin/berita') ?>" class="btn btn-outline-secondary btn-xs">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar
        </a>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <span>Formulir Tulis Publikasi</span>
    </div>
    <div class="card-body">
        <form action="<?= base_url('admin/berita/store') ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>

            <div class="row g-2 mb-2">
                <div class="col-md-8">
                    <label class="form-label">Judul Berita / Artikel:</label>
                    <input type="text" name="title" class="form-control" required placeholder="Masukkan judul lengkap..." autofocus>
                </div>
                <div class="col-md-4">
                    <label class="form-label d-flex justify-content-between">
                        <span>Kategori (Dinamis):</span>
                        <a href="<?= base_url('admin/kategori') ?>" target="_blank" style="font-size: 10px;" class="text-decoration-none text-success">+ Tambah</a>
                    </label>
                    <select name="category" class="form-select" required>
                        <?php if (!empty($kategoriList)): ?>
                            <?php foreach ($kategoriList as $k): ?>
                                <option value="<?= esc($k['nama_kategori']) ?>"><?= esc($k['nama_kategori']) ?></option>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <option value="Berita">Berita</option>
                            <option value="Pengumuman">Pengumuman</option>
                        <?php endif; ?>
                    </select>
                </div>
            </div>

            <!-- TEXT EDITOR LENGKAP (SUMMERNOTE SESUAI PERMINTAAN USER) -->
            <div class="mb-3">
                <label class="form-label">Isi Konten (Text Editor):</label>
                <textarea name="content" class="text-editor form-control" required></textarea>
            </div>

            <div class="row g-2 mb-3">
                <div class="col-md-4">
                    <label class="form-label">Status Penerbitan:</label>
                    <select name="status" class="form-select">
                        <option value="publish">Langsung Terbitkan (Publish)</option>
                        <option value="draft">Simpan Sebagai Draf</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Tanggal Terbit:</label>
                    <input type="datetime-local" name="published_at" class="form-control" value="<?= date('Y-m-d\TH:i') ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Gambar Utama / Foto Dokumentasi:</label>
                    <input type="file" name="image" class="form-control" accept="image/*">
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="<?= base_url('admin/berita') ?>" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-success fw-bold px-4"><i class="bi bi-save me-1"></i> Simpan & Terbitkan</button>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>
