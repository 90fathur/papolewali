<?= $this->extend('layouts/frontend') ?>

<?= $this->section('content') ?>
<div class="py-4 bg-light border-bottom">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1 small">
                <li class="breadcrumb-item"><a href="<?= base_url('/') ?>" class="text-success text-decoration-none">Beranda</a></li>
                <li class="breadcrumb-item">Profil Pengadilan</li>
                <li class="breadcrumb-item active" aria-current="page">Alamat dan Kontak</li>
            </ol>
        </nav>
        <h2 class="fw-bold text-success font-serif mb-0">Alamat dan Kontak Pengadilan</h2>
    </div>
</div>

<div class="container py-5">
    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm p-4 h-100" style="border-radius: 12px;">
                <h5 class="fw-bold text-success mb-3"><i class="bi bi-geo-alt-fill text-danger me-2"></i> Identitas Lokasi Kantor</h5>
                
                <!-- Detail Alamat Sesuai SK Dirjen Badilag Kriteria 1.5 -->
                <ul class="list-group list-group-flush mb-4 small">
                    <li class="list-group-item d-flex justify-content-between px-0">
                        <span class="text-muted">Nama Instansi:</span>
                        <strong class="text-end"><?= esc($settings['site_title'] ?? 'Pengadilan Agama Polewali Kelas I B') ?></strong>
                    </li>
                    <li class="list-group-item d-flex justify-content-between px-0">
                        <span class="text-muted">Jalan:</span>
                        <strong class="text-end"><?= esc($settings['alamat_jalan'] ?? 'Jl. H. Andi Depu No. 120') ?></strong>
                    </li>
                    <li class="list-group-item d-flex justify-content-between px-0">
                        <span class="text-muted">Kelurahan/Desa:</span>
                        <strong class="text-end"><?= esc($settings['alamat_kelurahan'] ?? 'Takatidung') ?></strong>
                    </li>
                    <li class="list-group-item d-flex justify-content-between px-0">
                        <span class="text-muted">Kecamatan:</span>
                        <strong class="text-end"><?= esc($settings['alamat_kecamatan'] ?? 'Polewali') ?></strong>
                    </li>
                    <li class="list-group-item d-flex justify-content-between px-0">
                        <span class="text-muted">Kabupaten:</span>
                        <strong class="text-end"><?= esc($settings['alamat_kabupaten'] ?? 'Polewali Mandar') ?></strong>
                    </li>
                    <li class="list-group-item d-flex justify-content-between px-0">
                        <span class="text-muted">Provinsi:</span>
                        <strong class="text-end"><?= esc($settings['alamat_provinsi'] ?? 'Sulawesi Barat') ?></strong>
                    </li>
                    <li class="list-group-item d-flex justify-content-between px-0">
                        <span class="text-muted">Kode Pos:</span>
                        <strong class="text-end"><?= esc($settings['kodepos'] ?? '91311') ?></strong>
                    </li>
                    <li class="list-group-item d-flex justify-content-between px-0">
                        <span class="text-muted">Nomor Telepon:</span>
                        <strong class="text-end"><?= esc($settings['telepon'] ?? '(0428) 21105') ?></strong>
                    </li>
                    <li class="list-group-item d-flex justify-content-between px-0">
                        <span class="text-muted">WhatsApp PTSP:</span>
                        <strong class="text-end text-success"><?= esc($settings['whatsapp_ptsp'] ?? '08114621105') ?></strong>
                    </li>
                    <li class="list-group-item d-flex justify-content-between px-0">
                        <span class="text-muted">Surat Elektronik (Email):</span>
                        <strong class="text-end"><?= esc($settings['email'] ?? 'pa.polewali@gmail.com') ?></strong>
                    </li>
                </ul>

                <div class="p-3 bg-light rounded border small">
                    <h6 class="fw-bold text-dark mb-1"><i class="bi bi-clock-history text-warning me-1"></i> Jam Buka Pelayanan PTSP</h6>
                    <p class="mb-0 text-muted"><?= esc($settings['jam_pelayanan'] ?? 'Senin - Kamis: 08.00 - 16.30 WITA | Jumat: 08.00 - 17.00 WITA') ?></p>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card border-0 shadow-sm p-4 h-100" style="border-radius: 12px;">
                <h5 class="fw-bold text-dark mb-3"><i class="bi bi-map-fill text-warning me-2"></i> Peta Lokasi Google Maps</h5>
                <div class="ratio ratio-16x9 rounded overflow-hidden border shadow-sm mb-3">
                    <?php if (!empty($settings['gmaps_embed'])): ?>
                        <iframe src="<?= esc($settings['gmaps_embed']) ?>" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    <?php else: ?>
                        <div class="d-flex align-items-center justify-content-center bg-light text-muted small">
                            <span><i class="bi bi-map me-1"></i> Peta lokasi belum diatur di Panel Admin.</span>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="text-center mt-2">
                    <a href="<?= esc(!empty($settings['gmaps_link']) ? $settings['gmaps_link'] : 'https://maps.google.com/?q=Pengadilan+Agama+Polewali') ?>" target="_blank" rel="noopener noreferrer" class="btn btn-outline-success btn-sm">
                        <i class="bi bi-box-arrow-up-right me-1"></i> Buka Petunjuk Arah di Google Maps
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
