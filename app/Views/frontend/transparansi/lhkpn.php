<?= $this->extend('layouts/frontend') ?>

<?= $this->section('content') ?>
<div class="py-4 bg-light border-bottom">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1 small">
                <li class="breadcrumb-item"><a href="<?= base_url('/') ?>" class="text-success text-decoration-none">Beranda</a></li>
                <li class="breadcrumb-item">Transparansi</li>
                <li class="breadcrumb-item active" aria-current="page">LHKPN & LHKASN</li>
            </ol>
        </nav>
        <h2 class="fw-bold text-success font-serif mb-0">Transparansi LHKPN & LHKASN Pejabat</h2>
    </div>
</div>

<div class="container py-5">
    <!-- Poin Kriteria 3.1 SK Dirjen Badilag: Daftar pejabat + 2 tahun terakhir + link ikhtisar kekayaan -->
    <div class="card border-0 shadow-sm p-4 mb-4" style="border-radius: 12px;">
        <h5 class="fw-bold text-success mb-3"><i class="bi bi-person-badge text-warning me-2"></i> Kepatuhan Pelaporan LHKPN Pejabat ke KPK RI</h5>
        <p class="small text-muted">Daftar nama para pejabat Pengadilan Agama Polewali dan tahun penerbitan tanda terima/ikhtisar harta kekayaan minimal 2 tahun terakhir.</p>

        <div class="table-responsive">
            <table class="table table-hover align-middle small">
                <thead class="table-success">
                    <tr>
                        <th>No</th>
                        <th>Nama Pejabat</th>
                        <th>Jabatan</th>
                        <th>Tahun Lapor</th>
                        <th>Status Verifikasi</th>
                        <th>Tautan Ikhtisar Kekayaan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($pejabatLhkpn as $idx => $l): ?>
                        <tr>
                            <td><?= $idx + 1 ?></td>
                            <td class="fw-bold text-dark"><?= esc($l['nama_pejabat']) ?></td>
                            <td><span class="badge bg-light text-dark border"><?= esc($l['jabatan']) ?></span></td>
                            <td class="fw-bold text-success"><?= esc($l['tahun']) ?></td>
                            <td><span class="badge bg-success"><i class="bi bi-check-circle me-1"></i> <?= esc($l['status_verifikasi']) ?></span></td>
                            <td>
                                <a href="https://elhkpn.kpk.go.id" target="_blank" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-file-earmark-text me-1"></i> Tinjau Ikhtisar KPK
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
