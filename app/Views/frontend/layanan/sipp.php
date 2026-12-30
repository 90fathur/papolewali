<?= $this->extend('layouts/frontend') ?>

<?= $this->section('content') ?>
<div class="py-4 bg-light border-bottom">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1 small">
                <li class="breadcrumb-item"><a href="<?= base_url('/') ?>" class="text-success text-decoration-none">Beranda</a></li>
                <li class="breadcrumb-item">Layanan Hukum</li>
                <li class="breadcrumb-item active" aria-current="page">SIPP</li>
            </ol>
        </nav>
        <h2 class="fw-bold text-success font-serif mb-0">Sistem Informasi Penelusuran Perkara (SIPP)</h2>
    </div>
</div>

<div class="container py-5">
    <?php
        $_dynPageSlug = 'sipp';
        $_dynCustomActive = (($settings["page_{$_dynPageSlug}_mode"] ?? 'default') === 'custom')
            && trim(strip_tags((string) ($settings["page_{$_dynPageSlug}_konten"] ?? ''), '<img><iframe><table>')) !== '';
        echo view('frontend/partials/dynamic_page_content', ['pageSlug' => $_dynPageSlug, 'settings' => $settings ?? []]);
    ?>
    <?php if (!$_dynCustomActive): ?>
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card border-0 shadow-sm p-4 text-center mb-4" style="border-radius: 12px;">
                <div class="mb-3">
                    <i class="bi bi-search text-success display-3"></i>
                </div>
                <h4 class="fw-bold text-success mb-2 font-serif">SIPP Pengadilan Agama Polewali</h4>
                <p class="text-muted small mx-auto mb-4" style="max-width: 650px;">
                    Sistem Informasi Penelusuran Perkara (SIPP) adalah aplikasi resmi Mahkamah Agung RI untuk keterbukaan informasi penanganan perkara di pengadilan. Anda dapat mengetahui status perkara, majelis hakim, jadwal sidang, rincian biaya panjar, serta riwayat amar putusan secara transparan.
                </p>
                <div class="d-flex justify-content-center gap-2 mb-4">
                    <a href="<?= esc($settings['link_sipp'] ?? 'https://sipp.pa-polewali.go.id') ?>" target="_blank" class="btn btn-success fw-bold px-4 py-2">
                        <i class="bi bi-box-arrow-up-right me-1"></i> Buka Aplikasi SIPP PA Polewali
                    </a>
                    <a href="https://banding.mahkamahagung.go.id/" target="_blank" class="btn btn-outline-secondary px-4 py-2">
                        <i class="bi bi-link-45deg me-1"></i> SIPP Tingkat Banding
                    </a>
                </div>
                <div class="p-3 bg-light rounded text-start small border">
                    <h6 class="fw-bold text-dark mb-2"><i class="bi bi-lightbulb-fill text-warning me-1"></i> Panduan Penelusuran:</h6>
                    <ul class="mb-0 text-muted ps-3">
                        <li>Ketik nomor perkara secara lengkap, contoh: <strong>482/Pdt.G/2026/PA.Pol</strong>.</li>
                        <li>Atau cari berdasarkan nama para pihak yang berperkara.</li>
                        <li>Untuk pencarian akta cerai yang sudah diterbitkan, gunakan inovasi <strong>SICEKATAN</strong>.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
