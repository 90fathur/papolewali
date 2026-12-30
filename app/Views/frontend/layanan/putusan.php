<?= $this->extend('layouts/frontend') ?>

<?= $this->section('content') ?>
<div class="py-4 bg-light border-bottom">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1 small">
                <li class="breadcrumb-item"><a href="<?= base_url('/') ?>" class="text-success text-decoration-none">Beranda</a></li>
                <li class="breadcrumb-item">Layanan Hukum</li>
                <li class="breadcrumb-item active" aria-current="page">Direktori Putusan</li>
            </ol>
        </nav>
        <h2 class="fw-bold text-success font-serif mb-0">Direktori Putusan Mahkamah Agung RI</h2>
    </div>
</div>

<div class="container py-5">
    <?php
        $_dynPageSlug = 'putusan';
        $_dynCustomActive = (($settings["page_{$_dynPageSlug}_mode"] ?? 'default') === 'custom')
            && trim(strip_tags((string) ($settings["page_{$_dynPageSlug}_konten"] ?? ''), '<img><iframe><table>')) !== '';
        echo view('frontend/partials/dynamic_page_content', ['pageSlug' => $_dynPageSlug, 'settings' => $settings ?? []]);
    ?>
    <?php if (!$_dynCustomActive): ?>
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card border-0 shadow-sm p-4 text-center mb-4" style="border-radius: 12px;">
                <div class="mb-3">
                    <i class="bi bi-journal-bookmark-fill text-success display-3"></i>
                </div>
                <h4 class="fw-bold text-success mb-2 font-serif">Direktori Putusan Pengadilan Agama Polewali</h4>
                <p class="text-muted small mx-auto mb-4" style="max-width: 650px;">
                    Mahkamah Agung RI menyediakan akses penuh dan gratis bagi masyarakat luas untuk membaca dan mengunduh salinan putusan serta penetapan Pengadilan Agama Polewali yang telah berkekuatan hukum tetap (inkracht van gewijsde) dengan tetap memedomani prinsip anonimisasi informasi yang dikecualikan.
                </p>
                <div class="d-flex justify-content-center gap-2 mb-4">
                    <a href="<?= esc($settings['link_putusan'] ?? 'https://putusan3.mahkamahagung.go.id') ?>" target="_blank" class="btn btn-success fw-bold px-4 py-2">
                        <i class="bi bi-box-arrow-up-right me-1"></i> Buka Direktori Putusan PA Polewali
                    </a>
                </div>
                <div class="p-3 bg-light rounded text-start small border">
                    <h6 class="fw-bold text-dark mb-1"><i class="bi bi-shield-lock text-success me-1"></i> Kebijakan Anonimisasi (Samaran):</h6>
                    <p class="mb-0 text-muted">
                        Berdasarkan SK KMA Nomor 2-144/KMA/SK/VIII/2022, dalam perkara perdata khusus perkawinan dan anak di lingkungan Peradilan Agama, nama para pihak dan saksi-saksi disamarkan demi melindungi privasi kehormatan keluarga.
                    </p>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
