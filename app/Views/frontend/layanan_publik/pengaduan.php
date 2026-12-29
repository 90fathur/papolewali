<?= $this->extend('layouts/frontend') ?>

<?= $this->section('content') ?>
<div class="py-4 bg-light border-bottom">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1 small">
                <li class="breadcrumb-item"><a href="<?= base_url('/') ?>" class="text-success text-decoration-none">Beranda</a></li>
                <li class="breadcrumb-item">Layanan Publik & Dumas</li>
                <li class="breadcrumb-item active" aria-current="page">Pengaduan Masyarakat</li>
            </ol>
        </nav>
        <h2 class="fw-bold text-success font-serif mb-0">Saluran Pengaduan Masyarakat (SIWAS MARI)</h2>
    </div>
</div>

<div class="container py-5">
    <div class="row g-4">
        <!-- Formulir Pengaduan Internal -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm p-4 h-100" style="border-radius: 12px;">
                <div class="d-flex align-items-center justify-content-between mb-3 border-bottom pb-2">
                    <h5 class="fw-bold text-danger mb-0"><i class="bi bi-shield-exclamation me-2"></i> Form Pengaduan Whistleblower</h5>
                    <a href="https://siwas.mahkamahagung.go.id" target="_blank" class="btn btn-outline-danger btn-xs">Portal SIWAS MARI &raquo;</a>
                </div>
                <p class="small text-muted">Lembaga menjamin kerahasiaan identitas Anda (Whistleblowing System). Laporkan segala indikasi pungli, suap, gratifikasi, atau pelanggaran kode etik.</p>

                <form action="<?= base_url('layanan-publik/kirim-pengaduan') ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="mb-2">
                        <label class="form-label small fw-bold">Inisial / Samaran Pelapor:</label>
                        <input type="text" name="inisial_pelapor" class="form-control form-control-sm" required placeholder="Contoh: Pelapor MA atau Warga Polman">
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-bold">Jenis Dugaan Pelanggaran:</label>
                        <select name="jenis_pelanggaran" class="form-select form-select-sm" required>
                            <option value="Pelayanan Publik & Kedisiplinan">Pelayanan Publik & Kedisiplinan Petugas</option>
                            <option value="Dugaan Pungli / Gratifikasi">Dugaan Pungutan Liar / Gratifikasi / Calo</option>
                            <option value="Etika & Perilaku Aparatur">Pelanggaran Kode Etik / Perilaku Hakim & Pegawai</option>
                            <option value="Keterlambatan Pelayanan">Keterlambatan Penanganan Administrasi Perkara</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Uraian / Kronologi Dugaan Pelanggaran:</label>
                        <textarea name="deskripsi" class="form-control form-control-sm" rows="4" required placeholder="Jelaskan waktu, tempat, dan oknum terkait secara rinci..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-danger w-100 fw-bold py-2">
                        <i class="bi bi-send me-1"></i> Kirim Laporan Pengaduan
                    </button>
                </form>
            </div>
        </div>

        <!-- Rekapitulasi & Hukuman Disiplin (SK Dirjen Badilag Kriteria 4.2 & 4.3) -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm p-4 h-100" style="border-radius: 12px;">
                <h5 class="fw-bold text-dark mb-3"><i class="bi bi-journal-text text-warning me-2"></i> Rekapitulasi Pengaduan & Hukuman Disiplin</h5>
                <p class="small text-muted">Berdasarkan SK KMA 2-144/2022, laporan penanganan pengaduan dan hukuman disiplin dipublikasikan secara transparan.</p>

                <div class="table-responsive">
                    <table class="table table-sm table-hover align-middle" style="font-size: 0.78rem;">
                        <thead class="table-light">
                            <tr>
                                <th>No. Tiket</th>
                                <th>Inisial</th>
                                <th>Jenis</th>
                                <th>Status / Tindak Lanjut</th>
                                <th>Hukuman Disiplin</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($rekapitulasi as $r): ?>
                                <tr>
                                    <td class="fw-bold text-danger"><?= esc($r['nomor_tiket']) ?></td>
                                    <td><?= esc($r['inisial_pelapor']) ?></td>
                                    <td class="small"><?= esc($r['jenis_pelanggaran']) ?></td>
                                    <td><span class="badge bg-secondary"><?= esc($r['status']) ?></span></td>
                                    <td class="small text-danger fw-semibold"><?= esc($r['hukuman_disiplin'] ?: '-') ?></td>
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
