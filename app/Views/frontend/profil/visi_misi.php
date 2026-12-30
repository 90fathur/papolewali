<?= $this->extend('layouts/frontend') ?>

<?= $this->section('content') ?>
<div class="py-4 bg-light border-bottom">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1 small">
                <li class="breadcrumb-item"><a href="<?= base_url('/') ?>" class="text-success text-decoration-none">Beranda</a></li>
                <li class="breadcrumb-item">Profil Pengadilan</li>
                <li class="breadcrumb-item active" aria-current="page">Visi dan Misi</li>
            </ol>
        </nav>
        <h2 class="fw-bold text-success font-serif mb-0">Visi dan Misi Pengadilan</h2>
    </div>
</div>

<div class="container py-5">
    <?php
        $_dynPageSlug = 'visi_misi';
        $_dynCustomActive = (($settings["page_{$_dynPageSlug}_mode"] ?? 'default') === 'custom')
            && trim(strip_tags((string) ($settings["page_{$_dynPageSlug}_konten"] ?? ''), '<img><iframe><table>')) !== '';
        echo view('frontend/partials/dynamic_page_content', ['pageSlug' => $_dynPageSlug, 'settings' => $settings ?? []]);
    ?>
    <?php if (!$_dynCustomActive): ?>
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <!-- Visi Mahkamah Agung & PA Polewali -->
            <div class="card border-0 shadow-sm mb-4" style="border-radius: 12px; overflow: hidden;">
                <div class="card-header bg-success text-white py-3 px-4">
                    <h5 class="fw-bold mb-0"><i class="bi bi-eye-fill text-warning me-2"></i> VISI</h5>
                </div>
                <div class="card-body p-4 text-center">
                    <h4 class="fw-bold text-success font-serif mb-3" style="line-height: 1.5;">
                        "Terwujudnya Pengadilan Agama Polewali Kelas I B yang Agung"
                    </h4>
                    <p class="text-muted small mb-0">
                        Selaras dengan Visi Mahkamah Agung Republik Indonesia dalam mewujudkan badan peradilan yang merdeka, berintegritas, mandiri, dan berwibawa demi keadilan yang berkepastian hukum.
                    </p>
                </div>
            </div>

            <!-- Misi PA Polewali -->
            <div class="card border-0 shadow-sm mb-4" style="border-radius: 12px; overflow: hidden;">
                <div class="card-header bg-warning text-dark py-3 px-4">
                    <h5 class="fw-bold mb-0"><i class="bi bi-bullseye me-2"></i> MISI</h5>
                </div>
                <div class="card-body p-4">
                    <div class="list-group list-group-flush">
                        <div class="list-group-item d-flex gap-3 align-items-start py-3 border-0">
                            <span class="badge bg-success rounded-circle p-2 px-3 fs-6">1</span>
                            <div>
                                <h6 class="fw-bold text-dark mb-1">Menjaga Kemandirian Pengadilan Agama Polewali</h6>
                                <p class="text-muted small mb-0">Menjaga kemerdekaan peradilan dari segala bentuk intervensi pihak luar dalam menegakkan hukum dan keadilan.</p>
                            </div>
                        </div>
                        <div class="list-group-item d-flex gap-3 align-items-start py-3 border-0">
                            <span class="badge bg-success rounded-circle p-2 px-3 fs-6">2</span>
                            <div>
                                <h6 class="fw-bold text-dark mb-1">Memberikan Pelayanan Hukum yang Berkeadilan</h6>
                                <p class="text-muted small mb-0">Menjamin proses peradilan yang cepat, sederhana, biaya ringan, transparan, dan dapat diakses oleh seluruh lapisan masyarakat di Kabupaten Polewali Mandar.</p>
                            </div>
                        </div>
                        <div class="list-group-item d-flex gap-3 align-items-start py-3 border-0">
                            <span class="badge bg-success rounded-circle p-2 px-3 fs-6">3</span>
                            <div>
                                <h6 class="fw-bold text-dark mb-1">Meningkatkan Kualitas Kepemimpinan dan Tata Kelola Peradilan</h6>
                                <p class="text-muted small mb-0">Mewujudkan kepemimpinan yang berintegritas, tata kelola manajemen perkara yang tertib, modern, dan akuntabel berbasis teknologi informasi terkini.</p>
                            </div>
                        </div>
                        <div class="list-group-item d-flex gap-3 align-items-start py-3 border-0">
                            <span class="badge bg-success rounded-circle p-2 px-3 fs-6">4</span>
                            <div>
                                <h6 class="fw-bold text-dark mb-1">Meningkatkan Kredibilitas dan Transparansi Peradilan</h6>
                                <p class="text-muted small mb-0">Menghadirkan keterbukaan informasi publik secara utuh sesuai standar Mahkamah Agung RI dan SK Dirjen Badilag demi menjunjung kepercayaan masyarakat pencari keadilan.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 8 Nilai Utama Mahkamah Agung -->
            <div class="card border-0 shadow-sm" style="border-radius: 12px;">
                <div class="card-header bg-dark text-white py-3 px-4">
                    <h6 class="fw-bold mb-0 text-warning"><i class="bi bi-gem me-2"></i> 8 Nilai Utama Mahkamah Agung RI</h6>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3 text-center">
                        <div class="col-md-3 col-6"><div class="p-2 border rounded bg-light fw-bold small text-success">1. Kemandirian</div></div>
                        <div class="col-md-3 col-6"><div class="p-2 border rounded bg-light fw-bold small text-success">2. Integritas</div></div>
                        <div class="col-md-3 col-6"><div class="p-2 border rounded bg-light fw-bold small text-success">3. Kejujuran</div></div>
                        <div class="col-md-3 col-6"><div class="p-2 border rounded bg-light fw-bold small text-success">4. Akuntabilitas</div></div>
                        <div class="col-md-3 col-6"><div class="p-2 border rounded bg-light fw-bold small text-success">5. Responsibilitas</div></div>
                        <div class="col-md-3 col-6"><div class="p-2 border rounded bg-light fw-bold small text-success">6. Keterbukaan</div></div>
                        <div class="col-md-3 col-6"><div class="p-2 border rounded bg-light fw-bold small text-success">7. Ketidakberpihakan</div></div>
                        <div class="col-md-3 col-6"><div class="p-2 border rounded bg-light fw-bold small text-success">8. Perlakuan yang Sama</div></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
