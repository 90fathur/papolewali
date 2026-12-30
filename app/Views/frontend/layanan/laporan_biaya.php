<?= $this->extend('layouts/frontend') ?>

<?= $this->section('content') ?>
<div class="py-4 bg-light border-bottom">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1 small">
                <li class="breadcrumb-item"><a href="<?= base_url('/') ?>" class="text-success text-decoration-none">Beranda</a></li>
                <li class="breadcrumb-item">Layanan Hukum</li>
                <li class="breadcrumb-item active" aria-current="page">Laporan Biaya Perkara</li>
            </ol>
        </nav>
        <h2 class="fw-bold text-success font-serif mb-0">Laporan Biaya Perkara & Sisa Panjar</h2>
    </div>
</div>

<div class="container py-5">
    <?php
        $_dynPageSlug = 'laporan_biaya';
        $_dynCustomActive = (($settings["page_{$_dynPageSlug}_mode"] ?? 'default') === 'custom')
            && trim(strip_tags((string) ($settings["page_{$_dynPageSlug}_konten"] ?? ''), '<img><iframe><table>')) !== '';
        echo view('frontend/partials/dynamic_page_content', ['pageSlug' => $_dynPageSlug, 'settings' => $settings ?? []]);
    ?>
    <?php if (!$_dynCustomActive): ?>
    <div class="card border-0 shadow-sm p-4 mb-4" style="border-radius: 12px;">
        <h5 class="fw-bold text-success mb-3"><i class="bi bi-cash-stack text-warning me-2"></i> Laporan Penggunaan Biaya Perkara & Pengembalian Sisa Panjar</h5>
        <p class="small text-muted">Sesuai Kriteria 2.5 dan 2.6 SK Dirjen Badilag, rincian pengelolaan biaya perkara dan pengembalian sisa panjar dilaporkan secara periodik per bulan.</p>
        
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle small text-center">
                <thead class="table-success">
                    <tr>
                        <th>Bulan</th>
                        <th>Saldo Awal</th>
                        <th>Penerimaan Panjar</th>
                        <th>Pengeluaran Perkara</th>
                        <th>Pengembalian Sisa Panjar</th>
                        <th>Saldo Akhir</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>Januari 2026</td><td>Rp 15.200.000</td><td>Rp 68.450.000</td><td>Rp 59.100.000</td><td>Rp 9.200.000</td><td>Rp 15.350.000</td></tr>
                    <tr><td>Februari 2026</td><td>Rp 15.350.000</td><td>Rp 72.100.000</td><td>Rp 62.400.000</td><td>Rp 8.700.000</td><td>Rp 16.350.000</td></tr>
                    <tr><td>Maret 2026</td><td>Rp 16.350.000</td><td>Rp 85.300.000</td><td>Rp 74.200.000</td><td>Rp 11.400.000</td><td>Rp 16.050.000</td></tr>
                    <tr><td>April 2026</td><td>Rp 16.050.000</td><td>Rp 61.200.000</td><td>Rp 53.800.000</td><td>Rp 7.600.000</td><td>Rp 15.850.000</td></tr>
                    <tr><td>Mei 2026</td><td>Rp 15.850.000</td><td>Rp 70.400.000</td><td>Rp 61.500.000</td><td>Rp 9.100.000</td><td>Rp 15.650.000</td></tr>
                    <tr><td>Juni 2026</td><td>Rp 15.650.000</td><td>Rp 76.800.000</td><td>Rp 66.900.000</td><td>Rp 10.300.000</td><td>Rp 15.250.000</td></tr>
                    <tr><td>Juli 2026</td><td>Rp 15.250.000</td><td>Rp 83.500.000</td><td>Rp 72.400.000</td><td>Rp 11.100.000</td><td>Rp 15.250.000</td></tr>
                    <tr><td>Agustus 2026</td><td>Rp 15.250.000</td><td>Rp 74.200.000</td><td>Rp 64.800.000</td><td>Rp 9.500.000</td><td>Rp 15.150.000</td></tr>
                    <tr><td>September 2026</td><td>Rp 15.150.000</td><td>Rp 69.800.000</td><td>Rp 60.700.000</td><td>Rp 8.900.000</td><td>Rp 15.350.000</td></tr>
                    <tr><td>Oktober 2026</td><td>Rp 15.350.000</td><td>Rp 75.600.000</td><td>Rp 65.400.000</td><td>Rp 10.200.000</td><td>Rp 15.350.000</td></tr>
                </tbody>
            </table>
        </div>
    </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
