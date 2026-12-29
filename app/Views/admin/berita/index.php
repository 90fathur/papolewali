<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h5 class="fw-bold mb-0 text-dark" style="font-size: 13.5px;"><i class="bi bi-newspaper text-success me-1"></i> Manajemen Berita & Publikasi</h5>
        <small class="text-muted" style="font-size: 11px;">Kelola berita peradilan, pengumuman, dan artikel hukum (Teks Editor Lengkap)</small>
    </div>
    <a href="<?= base_url('admin/berita/create') ?>" class="btn btn-success btn-sm">
        <i class="bi bi-plus-lg me-1"></i> Tulis Berita / Artikel Baru
    </a>
</div>

<div class="card">
    <div class="card-header">
        <span>Daftar Konten Publikasi</span>
        <span class="badge bg-secondary"><?= count($posts) ?> Total</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th style="width: 40px;">No</th>
                        <th>Judul Konten</th>
                        <th>Kategori</th>
                        <th>Status</th>
                        <th>Dilihat</th>
                        <th>Tanggal Terbit</th>
                        <th style="width: 110px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($posts)): ?>
                        <?php foreach ($posts as $idx => $p): ?>
                            <tr>
                                <td><?= $idx + 1 ?></td>
                                <td>
                                    <strong class="text-dark d-block"><?= esc($p['title']) ?></strong>
                                    <small class="text-muted">Slug: <?= esc($p['slug']) ?></small>
                                </td>
                                <td><span class="badge bg-secondary"><?= esc($p['category']) ?></span></td>
                                <td>
                                    <span class="badge <?= $p['status'] === 'publish' ? 'bg-success' : 'bg-warning text-dark' ?>">
                                        <?= esc($p['status']) ?>
                                    </span>
                                </td>
                                <td><?= $p['views'] ?></td>
                                <td style="font-size: 10.5px;"><?= date('d/m/Y H:i', strtotime($p['published_at'])) ?></td>
                                <td>
                                    <a href="<?= base_url('admin/berita/edit/' . $p['id']) ?>" class="btn btn-xs btn-outline-primary" title="Edit dengan Text Editor"><i class="bi bi-pencil"></i></a>
                                    <a href="<?= base_url('berita/' . $p['slug']) ?>" target="_blank" class="btn btn-xs btn-outline-secondary" title="Lihat"><i class="bi bi-eye"></i></a>
                                    <a href="<?= base_url('admin/berita/delete/' . $p['id']) ?>" class="btn btn-xs btn-outline-danger" onclick="return confirm('Hapus konten ini?');" title="Hapus"><i class="bi bi-trash"></i></a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="7" class="text-center py-4 text-muted">Belum ada konten berita.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
