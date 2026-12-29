<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h5 class="fw-bold mb-0 text-dark" style="font-size: 13.5px;"><i class="bi bi-tags text-success me-1"></i> Manajemen Kategori Berita Dinamis</h5>
        <small class="text-muted" style="font-size: 11px;">Tambah, edit, dan atur kategori berita dan publikasi secara fleksibel</small>
    </div>
    <div class="d-flex gap-2">
        <button class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambahKategori">
            <i class="bi bi-plus-lg me-1"></i> Tambah Kategori Baru
        </button>
        <a href="<?= base_url('admin/berita') ?>" class="btn btn-outline-secondary btn-xs">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Berita
        </a>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <span>Daftar Kategori Berita Dinamis</span>
        <span class="badge bg-secondary"><?= count($kategoriList) ?> Kategori</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th style="width: 40px;">No</th>
                        <th>Nama Kategori</th>
                        <th>Slug URL</th>
                        <th>Deskripsi</th>
                        <th>Pratinjau Badge</th>
                        <th>Jumlah Artikel</th>
                        <th style="width: 90px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($kategoriList)): ?>
                        <?php foreach ($kategoriList as $idx => $k): ?>
                            <tr>
                                <td><?= $idx + 1 ?></td>
                                <td class="fw-bold text-dark"><?= esc($k['nama_kategori']) ?></td>
                                <td><code><?= esc($k['slug']) ?></code></td>
                                <td class="small text-muted"><?= esc($k['deskripsi'] ?: '-') ?></td>
                                <td>
                                    <span class="badge bg-<?= esc($k['warna_badge']) ?>">
                                        <?= esc($k['nama_kategori']) ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border">
                                        <?= $counts[$k['nama_kategori']] ?? 0 ?> Artikel
                                    </span>
                                </td>
                                <td>
                                    <button class="btn btn-xs btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalEditKategori<?= $k['id'] ?>" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <a href="<?= base_url('admin/kategori/delete/' . $k['id']) ?>" class="btn btn-xs btn-outline-danger" onclick="return confirm('Hapus kategori ini?');" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>

                            <!-- Modal Edit Kategori -->
                            <div class="modal fade" id="modalEditKategori<?= $k['id'] ?>" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <form action="<?= base_url('admin/kategori/update/' . $k['id']) ?>" method="post">
                                            <?= csrf_field() ?>
                                            <div class="modal-header py-2">
                                                <h6 class="modal-title fw-bold" style="font-size: 12.5px;">Edit Kategori: <?= esc($k['nama_kategori']) ?></h6>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="mb-2">
                                                    <label class="form-label">Nama Kategori:</label>
                                                    <input type="text" name="nama_kategori" class="form-control" required value="<?= esc($k['nama_kategori']) ?>">
                                                </div>
                                                <div class="mb-2">
                                                    <label class="form-label">Deskripsi Singkat:</label>
                                                    <input type="text" name="deskripsi" class="form-control" value="<?= esc($k['deskripsi']) ?>">
                                                </div>
                                                <div class="mb-2">
                                                    <label class="form-label">Warna Badge:</label>
                                                    <select name="warna_badge" class="form-select">
                                                        <option value="success" <?= $k['warna_badge'] === 'success' ? 'selected' : '' ?>>Hijau (Success)</option>
                                                        <option value="primary" <?= $k['warna_badge'] === 'primary' ? 'selected' : '' ?>>Biru (Primary)</option>
                                                        <option value="warning" <?= $k['warna_badge'] === 'warning' ? 'selected' : '' ?>>Kuning (Warning)</option>
                                                        <option value="info" <?= $k['warna_badge'] === 'info' ? 'selected' : '' ?>>Biru Muda (Info)</option>
                                                        <option value="danger" <?= $k['warna_badge'] === 'danger' ? 'selected' : '' ?>>Merah (Danger)</option>
                                                        <option value="secondary" <?= $k['warna_badge'] === 'secondary' ? 'selected' : '' ?>>Abu-abu (Secondary)</option>
                                                        <option value="dark" <?= $k['warna_badge'] === 'dark' ? 'selected' : '' ?>>Hitam (Dark)</option>
                                                    </select>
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
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah Kategori -->
<div class="modal fade" id="modalTambahKategori" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="<?= base_url('admin/kategori/store') ?>" method="post">
                <?= csrf_field() ?>
                <div class="modal-header py-2">
                    <h6 class="modal-title fw-bold" style="font-size: 12.5px;">Tambah Kategori Berita Baru</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-2">
                        <label class="form-label">Nama Kategori:</label>
                        <input type="text" name="nama_kategori" class="form-control" required placeholder="Contoh: Siaran Pers, Berita Utama, Zona Integritas">
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Deskripsi Singkat:</label>
                        <input type="text" name="deskripsi" class="form-control" placeholder="Keterangan singkat peruntukan kategori...">
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Warna Badge:</label>
                        <select name="warna_badge" class="form-select">
                            <option value="success" selected>Hijau (Success)</option>
                            <option value="primary">Biru (Primary)</option>
                            <option value="warning">Kuning (Warning)</option>
                            <option value="info">Biru Muda (Info)</option>
                            <option value="danger">Merah (Danger)</option>
                            <option value="secondary">Abu-abu (Secondary)</option>
                            <option value="dark">Hitam (Dark)</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer py-2">
                    <button type="button" class="btn btn-secondary btn-xs" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success btn-xs"><i class="bi bi-save me-1"></i> Simpan Kategori</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
