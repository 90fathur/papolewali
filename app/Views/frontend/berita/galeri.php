<?= $this->extend('layouts/frontend') ?>

<?= $this->section('content') ?>
<div class="py-4 bg-light border-bottom">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1 small">
                <li class="breadcrumb-item"><a href="<?= base_url('/') ?>" class="text-success text-decoration-none">Beranda</a></li>
                <li class="breadcrumb-item">Berita & Publikasi</li>
                <li class="breadcrumb-item active" aria-current="page">Galeri & Infografis</li>
            </ol>
        </nav>
        <h2 class="fw-bold text-success font-serif mb-0">Galeri Foto Pelayanan & Infografis</h2>
    </div>
</div>

<div class="container py-5">
    <?php
        $_dynPageSlug = 'galeri';
        $_dynCustomActive = (($settings["page_{$_dynPageSlug}_mode"] ?? 'default') === 'custom')
            && trim(strip_tags((string) ($settings["page_{$_dynPageSlug}_konten"] ?? ''), '<img><iframe><table>')) !== '';
        echo view('frontend/partials/dynamic_page_content', ['pageSlug' => $_dynPageSlug, 'settings' => $settings ?? []]);
    ?>
    <?php if (!$_dynCustomActive): ?>
    <div class="row g-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm overflow-hidden h-100" style="border-radius: 12px;">
                <div style="height: 220px; background: #056e4f; display: flex; align-items: center; justify-content: center; color: white;">
                    <i class="bi bi-person-video3 display-4"></i>
                </div>
                <div class="card-body p-3">
                    <span class="badge bg-success mb-1">Pelayanan</span>
                    <h6 class="fw-bold mb-1">Pelayanan Terpadu Satu Pintu (PTSP)</h6>
                    <small class="text-muted">Suasana loket pelayanan ramah dan berintegritas di lobi utama kantor PA Polewali.</small>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm overflow-hidden h-100" style="border-radius: 12px;">
                <div style="height: 220px; background: #034330; display: flex; align-items: center; justify-content: center; color: white;">
                    <i class="bi bi-people-fill display-4"></i>
                </div>
                <div class="card-body p-3">
                    <span class="badge bg-warning text-dark mb-1">Sidang Keliling</span>
                    <h6 class="fw-bold mb-1">Sidang Keliling Terpadu di Pelosok Mandar</h6>
                    <small class="text-muted">Pelaksanaan sidang terpadu itsbat nikah bekerja sama dengan Kemenag dan Dukcapil Polman.</small>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm overflow-hidden h-100" style="border-radius: 12px;">
                <div style="height: 220px; background: #1e3a8a; display: flex; align-items: center; justify-content: center; color: white;">
                    <i class="bi bi-diagram-3-fill display-4"></i>
                </div>
                <div class="card-body p-3">
                    <span class="badge bg-primary mb-1">Infografis</span>
                    <h6 class="fw-bold mb-1">Alur Berperkara Perdata Online (e-Court)</h6>
                    <small class="text-muted">Panduan infografis langkah pendaftaran gugatan mandiri secara elektronik.</small>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
