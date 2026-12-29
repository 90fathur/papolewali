<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<!-- PAGE HEADER -->
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h5 class="fw-bold mb-0 text-dark" style="font-size: 13.5px;"><i class="bi bi-speedometer2 text-success me-1"></i> Dashboard Ringkasan Eksekutif</h5>
        <small class="text-muted" style="font-size: 11px;">Status operasional dan pemantauan website Pengadilan Agama Polewali Kelas I B</small>
    </div>
    <div>
        <span class="badge bg-success-subtle text-success border border-success" style="font-size: 10px;">
            <i class="bi bi-check-circle-fill me-1"></i> SINOVA 2026 Compliant
        </span>
    </div>
</div>

<!-- 1. METRICS OVERVIEW CARDS (FONT KECIL & COMPACT) -->
<div class="row g-2 mb-3">
    <!-- Total Berita -->
    <div class="col-xl-3 col-sm-6">
        <div class="card h-100 border-start border-4 border-success">
            <div class="card-body p-2 d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted text-uppercase fw-bold" style="font-size: 9.5px;">Total Publikasi</span>
                    <h5 class="fw-bold text-dark my-1" style="font-size: 16px;"><?= $totalPosts ?></h5>
                    <small class="text-success" style="font-size: 10px;"><i class="bi bi-arrow-up"></i> Berita & Artikel</small>
                </div>
                <div class="p-2 bg-success bg-opacity-10 rounded text-success fs-5">
                    <i class="bi bi-newspaper"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Jadwal Sidang Hari Ini -->
    <div class="col-xl-3 col-sm-6">
        <div class="card h-100 border-start border-4 border-primary">
            <div class="card-body p-2 d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted text-uppercase fw-bold" style="font-size: 9.5px;">Sidang Hari Ini</span>
                    <h5 class="fw-bold text-primary my-1" style="font-size: 16px;"><?= $totalJadwalHariIni ?></h5>
                    <small class="text-muted" style="font-size: 10px;">Perkara Sidang</small>
                </div>
                <div class="p-2 bg-primary bg-opacity-10 rounded text-primary fs-5">
                    <i class="bi bi-calendar3"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Panggilan Ghaib Aktif -->
    <div class="col-xl-3 col-sm-6">
        <div class="card h-100 border-start border-4 border-danger">
            <div class="card-body p-2 d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted text-uppercase fw-bold" style="font-size: 9.5px;">Panggilan Ghaib</span>
                    <h5 class="fw-bold text-danger my-1" style="font-size: 16px;"><?= $totalGhaibAktif ?></h5>
                    <small class="text-muted" style="font-size: 10px;">Relaas Aktif</small>
                </div>
                <div class="p-2 bg-danger bg-opacity-10 rounded text-danger fs-5">
                    <i class="bi bi-megaphone"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Dokumen SAKIP -->
    <div class="col-xl-3 col-sm-6">
        <div class="card h-100 border-start border-4 border-warning">
            <div class="card-body p-2 d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted text-uppercase fw-bold" style="font-size: 9.5px;">Dokumen SAKIP</span>
                    <h5 class="fw-bold text-dark my-1" style="font-size: 16px;"><?= $totalDokumenSakip ?></h5>
                    <small class="text-muted" style="font-size: 10px;">Renstra, RKT, DIPA</small>
                </div>
                <div class="p-2 bg-warning bg-opacity-10 rounded text-warning fs-5">
                    <i class="bi bi-file-earmark-bar-graph"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 2. SECTION RINGKASAN LAYANAN PUBLIK & STATISTIK PENGUNJUNG -->
