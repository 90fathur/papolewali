<?= $this->extend('layouts/frontend') ?>

<?= $this->section('content') ?>
<div class="py-4 bg-light border-bottom">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1 small">
                <li class="breadcrumb-item"><a href="<?= base_url('/') ?>" class="text-success text-decoration-none">Beranda</a></li>
                <li class="breadcrumb-item">Transparansi</li>
                <li class="breadcrumb-item active" aria-current="page">Dokumen SAKIP</li>
            </ol>
        </nav>
        <h2 class="fw-bold text-success font-serif mb-0">Sistem Akuntabilitas Kinerja Instansi Pemerintah (SAKIP)</h2>
    </div>
</div>

<div class="container py-5">
    <?php
    $renderSakipBtn = static function (array $d): string {
        $raw = trim((string) ($d['file_url'] ?? ''));
        $url = '';
        if ($raw !== '') {
            if (preg_match('/^https?:\/\//i', $raw)) {
                $url = $raw;
            } elseif (is_file(FCPATH . $raw)) {
                $url = base_url($raw);
            } elseif (is_file(FCPATH . 'uploads/dokumen/' . $raw)) {
                $url = base_url('uploads/dokumen/' . $raw);
            }
        }
        if ($url !== '') {
            return '<a href="' . esc($url, 'attr') . '" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-success"><i class="bi bi-download me-1"></i> Unduh PDF</a>';
        }
        return '<span class="badge bg-light text-muted border">Belum ada file</span>';
    };
    ?>
    <p class="text-muted small mb-4">Pengadilan Agama Polewali menyajikan dokumen perencanaan, perjanjian kinerja, dan laporan akuntabilitas secara berkala dan lengkap 5 tahun terakhir sesuai standar SK Dirjen Badilag Kriteria 3.6 - 3.11.</p>

    <div class="card border-0 shadow-sm p-4 mb-4" style="border-radius: 12px;">
        <ul class="nav nav-tabs mb-4" id="sakipTabs" role="tablist" style="font-size: 0.88rem;">
            <li class="nav-item"><button class="nav-link active fw-bold text-success" data-bs-toggle="tab" data-bs-target="#tab-renstra" type="button">Renstra (5 Tahun)</button></li>
            <li class="nav-item"><button class="nav-link fw-bold text-success" data-bs-toggle="tab" data-bs-target="#tab-rkt" type="button">RKT</button></li>
            <li class="nav-item"><button class="nav-link fw-bold text-success" data-bs-toggle="tab" data-bs-target="#tab-aksi" type="button">Rencana Aksi</button></li>
            <li class="nav-item"><button class="nav-link fw-bold text-success" data-bs-toggle="tab" data-bs-target="#tab-pk" type="button">Perjanjian Kinerja (PK)</button></li>
            <li class="nav-item"><button class="nav-link fw-bold text-success" data-bs-toggle="tab" data-bs-target="#tab-iku" type="button">IKU & Reviu IKU</button></li>
            <li class="nav-item"><button class="nav-link fw-bold text-success" data-bs-toggle="tab" data-bs-target="#tab-lkjip" type="button">LKjIP (5 Tahun)</button></li>
        </ul>

        <div class="tab-content" id="sakipTabsContent">
            <!-- Renstra -->
            <div class="tab-pane fade show active" id="tab-renstra">
                <div class="table-responsive">
                    <table class="table table-hover align-middle small">
                        <thead class="table-light"><tr><th>Judul Dokumen</th><th>Tahun Periode</th><th>Aksi Unduh</th></tr></thead>
                        <tbody>
                            <?php foreach ($renstra as $d): ?>
                                <tr>
                                    <td class="fw-semibold text-dark"><i class="bi bi-file-earmark-pdf text-danger me-2"></i> <?= esc($d['judul']) ?></td>
                                    <td><span class="badge bg-secondary"><?= esc($d['tahun']) ?></span></td>
                                    <td><?= $renderSakipBtn($d) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- RKT -->
            <div class="tab-pane fade" id="tab-rkt">
                <div class="table-responsive">
                    <table class="table table-hover align-middle small">
                        <thead class="table-light"><tr><th>Judul Dokumen</th><th>Tahun</th><th>Aksi Unduh</th></tr></thead>
                        <tbody>
                            <?php foreach ($rkt as $d): ?>
                                <tr>
                                    <td class="fw-semibold text-dark"><i class="bi bi-file-earmark-pdf text-danger me-2"></i> <?= esc($d['judul']) ?></td>
                                    <td><span class="badge bg-secondary"><?= esc($d['tahun']) ?></span></td>
                                    <td><?= $renderSakipBtn($d) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Rencana Aksi -->
            <div class="tab-pane fade" id="tab-aksi">
                <div class="table-responsive">
                    <table class="table table-hover align-middle small">
                        <thead class="table-light"><tr><th>Judul Dokumen</th><th>Tahun</th><th>Aksi Unduh</th></tr></thead>
                        <tbody>
                            <?php foreach ($rencanaAksi as $d): ?>
                                <tr>
                                    <td class="fw-semibold text-dark"><i class="bi bi-file-earmark-pdf text-danger me-2"></i> <?= esc($d['judul']) ?></td>
                                    <td><span class="badge bg-secondary"><?= esc($d['tahun']) ?></span></td>
                                    <td><?= $renderSakipBtn($d) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- PK -->
            <div class="tab-pane fade" id="tab-pk">
                <div class="table-responsive">
                    <table class="table table-hover align-middle small">
                        <thead class="table-light"><tr><th>Judul Dokumen</th><th>Tahun</th><th>Aksi Unduh</th></tr></thead>
                        <tbody>
                            <?php foreach ($pk as $d): ?>
                                <tr>
                                    <td class="fw-semibold text-dark"><i class="bi bi-file-earmark-pdf text-danger me-2"></i> <?= esc($d['judul']) ?></td>
                                    <td><span class="badge bg-secondary"><?= esc($d['tahun']) ?></span></td>
                                    <td><?= $renderSakipBtn($d) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- IKU -->
            <div class="tab-pane fade" id="tab-iku">
                <div class="table-responsive">
                    <table class="table table-hover align-middle small">
                        <thead class="table-light"><tr><th>Judul Dokumen</th><th>Tahun</th><th>Aksi Unduh</th></tr></thead>
                        <tbody>
                            <?php foreach ($iku as $d): ?>
                                <tr>
                                    <td class="fw-semibold text-dark"><i class="bi bi-file-earmark-pdf text-danger me-2"></i> <?= esc($d['judul']) ?></td>
                                    <td><span class="badge bg-secondary"><?= esc($d['tahun']) ?></span></td>
                                    <td><?= $renderSakipBtn($d) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- LKjIP -->
            <div class="tab-pane fade" id="tab-lkjip">
                <div class="table-responsive">
                    <table class="table table-hover align-middle small">
                        <thead class="table-light"><tr><th>Judul Dokumen</th><th>Tahun</th><th>Aksi Unduh</th></tr></thead>
                        <tbody>
                            <?php foreach ($lkjip as $d): ?>
                                <tr>
                                    <td class="fw-semibold text-dark"><i class="bi bi-file-earmark-pdf text-danger me-2"></i> <?= esc($d['judul']) ?></td>
                                    <td><span class="badge bg-secondary"><?= esc($d['tahun']) ?></span></td>
                                    <td><?= $renderSakipBtn($d) ?></td>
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
