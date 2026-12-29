<?= $this->extend('layouts/frontend') ?>

<?= $this->section('content') ?>
<div class="py-4 bg-light border-bottom">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1 small">
                <li class="breadcrumb-item"><a href="<?= base_url('/') ?>" class="text-success text-decoration-none">Beranda</a></li>
                <li class="breadcrumb-item">Layanan Publik & Dumas</li>
                <li class="breadcrumb-item active" aria-current="page">Layanan PPID</li>
            </ol>
        </nav>
        <h2 class="fw-bold text-success font-serif mb-0">Pejabat Pengelola Informasi & Dokumentasi (PPID)</h2>
    </div>
</div>

<div class="container py-5">
    <div class="row g-4">
        <!-- Formulir Permohonan Informasi Publik Online -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm p-4 h-100" style="border-radius: 12px;">
                <h5 class="fw-bold text-success mb-2"><i class="bi bi-file-earmark-text text-warning me-2"></i> Formulir Permohonan Informasi</h5>
                <p class="small text-muted mb-3">Ajukan permohonan informasi publik secara daring. Petugas PPID akan memberikan tanggapan maksimal 3 (tiga) hari kerja.</p>

                <form action="<?= base_url('layanan-publik/kirim-ppid') ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="row g-2 mb-2">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Nama Lengkap:</label>
                            <input type="text" name="nama_pemohon" class="form-control form-control-sm" required placeholder="Sesuai KTP">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Nomor NIK (16 Digit):</label>
                            <input type="text" name="nik" class="form-control form-control-sm" maxlength="16" required placeholder="Contoh: 760401...">
                        </div>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Email Aktif:</label>
                            <input type="email" name="email" class="form-control form-control-sm" required placeholder="alamat@email.com">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Nomor WhatsApp/HP:</label>
                            <input type="text" name="no_telp" class="form-control form-control-sm" required placeholder="08xxxxxxxxxx">
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-bold">Pekerjaan / Instansi:</label>
                        <input type="text" name="pekerjaan" class="form-control form-control-sm" required placeholder="Misal: Mahasiswa / Advokat / Masyarakat">
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-bold">Rincian Informasi yang Dibutuhkan:</label>
                        <textarea name="rincian_informasi" class="form-control form-control-sm" rows="3" required placeholder="Tuliskan secara spesifik dokumen/data yang dimohonkan..."></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Tujuan Penggunaan Informasi:</label>
                        <textarea name="tujuan_penggunaan" class="form-control form-control-sm" rows="2" required placeholder="Untuk kepentingan penelitian, perkara, dll..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-success w-100 fw-bold py-2">
                        <i class="bi bi-send-fill me-1"></i> Kirim Permohonan Informasi
                    </button>
                </form>
            </div>
        </div>

        <!-- Laporan Akses Informasi Publik (SK Dirjen Badilag Kriteria 4.1) -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm p-4 h-100" style="border-radius: 12px;">
                <h5 class="fw-bold text-dark mb-3"><i class="bi bi-bar-chart-fill text-primary me-2"></i> Laporan Akses Informasi Publik 2026</h5>
                
                <div class="row g-2 text-center mb-4">
                    <div class="col-3">
                        <div class="p-2 bg-light rounded border">
                            <span class="small text-muted d-block" style="font-size: 0.72rem;">Diterima</span>
                            <h4 class="fw-bold text-dark mb-0"><?= $totalPermohonan ?></h4>
                        </div>
                    </div>
                    <div class="col-3">
                        <div class="p-2 bg-success bg-opacity-10 rounded border border-success border-opacity-25">
                            <span class="small text-success d-block" style="font-size: 0.72rem;">Dikabulkan</span>
                            <h4 class="fw-bold text-success mb-0"><?= $dikabulkan ?></h4>
                        </div>
                    </div>
                    <div class="col-3">
                        <div class="p-2 bg-warning bg-opacity-10 rounded border border-warning border-opacity-25">
                            <span class="small text-warning-emphasis d-block" style="font-size: 0.72rem;">Diproses</span>
                            <h4 class="fw-bold text-dark mb-0"><?= $diproses ?></h4>
                        </div>
                    </div>
                    <div class="col-3">
                        <div class="p-2 bg-danger bg-opacity-10 rounded border border-danger border-opacity-25">
                            <span class="small text-danger d-block" style="font-size: 0.72rem;">Ditolak</span>
                            <h4 class="fw-bold text-danger mb-0"><?= $ditolak ?></h4>
                        </div>
                    </div>
                </div>

                <h6 class="fw-bold text-dark mb-2">Riwayat Permohonan Terakhir:</h6>
                <div class="table-responsive">
                    <table class="table table-sm table-hover align-middle" style="font-size: 0.78rem;">
                        <thead class="table-light">
                            <tr><th>No. Reg</th><th>Pemohon</th><th>Status</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recentPpid as $p): ?>
                                <tr>
                                    <td class="fw-bold text-primary"><?= esc($p['nomor_registrasi']) ?></td>
                                    <td><?= esc($p['nama_pemohon']) ?></td>
                                    <td>
                                        <span class="badge <?= $p['status'] === 'Dikabulkan' ? 'bg-success' : ($p['status'] === 'Ditolak' ? 'bg-danger' : 'bg-warning text-dark') ?>">
                                            <?= esc($p['status']) ?>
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
