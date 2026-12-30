<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h5 class="fw-bold mb-0 text-dark" style="font-size: 13.5px;"><i class="bi bi-bar-chart-line-fill text-success me-1"></i> Statistik Keadaan Perkara Bulanan</h5>
        <small class="text-muted" style="font-size: 11px;">Data ini otomatis tampil pada grafik Beranda &amp; halaman Statistik Perkara (SK Dirjen Badilag Kriteria 2.3)</small>
    </div>
    <div class="d-flex align-items-center gap-2">
        <form action="<?= base_url('admin/statistik-perkara') ?>" method="get" class="d-flex align-items-center gap-1">
            <label class="form-label mb-0 text-muted" style="font-size: 11px;">Tahun:</label>
            <select name="tahun" class="form-select form-select-sm" style="width: 90px; font-size: 11.5px;" onchange="this.form.submit()">
                <?php foreach ($tahunList as $t): ?>
                    <option value="<?= (int) $t ?>" <?= (int) $t === (int) $tahun ? 'selected' : '' ?>><?= (int) $t ?></option>
                <?php endforeach; ?>
            </select>
        </form>
        <a href="<?= base_url('layanan/statistik-perkara?tahun=' . (int) $tahun) ?>" target="_blank" class="btn btn-outline-success btn-sm">
            <i class="bi bi-box-arrow-up-right me-1"></i> Lihat Grafik Publik
        </a>
        <button type="button" class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambahStatistik">
            <i class="bi bi-plus-circle me-1"></i> Tambah Bulan
        </button>
    </div>
</div>

<!-- Ringkasan Cepat -->
<div class="row g-2 mb-3">
    <div class="col-6 col-md-3">
        <div class="card border-start border-4 border-primary">
            <div class="card-body py-2 px-3">
                <div class="text-muted" style="font-size: 10.5px;">Total Perkara Masuk (<?= esc($ringkasan['rentang_bulan']) ?>)</div>
                <div class="fw-bold text-primary" style="font-size: 18px;"><?= number_format((int) $ringkasan['total_masuk']) ?></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-start border-4 border-success">
            <div class="card-body py-2 px-3">
                <div class="text-muted" style="font-size: 10.5px;">Total Perkara Putus (<?= esc($ringkasan['rentang_bulan']) ?>)</div>
                <div class="fw-bold text-success" style="font-size: 18px;"><?= number_format((int) $ringkasan['total_putus']) ?></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-start border-4 border-danger">
            <div class="card-body py-2 px-3">
                <div class="text-muted" style="font-size: 10.5px;">Sisa Perkara Terakhir</div>
                <div class="fw-bold text-danger" style="font-size: 18px;"><?= number_format((int) $ringkasan['sisa_akhir']) ?></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-start border-4 border-warning">
            <div class="card-body py-2 px-3">
                <div class="text-muted" style="font-size: 10.5px;">Rasio Penyelesaian Total</div>
                <div class="fw-bold text-dark" style="font-size: 18px;"><?= number_format((float) $ringkasan['rasio_total'], 2) ?>%</div>
            </div>
        </div>
    </div>
</div>

<!-- Pratinjau Grafik Live -->
<div class="card mb-3">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-graph-up me-1 text-success"></i> Pratinjau Grafik Tahun <?= (int) $tahun ?></span>
        <small class="text-muted" style="font-size: 10.5px;">Otomatis sinkron dengan grafik di Beranda &amp; halaman publik</small>
    </div>
    <div class="card-body py-2">
        <?php if (!empty($statistik)): ?>
            <div style="height: 230px; position: relative;">
                <canvas id="adminStatChart"></canvas>
            </div>
        <?php else: ?>
            <div class="text-center text-muted py-4 small">Belum ada data statistik untuk tahun <?= (int) $tahun ?>. Klik <strong>Tambah Bulan</strong> untuk mulai mengisi.</div>
        <?php endif; ?>
    </div>
</div>

