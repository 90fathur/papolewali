<?= $this->extend('layouts/frontend') ?>

<?= $this->section('content') ?>
<div class="py-4 bg-light border-bottom">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1 small">
                <li class="breadcrumb-item"><a href="<?= base_url('/') ?>" class="text-success text-decoration-none">Beranda</a></li>
                <li class="breadcrumb-item">Layanan Publik & Dumas</li>
                <li class="breadcrumb-item active" aria-current="page">Maklumat Pelayanan</li>
            </ol>
        </nav>
        <h2 class="fw-bold text-success font-serif mb-0">Maklumat dan Standar Pelayanan Peradilan</h2>
    </div>
</div>

<div class="container py-5">
    <?php
        $_dynPageSlug = 'maklumat';
        $_dynCustomActive = (($settings["page_{$_dynPageSlug}_mode"] ?? 'default') === 'custom')
            && trim(strip_tags((string) ($settings["page_{$_dynPageSlug}_konten"] ?? ''), '<img><iframe><table>')) !== '';
        echo view('frontend/partials/dynamic_page_content', ['pageSlug' => $_dynPageSlug, 'settings' => $settings ?? []]);
    ?>
    <?php if (!$_dynCustomActive): ?>
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <!-- Piagam Maklumat Pelayanan -->
            <div class="card border-0 shadow-sm p-5 text-center mb-5" style="border-radius: 16px; border: 3px double var(--pa-secondary) !important; background: #fffcf5;">
                <div class="mb-3">
                    <i class="bi bi-patch-check-fill text-warning display-4"></i>
                </div>
                <h6 class="text-uppercase tracking-wider fw-bold text-muted mb-2">Maklumat Pelayanan</h6>
                <h3 class="fw-bold text-success font-serif mb-4">PENGADILAN AGAMA POLEWALI KELAS I B</h3>
                <div class="p-4 bg-white rounded-3 shadow-sm border mb-4">
                    <p class="lead font-serif text-dark mb-0" style="font-size: 1.15rem; line-height: 1.8;">
                        "Dengan ini, kami pimpinan, hakim, dan seluruh aparatur Pengadilan Agama Polewali Kelas I B menyatakan sanggup menyelenggarakan pelayanan peradilan sesuai dengan standar pelayanan yang telah ditetapkan, dan apabila tidak menepati janji ini, kami siap menerima sanksi sesuai dengan peraturan perundang-undangan yang berlaku."
                    </p>
                </div>
                <div class="text-end mt-2">
                    <p class="small text-muted mb-0">Ditetapkan di Polewali</p>
                    <p class="small text-muted mb-1">Ketua Pengadilan Agama Polewali</p>
                    <strong class="text-success"><?= esc($settings['ketua_nama'] ?? 'Akbar Ali, S.H.I.') ?></strong>
                </div>
            </div>

            <!-- Standar Pelayanan (SK KMA 026/2012) -->
            <div class="card border-0 shadow-sm p-4" style="border-radius: 12px;">
                <h5 class="fw-bold text-success mb-3"><i class="bi bi-award text-warning me-2"></i> Standar Pelayanan Publik Terpadu Satu Pintu (PTSP)</h5>
                <div class="row g-3 small">
                    <div class="col-md-4 col-6"><div class="p-3 bg-light rounded border"><strong>1. Jam Layanan:</strong> Tepat waktu tanpa pungli.</div></div>
                    <div class="col-md-4 col-6"><div class="p-3 bg-light rounded border"><strong>2. Biaya Transparan:</strong> Sesuai SK Panjar Biaya resmi.</div></div>
                    <div class="col-md-4 col-6"><div class="p-3 bg-light rounded border"><strong>3. One Day Minutation:</strong> Minutasi perkara 1 hari.</div></div>
                    <div class="col-md-4 col-6"><div class="p-3 bg-light rounded border"><strong>4. One Day Publish:</strong> Publikasi putusan dalam 24 jam.</div></div>
                    <div class="col-md-4 col-6"><div class="p-3 bg-light rounded border"><strong>5. Ramah Rentan:</strong> Jalur prioritas tanpa antre.</div></div>
                    <div class="col-md-4 col-6"><div class="p-3 bg-light rounded border"><strong>6. Akta Cerai:</strong> Cepat, tepat, dan autentik.</div></div>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
