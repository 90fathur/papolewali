<?= $this->extend('layouts/frontend') ?>

<?= $this->section('content') ?>
<div class="py-4 bg-light border-bottom">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1 small">
                <li class="breadcrumb-item"><a href="<?= base_url('/') ?>" class="text-success text-decoration-none">Beranda</a></li>
                <li class="breadcrumb-item">Layanan Hukum</li>
                <li class="breadcrumb-item active" aria-current="page">Panggilan Ghaib</li>
            </ol>
        </nav>
        <h2 class="fw-bold text-success font-serif mb-0">Pengumuman Panggilan Ghaib (Relaas)</h2>
    </div>
</div>

<div class="container py-5">
    <div class="alert alert-warning small mb-4" role="alert">
        <i class="bi bi-info-circle-fill me-2"></i> Panggilan ini ditujukan kepada para pihak yang tidak diketahui tempat tinggalnya secara pasti di wilayah Republik Indonesia maupun luar negeri sesuai ketentuan Pasal 27 PP Nomor 9 Tahun 1975.
    </div>

    <div class="card border-0 shadow-sm overflow-hidden" style="border-radius: 12px;">
        <div class="card-header bg-success text-white py-3 px-4">
            <h6 class="mb-0 fw-bold"><i class="bi bi-megaphone me-2 text-warning"></i> Daftar Panggilan Ghaib Aktif</h6>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="font-size: 0.85rem;">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Nomor Perkara</th>
                        <th>Nama Tergugat/Termohon</th>
                        <th>Nama Penggugat/Pemohon</th>
                        <th>Alamat Terakhir</th>
                        <th>Tanggal Sidang</th>
                        <th>Dokumen Relaas</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($panggilanList as $idx => $p): ?>
                        <tr>
                            <td><?= $idx + 1 ?></td>
                            <td class="fw-bold text-primary"><?= esc($p['nomor_perkara']) ?></td>
                            <td class="fw-bold text-danger"><?= esc($p['nama_tergugat']) ?></td>
                            <td><?= esc($p['nama_penggugat']) ?></td>
                            <td class="small text-muted"><?= esc($p['alamat_terakhir']) ?></td>
                            <td class="fw-bold"><?= date('d F Y', strtotime($p['tanggal_sidang'])) ?></td>
                            <td>
                                <a href="#" class="btn btn-sm btn-outline-danger" onclick="alert('Mengunduh dokumen relaas panggilan resmi <?= esc($p['nomor_perkara']) ?>'); return false;">
                                    <i class="bi bi-file-earmark-pdf me-1"></i> Unduh Relaas
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
