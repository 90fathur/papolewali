<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h5 class="fw-bold mb-0 text-dark" style="font-size: 13.5px;"><i class="bi bi-pencil-square text-success me-1"></i> Edit Konten Berita</h5>
        <small class="text-muted" style="font-size: 11px;">Perbarui isi konten artikel melalui text editor</small>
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
        <span>Edit Publikasi #<?= $post['id'] ?></span>
    </div>
    <div class="card-body">
        <form action="<?= base_url('admin/berita/update/' . $post['id']) ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>

            <div class="row g-2 mb-2">
                <div class="col-md-8">
                    <label class="form-label">Judul Berita / Artikel:</label>
                    <input type="text" name="title" class="form-control" required value="<?= esc($post['title']) ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Kategori (Dinamis):</label>
                    <select name="category" class="form-select" required>
                        <?php if (!empty($kategoriList)): ?>
                            <?php foreach ($kategoriList as $k): ?>
                                <option value="<?= esc($k['nama_kategori']) ?>" <?= $post['category'] === $k['nama_kategori'] ? 'selected' : '' ?>>
                                    <?= esc($k['nama_kategori']) ?>
                                </option>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <option value="Berita" <?= $post['category'] === 'Berita' ? 'selected' : '' ?>>Berita</option>
                            <option value="Pengumuman" <?= $post['category'] === 'Pengumuman' ? 'selected' : '' ?>>Pengumuman</option>
                        <?php endif; ?>
                    </select>
                </div>
            </div>

            <!-- TEXT EDITOR LENGKAP -->
            <div class="mb-3">
                <label class="form-label">Isi Konten (Text Editor):</label>
                <textarea name="content" class="text-editor form-control" required><?= $post['content'] ?></textarea>
            </div>

            <div class="row g-2 mb-3">
                <div class="col-md-4">
                    <label class="form-label">Status Penerbitan:</label>
                    <select name="status" class="form-select">
                        <option value="publish" <?= $post['status'] === 'publish' ? 'selected' : '' ?>>Terbit (Publish)</option>
                        <option value="draft" <?= $post['status'] === 'draft' ? 'selected' : '' ?>>Draf</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Tanggal Terbit:</label>
                    <input type="datetime-local" name="published_at" class="form-control" value="<?= date('Y-m-d\TH:i', strtotime($post['published_at'])) ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Ganti Foto Utama (Opsional):</label>
                    <input type="file" name="image" class="form-control" accept="image/*">
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="<?= base_url('admin/berita') ?>" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-success fw-bold px-4"><i class="bi bi-save me-1"></i> Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>
