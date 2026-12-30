<?= $this->extend('layouts/frontend') ?>

<?= $this->section('content') ?>
<div class="py-4 bg-light border-bottom">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1 small">
                <li class="breadcrumb-item"><a href="<?= base_url('/') ?>" class="text-success text-decoration-none">Beranda</a></li>
                <li class="breadcrumb-item">Layanan Hukum</li>
                <li class="breadcrumb-item active" aria-current="page">e-Court MA RI</li>
            </ol>
        </nav>
        <h2 class="fw-bold text-success font-serif mb-0">Layanan Peradilan Elektronik (e-Court)</h2>
    </div>
</div>

<div class="container py-5">
    <?php
        $_dynPageSlug = 'ecourt';
        $_dynCustomActive = (($settings["page_{$_dynPageSlug}_mode"] ?? 'default') === 'custom')
            && trim(strip_tags((string) ($settings["page_{$_dynPageSlug}_konten"] ?? ''), '<img><iframe><table>')) !== '';
        echo view('frontend/partials/dynamic_page_content', ['pageSlug' => $_dynPageSlug, 'settings' => $settings ?? []]);
    ?>
    <?php if (!$_dynCustomActive): ?>
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card border-0 shadow-sm p-4 text-center mb-4" style="border-radius: 12px;">
                <div class="mb-3">
                    <i class="bi bi-laptop text-primary display-3"></i>
                </div>
                <h4 class="fw-bold text-success mb-2 font-serif">e-Court Mahkamah Agung Republik Indonesia</h4>
                <p class="text-muted small mx-auto mb-4" style="max-width: 700px;">
                    e-Court adalah layanan bagi Pengguna Terdaftar (Advokat) dan Pengguna Lainnya (Perorangan/Badan Hukum/Pemerintah) untuk melakukan pendaftaran perkara secara elektronik, pembayaran panjar secara daring, pemanggilan pihak secara elektronik, dan persidangan secara online.
                </p>
                <div class="d-flex justify-content-center gap-2 mb-4">
                    <a href="<?= esc(!empty($settings['link_ecourt']) ? $settings['link_ecourt'] : 'https://ecourt.mahkamahagung.go.id') ?>" target="_blank" class="btn btn-primary fw-bold px-4 py-2">
                        <i class="bi bi-box-arrow-up-right me-1"></i> Masuk ke Portal e-Court
                    </a>
                </div>
                <div class="row g-3 text-start mt-2">
                    <div class="col-md-3 col-6">
                        <div class="p-3 bg-light rounded border h-100">
                            <span class="badge bg-primary mb-1">e-Filing</span>
                            <h6 class="fw-bold mb-1">Pendaftaran Online</h6>
                            <small class="text-muted">Pendaftaran perkara gugatan dan permohonan 24 jam.</small>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="p-3 bg-light rounded border h-100">
                            <span class="badge bg-success mb-1">e-Payment</span>
                            <h6 class="fw-bold mb-1">Pembayaran Elektronik</h6>
                            <small class="text-muted">Pembayaran panjar melalui e-Payment Virtual Account bank.</small>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="p-3 bg-light rounded border h-100">
                            <span class="badge bg-warning text-dark mb-1">e-Summons</span>
                            <h6 class="fw-bold mb-1">Pemanggilan Digital</h6>
                            <small class="text-muted">Panggilan sidang dikirim langsung melalui email para pihak.</small>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="p-3 bg-light rounded border h-100">
                            <span class="badge bg-info text-dark mb-1">e-Litigation</span>
                            <h6 class="fw-bold mb-1">Sidang Elektronik</h6>
                            <small class="text-muted">Pertukaran jawaban, replik, duplik, dan kesimpulan via portal.</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