<!-- Tabel Rekap -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>Rekapitulasi Statistik Perkara Tahun <?= (int) $tahun ?></span>
        <span class="badge bg-secondary"><?= count($statistik) ?> Bulan</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle text-center mb-0">
                <thead>
                    <tr>
                        <th class="text-start ps-3">Bulan</th>
                        <th>Sisa Bulan Lalu</th>
                        <th>Perkara Masuk</th>
                        <th>Perkara Putus</th>
                        <th>Sisa Akhir</th>
                        <th>Rasio Penyelesaian</th>
                        <th style="width: 90px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($statistik)): ?>
                        <?php foreach ($statistik as $s): ?>
                            <tr>
                                <td class="text-start ps-3 fw-bold text-dark"><?= esc($s['bulan']) ?> <?= (int) $s['tahun'] ?></td>
                                <td><?= (int) $s['sisa_lalu'] ?></td>
                                <td class="text-primary fw-bold"><?= (int) $s['masuk'] ?></td>
                                <td class="text-success fw-bold"><?= (int) $s['putus'] ?></td>
                                <td class="text-danger fw-bold"><?= (int) $s['sisa_sekarang'] ?></td>
                                <td><span class="badge bg-success"><?= number_format((float) $s['rasio_penyelesaian'], 2) ?>%</span></td>
                                <td>
                                    <div class="d-flex justify-content-center gap-1">
                                        <button type="button"
                                            class="btn btn-xs btn-outline-primary btn-edit-stat"
                                            title="Edit"
                                            data-id="<?= (int) $s['id'] ?>"
                                            data-tahun="<?= (int) $s['tahun'] ?>"
                                            data-bulan="<?= esc($s['bulan'], 'attr') ?>"
                                            data-sisa-lalu="<?= (int) $s['sisa_lalu'] ?>"
                                            data-masuk="<?= (int) $s['masuk'] ?>"
                                            data-putus="<?= (int) $s['putus'] ?>"
                                            data-sisa-sekarang="<?= (int) $s['sisa_sekarang'] ?>"
                                            data-rasio="<?= esc((string) $s['rasio_penyelesaian'], 'attr') ?>">
                                            <i class="bi bi-pencil-square"></i>
                                        </button>
                                        <a href="<?= base_url('admin/statistik-perkara/delete/' . $s['id']) ?>" class="btn btn-xs btn-outline-danger" title="Hapus" onclick="return confirm('Hapus data statistik bulan <?= esc($s['bulan'], 'js') ?> <?= (int) $s['tahun'] ?>?');"><i class="bi bi-trash"></i></a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="py-4 text-muted">Belum ada data statistik untuk tahun <?= (int) $tahun ?>.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="modalTambahStatistik" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="<?= base_url('admin/statistik-perkara/store') ?>" method="post">
                <?= csrf_field() ?>
                <div class="modal-header py-2">
                    <h6 class="modal-title fw-bold" style="font-size: 12.5px;"><i class="bi bi-plus-circle text-success me-1"></i> Tambah Statistik Bulanan</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-2 mb-2">
                        <div class="col-5">
                            <label class="form-label">Tahun:</label>
                            <input type="number" name="tahun" class="form-control" value="<?= (int) $tahun ?>" min="2000" max="2100" required>
                        </div>
                        <div class="col-7">
                            <label class="form-label">Bulan:</label>
                            <select name="bulan" class="form-select" required>
                                <?php foreach ($bulanList as $b): ?>
                                    <option value="<?= esc($b) ?>"><?= esc($b) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-4">
                            <label class="form-label">Sisa Bulan Lalu:</label>
                            <input type="number" name="sisa_lalu" id="addSisaLalu" class="form-control" min="0" value="0" required oninput="calcStat('add')">
                        </div>
                        <div class="col-4">
                            <label class="form-label">Perkara Masuk:</label>
                            <input type="number" name="masuk" id="addMasuk" class="form-control" min="0" value="0" required oninput="calcStat('add')">
                        </div>
                        <div class="col-4">
                            <label class="form-label">Perkara Putus:</label>
                            <input type="number" name="putus" id="addPutus" class="form-control" min="0" value="0" required oninput="calcStat('add')">
                        </div>
                    </div>
                    <div class="p-2 border rounded bg-light mb-2">
                        <div class="row g-2">
                            <div class="col-6">
                                <label class="form-label mb-1">Sisa Akhir (Otomatis):</label>
                                <input type="number" name="sisa_sekarang" id="addSisaSekarang" class="form-control form-control-sm" min="0" placeholder="Otomatis dihitung">
                            </div>
                            <div class="col-6">
                                <label class="form-label mb-1">Rasio Penyelesaian % (Otomatis):</label>
                                <input type="number" step="0.01" min="0" max="100" name="rasio_penyelesaian" id="addRasio" class="form-control form-control-sm" placeholder="Otomatis dihitung">
                            </div>
                        </div>
                        <small class="text-muted d-block mt-1" style="font-size: 10px;">Kosongkan untuk hitung otomatis: <code>Sisa = Sisa Lalu + Masuk - Putus</code>, <code>Rasio = Putus / (Sisa Lalu + Masuk) × 100%</code>.</small>
                    </div>
                </div>
                <div class="modal-footer py-2">
                    <button type="button" class="btn btn-secondary btn-xs" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success btn-xs"><i class="bi bi-save me-1"></i> Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit -->
