<?= $this->extend('layouts/frontend') ?>

<?= $this->section('content') ?>
<div class="py-4 bg-light border-bottom">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1 small">
                <li class="breadcrumb-item"><a href="<?= base_url('/') ?>" class="text-success text-decoration-none">Beranda</a></li>
                <li class="breadcrumb-item">Layanan Publik & Dumas</li>
                <li class="breadcrumb-item active" aria-current="page">Ramah Disabilitas</li>
            </ol>
        </nav>
        <h2 class="fw-bold text-success font-serif mb-0">Layanan Kelompok Rentan & Ramah Disabilitas</h2>
    </div>
</div>

<div class="container py-5">
    <?php
        $_dynPageSlug = 'disabilitas';
        $_dynCustomActive = (($settings["page_{$_dynPageSlug}_mode"] ?? 'default') === 'custom')
            && trim(strip_tags((string) ($settings["page_{$_dynPageSlug}_konten"] ?? ''), '<img><iframe><table>')) !== '';
        echo view('frontend/partials/dynamic_page_content', ['pageSlug' => $_dynPageSlug, 'settings' => $settings ?? []]);
    ?>
    <?php if (!$_dynCustomActive): ?>
    <div class="card border-0 shadow-sm p-4 mb-4" style="border-radius: 12px;">
        <h5 class="fw-bold text-success mb-3"><i class="bi bi-person-wheelchair text-warning me-2"></i> Komitmen Pelayanan Pengadilan Inklusif</h5>
        <p class="small text-muted leading-relaxed">
            Pengadilan Agama Polewali berkomitmen mewujudkan peradilan yang ramah bagi penyandang disabilitas, kaum lanjut usia, ibu hamil, dan anak-anak sesuai Surat Keputusan Dirjen Badilag Nomor 206/DJA/SK/I/2021 tentang Standar Pelayanan Bagi Penyandang Disabilitas di Lingkungan Peradilan Agama.
        </p>

        <div class="row g-3">
            <div class="col-md-4">
                <div class="p-3 bg-light rounded border h-100">
                    <i class="bi bi-signpost-split text-success fs-3 mb-2 d-block"></i>
                    <h6 class="fw-bold text-dark">Jalur Pemandu (Guiding Block)</h6>
                    <small class="text-muted">Tersedia tactile paving dari area parkir hingga ke ruang tunggu sidang.</small>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-3 bg-light rounded border h-100">
                    <i class="bi bi-person-wheelchair text-primary fs-3 mb-2 d-block"></i>
                    <h6 class="fw-bold text-dark">Kursi Roda & Ramp Khusus</h6>
                    <small class="text-muted">Akses kursi roda otomatis, tongkat ketiak, dan bidang miring untuk mobilitas.</small>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-3 bg-light rounded border h-100">
                    <i class="bi bi-chat-dots text-warning fs-3 mb-2 d-block"></i>
                    <h6 class="fw-bold text-dark">Petugas Berbahasa Isyarat</h6>
                    <small class="text-muted">Petugas PTSP bersertifikasi bahasa isyarat siap mendampingi tuna rungu/wicara.</small>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
