<?= $this->extend('layouts/frontend') ?>

<?= $this->section('content') ?>
<div class="py-4 bg-light border-bottom">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1 small">
                <li class="breadcrumb-item"><a href="<?= base_url('/') ?>" class="text-success text-decoration-none">Beranda</a></li>
                <li class="breadcrumb-item">Layanan Hukum</li>
                <li class="breadcrumb-item active" aria-current="page">Posbakum & Prodeo</li>
            </ol>
        </nav>
        <h2 class="fw-bold text-success font-serif mb-0">Hak Pencari Keadilan (Posbakum & Prodeo)</h2>
    </div>
</div>

<div class="container py-5">
    <?php
        $_dynPageSlug = 'posbakum_prodeo';
        $_dynCustomActive = (($settings["page_{$_dynPageSlug}_mode"] ?? 'default') === 'custom')
            && trim(strip_tags((string) ($settings["page_{$_dynPageSlug}_konten"] ?? ''), '<img><iframe><table>')) !== '';
        echo view('frontend/partials/dynamic_page_content', ['pageSlug' => $_dynPageSlug, 'settings' => $settings ?? []]);
    ?>
    <?php if (!$_dynCustomActive): ?>
    <div class="row g-4">
        <!-- Posbakum -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm p-4 h-100" style="border-radius: 12px;">
                <div class="d-flex align-items-center mb-3">
                    <div class="rounded-circle p-3 bg-success bg-opacity-10 text-success me-3 fs-3">
                        <i class="bi bi-shield-heart-fill"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold text-success mb-0">Pos Bantuan Hukum (Posbakum)</h5>
                        <small class="text-muted">Pelayanan Hukum Gratis 100%</small>
                    </div>
                </div>
                <p class="small text-muted leading-relaxed">
                    Posbakum Pengadilan Agama Polewali memberikan layanan bantuan hukum secara cuma-cuma bagi masyarakat yang tidak mampu secara ekonomi dalam hal:
                </p>
                <ul class="small text-muted ps-3 mb-4">
                    <li>Pemberian konsultasi dan advis hukum.</li>
                    <li>Pembuatan surat gugatan atau surat permohonan.</li>
                    <li>Penyediaan informasi mengenai prosedur dan pembebasan biaya perkara.</li>
                </ul>
                <div class="p-3 bg-light rounded border small">
                    <strong>Syarat Layanan Posbakum:</strong> Cukup membawa KTP/KK dan Surat Keterangan Tidak Mampu (SKTM) dari Kelurahan/Desa atau Kartu PKH/KPS/KIS.
                </div>
            </div>
        </div>

        <!-- Prodeo -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm p-4 h-100" style="border-radius: 12px;">
                <div class="d-flex align-items-center mb-3">
                    <div class="rounded-circle p-3 bg-primary bg-opacity-10 text-primary me-3 fs-3">
                        <i class="bi bi-wallet2"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold text-primary mb-0">Pembebasan Biaya Perkara (Prodeo)</h5>
                        <small class="text-muted">Dibiayai Negara melalui DIPA 04 Badilag</small>
                    </div>
                </div>
                <p class="small text-muted leading-relaxed">
                    Masyarakat pencari keadilan yang tidak mampu membayar biaya perkara berhak mengajukan permohonan berperkara secara cuma-cuma (Prodeo). Seluruh biaya ditanggung negara.
                </p>
                <div class="p-3 bg-light rounded border small mb-3">
                    <h6 class="fw-bold mb-2">Persyaratan Mengajukan Prodeo:</h6>
                    <ol class="mb-0 ps-3">
                        <li>Surat Keterangan Tidak Mampu (SKTM) yang dikeluarkan oleh Kepala Desa/Lurah setempat; ATAU</li>
                        <li>Surat Keterangan Tunjangan Sosial lainnya seperti Kartu Keluarga Sejahtera (KKS), Kartu Perlindungan Sosial (KPS), atau Kartu Indonesia Sehat (KIS).</li>
                    </ol>
                </div>
                <a href="<?= base_url('transparansi/keuangan') ?>" class="small text-success fw-semibold text-decoration-none">
                    <i class="bi bi-info-circle me-1"></i> Lihat Alokasi Anggaran DIPA 04 Prodeo &raquo;
                </a>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