<div class="modal fade" id="modalEditStatistik" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="formEditStatistik" action="" method="post">
                <?= csrf_field() ?>
                <div class="modal-header py-2">
                    <h6 class="modal-title fw-bold" style="font-size: 12.5px;"><i class="bi bi-pencil-square text-primary me-1"></i> Edit Statistik Bulanan</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-2 mb-2">
                        <div class="col-5">
                            <label class="form-label">Tahun:</label>
                            <input type="number" name="tahun" id="editTahun" class="form-control" min="2000" max="2100" required>
                        </div>
                        <div class="col-7">
                            <label class="form-label">Bulan:</label>
                            <select name="bulan" id="editBulan" class="form-select" required>
                                <?php foreach ($bulanList as $b): ?>
                                    <option value="<?= esc($b) ?>"><?= esc($b) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-4">
                            <label class="form-label">Sisa Bulan Lalu:</label>
                            <input type="number" name="sisa_lalu" id="editSisaLalu" class="form-control" min="0" required oninput="calcStat('edit')">
                        </div>
                        <div class="col-4">
                            <label class="form-label">Perkara Masuk:</label>
                            <input type="number" name="masuk" id="editMasuk" class="form-control" min="0" required oninput="calcStat('edit')">
                        </div>
                        <div class="col-4">
                            <label class="form-label">Perkara Putus:</label>
                            <input type="number" name="putus" id="editPutus" class="form-control" min="0" required oninput="calcStat('edit')">
                        </div>
                    </div>
                    <div class="p-2 border rounded bg-light mb-2">
                        <div class="row g-2">
                            <div class="col-6">
                                <label class="form-label mb-1">Sisa Akhir:</label>
                                <input type="number" name="sisa_sekarang" id="editSisaSekarang" class="form-control form-control-sm" min="0">
                            </div>
                            <div class="col-6">
                                <label class="form-label mb-1">Rasio Penyelesaian (%):</label>
                                <input type="number" step="0.01" min="0" max="100" name="rasio_penyelesaian" id="editRasio" class="form-control form-control-sm">
                            </div>
                        </div>
                        <small class="text-muted d-block mt-1" style="font-size: 10px;">Nilai otomatis terhitung ulang saat angka berubah, atau bisa diubah manual.</small>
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

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
function calcStat(prefix) {
    const sisaLalu = Math.max(0, parseInt(document.getElementById(prefix + 'SisaLalu').value || '0', 10));
    const masuk    = Math.max(0, parseInt(document.getElementById(prefix + 'Masuk').value || '0', 10));
    const putus    = Math.max(0, parseInt(document.getElementById(prefix + 'Putus').value || '0', 10));
    const sisa     = Math.max(0, sisaLalu + masuk - putus);
    const beban    = sisaLalu + masuk;
    const rasio    = beban > 0 ? ((putus / beban) * 100).toFixed(2) : '0.00';

    document.getElementById(prefix + 'SisaSekarang').value = sisa;
    document.getElementById(prefix + 'Rasio').value = rasio;
}

document.addEventListener('DOMContentLoaded', function () {
    const editModalEl = document.getElementById('modalEditStatistik');
    if (editModalEl) {
        const editModal = new bootstrap.Modal(editModalEl);
        const baseUpdateUrl = '<?= base_url('admin/statistik-perkara/update/') ?>';

        document.querySelectorAll('.btn-edit-stat').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const d = this.dataset;
                document.getElementById('formEditStatistik').action = baseUpdateUrl + d.id;
                document.getElementById('editTahun').value = d.tahun || '';
                document.getElementById('editBulan').value = d.bulan || 'Januari';
                document.getElementById('editSisaLalu').value = d.sisaLalu || '0';
                document.getElementById('editMasuk').value = d.masuk || '0';
                document.getElementById('editPutus').value = d.putus || '0';
                document.getElementById('editSisaSekarang').value = d.sisaSekarang || '0';
                document.getElementById('editRasio').value = d.rasio || '0.00';
                editModal.show();
            });
        });
    }

    const canvas = document.getElementById('adminStatChart');
    if (canvas && typeof Chart !== 'undefined') {
        const labels = <?= json_encode(array_map(static fn ($r) => mb_substr((string) $r['bulan'], 0, 3), $statistik)) ?>;
        const dMasuk = <?= json_encode(array_map(static fn ($r) => (int) $r['masuk'], $statistik)) ?>;
        const dPutus = <?= json_encode(array_map(static fn ($r) => (int) $r['putus'], $statistik)) ?>;
        const dSisa  = <?= json_encode(array_map(static fn ($r) => (int) $r['sisa_sekarang'], $statistik)) ?>;

        new Chart(canvas, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [
                    { label: 'Perkara Masuk', data: dMasuk, backgroundColor: '#056e4f', borderRadius: 4 },
                    { label: 'Perkara Putus', data: dPutus, backgroundColor: '#ff9900', borderRadius: 4 },
                    { label: 'Sisa Perkara',  data: dSisa,  backgroundColor: '#64748b', borderRadius: 4 }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'top', labels: { font: { family: 'Inter', size: 11 } } }
                },
                scales: {
                    y: { beginAtZero: true, grid: { color: '#f1f5f9' } },
                    x: { grid: { display: false } }
                }
            }
        });
    }
});
</script>

<?= $this->endSection() ?>
