<?= $this->extend('layouts/frontend') ?>

<?= $this->section('content') ?>
<div class="py-4 bg-light border-bottom">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1 small">
                <li class="breadcrumb-item"><a href="<?= base_url('/') ?>" class="text-success text-decoration-none">Beranda</a></li>
                <li class="breadcrumb-item">Transparansi</li>
                <li class="breadcrumb-item active" aria-current="page">Pengadaan Barang & Jasa</li>
            </ol>
        </nav>
        <h2 class="fw-bold text-success font-serif mb-0">Rencana Umum Pengadaan Barang dan Jasa (PBJ)</h2>
    </div>
</div>

<div class="container py-5">
    <div class="card border-0 shadow-sm p-4 mb-4" style="border-radius: 12px;">
        <h5 class="fw-bold text-success mb-3"><i class="bi bi-cart-check-fill text-warning me-2"></i> RUP Pengadaan Barang dan Jasa Pemerintah</h5>
        <p class="small text-muted">Informasi paket pengadaan barang/jasa pemerintah pada PA Polewali yang terintegrasi dengan SIRUP LKPP Republik Indonesia.</p>

        <div class="table-responsive">
            <table class="table table-hover align-middle small">
                <thead class="table-light">
                    <tr><th>Nama Dokumen Pengadaan</th><th>Tahun Anggaran</th><th>Keterangan</th><th>Tautan Resmi</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($rup as $d): ?>
                        <?php
                            $raw = trim((string) ($d['file_url'] ?? ''));
                            $docUrl = preg_match('/^https?:\/\//i', $raw)
                                ? $raw
                                : ($raw !== '' && is_file(FCPATH . $raw)
                                    ? base_url($raw)
                                    : ($raw !== '' && is_file(FCPATH . 'uploads/dokumen/' . $raw)
                                        ? base_url('uploads/dokumen/' . $raw)
                                        : 'https://sirup.lkpp.go.id'));
                        ?>
                        <tr>
                            <td class="fw-bold text-dark"><?= esc($d['judul']) ?></td>
                            <td><span class="badge bg-secondary"><?= esc($d['tahun']) ?></span></td>
                            <td class="text-muted"><?= esc($d['keterangan']) ?></td>
                            <td><a href="<?= esc($docUrl) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-success"><i class="bi bi-box-arrow-up-right me-1"></i> Buka Dokumen</a></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
