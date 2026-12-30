<?= $this->extend('layouts/frontend') ?>

<?= $this->section('content') ?>
<div class="py-4 bg-light border-bottom">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1 small">
                <li class="breadcrumb-item"><a href="<?= base_url('/') ?>" class="text-success text-decoration-none">Beranda</a></li>
                <li class="breadcrumb-item">Layanan Hukum</li>
                <li class="breadcrumb-item active" aria-current="page">Mediasi di Pengadilan</li>
            </ol>
        </nav>
        <h2 class="fw-bold text-success font-serif mb-0">Layanan Mediasi di Pengadilan Agama Polewali</h2>
    </div>
</div>

<div class="container py-5">
    <?php
        $_dynPageSlug = 'mediasi';
        $_dynCustomActive = (($settings["page_{$_dynPageSlug}_mode"] ?? 'default') === 'custom')
            && trim(strip_tags((string) ($settings["page_{$_dynPageSlug}_konten"] ?? ''), '<img><iframe><table>')) !== '';
        echo view('frontend/partials/dynamic_page_content', ['pageSlug' => $_dynPageSlug, 'settings' => $settings ?? []]);
    ?>
    <?php if (!$_dynCustomActive): ?>
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm p-4 mb-4" style="border-radius: 12px;">
                <h5 class="fw-bold text-success mb-3"><i class="bi bi-heartshake text-warning me-2"></i> Mediasi Berdasarkan Perma Nomor 1 Tahun 2016</h5>
                <p class="small text-muted leading-relaxed">
                    Mediasi adalah cara penyelesaian sengketa melalui proses perundingan untuk memperoleh kesepakatan Para Pihak dengan dibantu oleh Mediator. Setiap perkara perdata gugatan yang diajukan ke Pengadilan Agama Polewali wajib terlebih dahulu menempuh proses mediasi.
                </p>
                <div class="p-3 bg-light rounded border small mb-3">
                    <h6 class="fw-bold text-dark mb-2">Keuntungan Mediasi:</h6>
                    <ul class="mb-0 ps-3 text-muted">
                        <li>Proses perundingan bersifat tertutup, damai, dan rahasia (privasi terlindungi).</li>
                        <li>Para pihak bebas menentukan sendiri rumusan kesepakatan damai (win-win solution).</li>
                        <li>Waktu mediasi maksimal 30 hari dan dapat diperpanjang paling lama 30 hari.</li>
                        <li>Apabila mediasi berhasil, diterbitkan Akta Perdamaian yang berkekuatan hukum tetap (inkracht).</li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm p-4" style="border-radius: 12px;">
                <h5 class="fw-bold text-dark mb-3"><i class="bi bi-person-check text-success me-2"></i> Hakim Mediator Bersertifikat</h5>
                <ul class="list-group list-group-flush small">
                    <li class="list-group-item px-0">
                        <strong>M. Zaenal Fanani, S.H.I., M.H.</strong><br>
                        <small class="text-muted">Sertifikat Mediator Mahkamah Agung RI</small>
                    </li>
                    <li class="list-group-item px-0">
                        <strong>H. Ahmad Syarif, S.H.I.</strong><br>
                        <small class="text-muted">Sertifikat Mediator Mahkamah Agung RI</small>
                    </li>
                    <li class="list-group-item px-0">
                        <strong>Dra. Hj. Maryam, M.H.</strong><br>
                        <small class="text-muted">Hakim Mediator Senior</small>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