<div class="row g-2 mb-3">
    <!-- Permohonan PPID & Dumas SIWAS -->
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header">
                <span><i class="bi bi-chat-left-dots text-success me-1"></i> Layanan Informasi PPID & Pengaduan SIWAS</span>
                <span class="badge bg-light text-dark border">Rekap 2026</span>
            </div>
            <div class="card-body p-2">
                <div class="row g-2 text-center">
                    <div class="col-6">
                        <div class="p-2 bg-light rounded border">
                            <span class="text-muted d-block" style="font-size: 10.5px;">Permohonan PPID</span>
                            <h5 class="fw-bold text-success my-1"><?= $totalPpid ?></h5>
                            <a href="<?= base_url('admin/ppid') ?>" class="btn btn-xs btn-outline-success">Kelola PPID</a>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-2 bg-light rounded border">
                            <span class="text-muted d-block" style="font-size: 10.5px;">Pengaduan (SIWAS)</span>
                            <h5 class="fw-bold text-danger my-1"><?= $totalPengaduan ?></h5>
                            <a href="<?= base_url('admin/pengaduan') ?>" class="btn btn-xs btn-outline-danger">Kelola Pengaduan</a>
                        </div>
                    </div>
                </div>

                <div class="mt-2 p-2 bg-light rounded border d-flex justify-content-between align-items-center" style="font-size: 11px;">
                    <span><i class="bi bi-award-fill text-warning me-1"></i> Rata-rata SKM: <strong><?= number_format($avgSkm['rata_rata'] ?? 3.92, 2) ?>/4.00</strong></span>
                    <span><i class="bi bi-shield-check text-primary me-1"></i> SPAK: <strong><?= number_format($avgSpak['rata_rata'] ?? 3.96, 2) ?>/4.00</strong></span>
                    <a href="<?= base_url('admin/survei') ?>" class="text-decoration-none text-success fw-bold">Detail &raquo;</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistik Trafik Pengunjung Website -->
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header">
                <span><i class="bi bi-graph-up text-primary me-1"></i> Statistik Pengunjung Website (Kriteria 5.1 SK 2026)</span>
                <span class="badge bg-success">Online: <?= $visitorStats['online'] ?? 5 ?></span>
            </div>
            <div class="card-body p-2">
                <div class="row g-2 text-center">
                    <div class="col-3">
                        <div class="p-2 bg-light rounded border">
                            <span class="text-muted d-block" style="font-size: 10px;">Hari Ini</span>
                            <h6 class="fw-bold text-dark mb-0"><?= number_format($visitorStats['today']) ?></h6>
                        </div>
                    </div>
                    <div class="col-3">
                        <div class="p-2 bg-light rounded border">
                            <span class="text-muted d-block" style="font-size: 10px;">Kemarin</span>
                            <h6 class="fw-bold text-dark mb-0"><?= number_format($visitorStats['yesterday']) ?></h6>
                        </div>
                    </div>
                    <div class="col-3">
                        <div class="p-2 bg-light rounded border">
                            <span class="text-muted d-block" style="font-size: 10px;">Bulan Ini</span>
                            <h6 class="fw-bold text-dark mb-0"><?= number_format($visitorStats['month']) ?></h6>
                        </div>
                    </div>
                    <div class="col-3">
                        <div class="p-2 bg-light rounded border">
                            <span class="text-muted d-block" style="font-size: 10px;">Total</span>
                            <h6 class="fw-bold text-success mb-0"><?= number_format($visitorStats['total']) ?></h6>
                        </div>
                    </div>
                </div>
                <div class="mt-2 text-muted" style="font-size: 10.5px;">
                    <i class="bi bi-shield-lock me-1 text-success"></i> Sistem monitoring uptime dan access log aktif untuk audit forensik TI.
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 3. TABEL POSTINGAN TERBARU & JADWAL TERKINI -->
<div class="row g-2">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header">
                <span><i class="bi bi-newspaper text-success me-1"></i> Artikel & Berita Terakhir</span>
                <a href="<?= base_url('admin/berita/create') ?>" class="btn btn-success btn-xs">
                    <i class="bi bi-plus-circle me-1"></i> Tulis Baru
                </a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Judul Artikel</th>
                                <th>Kategori</th>
                                <th>Tanggal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recentPosts as $p): ?>
                                <tr>
                                    <td class="fw-semibold text-dark"><?= character_limiter(esc($p['title']), 45) ?></td>
                                    <td><span class="badge bg-secondary"><?= esc($p['category']) ?></span></td>
                                    <td class="text-muted" style="font-size: 10.5px;"><?= date('d/m/Y', strtotime($p['published_at'])) ?></td>
                                    <td>
                                        <a href="<?= base_url('admin/berita/edit/' . $p['id']) ?>" class="btn btn-xs btn-outline-primary" title="Edit"><i class="bi bi-pencil"></i></a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card">
            <div class="card-header">
                <span><i class="bi bi-calendar-event text-primary me-1"></i> Sidang Terjadwal</span>
                <a href="<?= base_url('admin/jadwal-sidang') ?>" class="btn btn-outline-secondary btn-xs">Lihat Semua</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>No. Perkara</th>
                                <th>Ruang</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recentJadwal as $j): ?>
                                <tr>
                                    <td class="fw-bold text-primary" style="font-size: 11px;"><?= esc($j['nomor_perkara']) ?></td>
                                    <td style="font-size: 10.5px;"><?= esc($j['ruang_sidang']) ?></td>
                                    <td>
                                        <span class="badge <?= $j['status'] === 'Sedang Sidang' ? 'bg-danger' : ($j['status'] === 'Selesai' ? 'bg-success' : 'bg-warning text-dark') ?>">
                                            <?= esc($j['status']) ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
