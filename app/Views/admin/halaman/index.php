<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h5 class="fw-bold mb-0 text-dark" style="font-size: 13.5px;"><i class="bi bi-file-earmark-richtext text-success me-1"></i> Kelola Halaman Menu Dinamis</h5>
        <small class="text-muted" style="font-size: 11px;">Edit konten &amp; lampiran PDF/Gambar untuk seluruh halaman menu depan menggunakan Rich Text Editor (Summernote)</small>
    </div>
    <span class="badge bg-success py-1 px-2"><?= (int) $totalPages ?> Halaman Tersedia</span>
</div>

<!-- Peta Kontrol Modul Menu Dinamis Lainnya -->
<div class="card mb-3">
    <div class="card-header">
        <span><i class="bi bi-grid-fill text-warning me-1"></i> Pintasan Modul Menu Berbasis Data (Sudah Dinamis)</span>
    </div>
    <div class="card-body py-2">
        <div class="d-flex flex-wrap gap-1">
            <a href="<?= base_url('admin/pengaturan') ?>" class="btn btn-xs btn-outline-success"><i class="bi bi-sliders me-1"></i> Logo, Alamat, Maps, Kontak &amp; Tautan</a>
            <a href="<?= base_url('admin/pengaturan#struktur-organisasi') ?>" class="btn btn-xs btn-outline-success"><i class="bi bi-diagram-3 me-1"></i> Bagan Struktur Organisasi</a>
            <a href="<?= base_url('admin/pegawai') ?>" class="btn btn-xs btn-outline-success"><i class="bi bi-people me-1"></i> Pimpinan &amp; Aparatur</a>
            <a href="<?= base_url('admin/jadwal-sidang') ?>" class="btn btn-xs btn-outline-primary"><i class="bi bi-calendar-check me-1"></i> Jadwal Sidang</a>
            <a href="<?= base_url('admin/panggilan-ghaib') ?>" class="btn btn-xs btn-outline-primary"><i class="bi bi-megaphone me-1"></i> Panggilan Ghaib</a>
            <a href="<?= base_url('admin/statistik-perkara') ?>" class="btn btn-xs btn-outline-primary"><i class="bi bi-bar-chart-line me-1"></i> Statistik Perkara</a>
            <a href="<?= base_url('admin/sakip') ?>" class="btn btn-xs btn-outline-secondary"><i class="bi bi-file-earmark-bar-graph me-1"></i> SAKIP, Keuangan, PBJ, Laptah</a>
            <a href="<?= base_url('admin/lhkpn') ?>" class="btn btn-xs btn-outline-secondary"><i class="bi bi-person-badge me-1"></i> LHKPN &amp; LHKASN</a>
            <a href="<?= base_url('admin/inovasi') ?>" class="btn btn-xs btn-outline-warning"><i class="bi bi-lightbulb me-1"></i> Inovasi Satker</a>
            <a href="<?= base_url('admin/berita') ?>" class="btn btn-xs btn-outline-dark"><i class="bi bi-newspaper me-1"></i> Berita &amp; Pengumuman</a>
            <a href="<?= base_url('admin/slider') ?>" class="btn btn-xs btn-outline-dark"><i class="bi bi-images me-1"></i> Banner Slider</a>
            <a href="<?= base_url('admin/ppid') ?>" class="btn btn-xs btn-outline-info"><i class="bi bi-info-circle me-1"></i> PPID</a>
            <a href="<?= base_url('admin/pengaduan') ?>" class="btn btn-xs btn-outline-danger"><i class="bi bi-shield-exclamation me-1"></i> Pengaduan</a>
        </div>
    </div>
</div>

<!-- Daftar Halaman Menu Statis -> Dinamis -->
<?php foreach ($grouped as $groupName => $items): ?>
    <div class="card mb-3">
        <div class="card-header">
            <span><i class="bi bi-folder2-open text-success me-1"></i> Menu: <?= esc($groupName) ?></span>
            <span class="badge bg-light text-dark border"><?= count($items) ?> Halaman</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Nama Halaman</th>
                            <th>Deskripsi</th>
                            <th style="width: 120px;" class="text-center">Status Konten</th>
                            <th style="width: 95px;" class="text-center">Lampiran</th>
                            <th style="width: 140px;" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($items as $item): ?>
                            <tr>
                                <td class="fw-bold text-dark">
                                    <?= esc($item['label']) ?>
                                    <div class="text-muted fw-normal" style="font-size: 10px;">/<?= esc($item['url']) ?></div>
                                </td>
                                <td class="text-muted small"><?= esc($item['desc']) ?></td>
                                <td class="text-center">
                                    <?php if ($item['is_custom']): ?>
                                        <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i> Kustom Dinamis</span>
                                    <?php else: ?>
                                        <span class="badge bg-light text-secondary border">Bawaan Sistem</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <?php if ($item['has_lampiran']): ?>
                                        <a href="<?= base_url(esc($item['lampiran'])) ?>" target="_blank" class="badge bg-danger text-decoration-none">
                                            <i class="bi bi-paperclip"></i> Ada File
                                        </a>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-1">
                                        <a href="<?= base_url('admin/halaman/edit/' . $item['slug']) ?>" class="btn btn-xs btn-primary">
                                            <i class="bi bi-pencil-square me-1"></i> Edit
                                        </a>
                                        <a href="<?= base_url($item['url']) ?>" target="_blank" class="btn btn-xs btn-outline-success" title="Lihat halaman depan">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
<?php endforeach; ?>

<?= $this->endSection() ?>
