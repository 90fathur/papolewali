<?= $this->extend('layouts/frontend') ?>

<?= $this->section('content') ?>
<div class="py-4 bg-light border-bottom">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1 small">
                <li class="breadcrumb-item"><a href="<?= base_url('/') ?>" class="text-success text-decoration-none">Beranda</a></li>
                <li class="breadcrumb-item">Profil Pengadilan</li>
                <li class="breadcrumb-item active" aria-current="page">Wilayah Yurisdiksi</li>
            </ol>
        </nav>
        <h2 class="fw-bold text-success font-serif mb-0">Wilayah Yurisdiksi Pengadilan Agama Polewali</h2>
    </div>
</div>

<div class="container py-5">
    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm p-4 mb-4" style="border-radius: 12px;">
                <h5 class="fw-bold text-success mb-3"><i class="bi bi-geo-alt-fill text-danger me-2"></i> Cakupan 16 Kecamatan Kabupaten Polewali Mandar</h5>
                <p class="text-muted small leading-relaxed">
                    Wilayah hukum Pengadilan Agama Polewali Kelas I B meliputi seluruh daerah administratif <strong>Kabupaten Polewali Mandar, Provinsi Sulawesi Barat</strong> dengan luas wilayah daratan sekitar 2.022,30 km², terbagi ke dalam <strong>16 Kecamatan</strong> serta 167 Desa dan Kelurahan.
                </p>
                <div class="table-responsive">
                    <table class="table table-sm table-striped align-middle" style="font-size: 0.83rem;">
                        <thead class="table-success">
                            <tr>
                                <th>No</th>
                                <th>Kecamatan</th>
                                <th>Luas Wilayah</th>
                                <th>Jumlah Desa/Kel</th>
                                <th>Jarak dari Kantor</th>
                                <th>Zona Radius</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($kecamatan as $idx => $k): ?>
                                <tr>
                                    <td><?= $idx + 1 ?></td>
                                    <td class="fw-bold text-success"><?= esc($k['nama']) ?></td>
                                    <td><?= esc($k['luas']) ?></td>
                                    <td><?= esc($k['desa']) ?></td>
                                    <td><?= esc($k['jarak']) ?></td>
                                    <td>
                                        <span class="badge <?= $k['radius'] === 'Radius I' ? 'bg-success' : ($k['radius'] === 'Radius II' ? 'bg-primary' : 'bg-warning text-dark') ?>">
                                            <?= esc($k['radius']) ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card border-0 shadow-sm p-4 sticky-top" style="top: 80px; border-radius: 12px;">
                <h5 class="fw-bold text-dark mb-3"><i class="bi bi-map-fill text-warning me-2"></i> Peta Wilayah Geografis</h5>
                <div id="jurisdictionDetailMap" style="height: 340px; width: 100%; border-radius: 8px;" class="border mb-3"></div>
                <?php
                    $wyTitle = $settings['site_title'] ?? 'Pengadilan Agama Polewali Kelas I B';
                    $wyJalan = trim($settings['alamat_jalan'] ?? 'Jl. H. Andi Depu No. 120');
                    $wyKel   = trim($settings['alamat_kelurahan'] ?? 'Takatidung');
                    $wyKec   = trim($settings['alamat_kecamatan'] ?? 'Kecamatan Polewali');
                    $wyKab   = trim($settings['alamat_kabupaten'] ?? 'Kabupaten Polewali Mandar');
                    $wyProv  = trim($settings['alamat_provinsi'] ?? 'Sulawesi Barat');
                    $wyKode  = trim($settings['kodepos'] ?? '91311');
                    $wyKecLabel = stripos($wyKec, 'kec') === 0 ? $wyKec : 'Kec. ' . $wyKec;
                    $wyAlamatLengkap = $wyJalan
                        . ($wyKel !== '' ? ', Kel. ' . $wyKel : '')
                        . ($wyKec !== '' ? ', ' . $wyKecLabel : '')
                        . ($wyKab !== '' ? ', ' . $wyKab : '')
                        . ($wyProv !== '' ? ', ' . $wyProv : '')
                        . ($wyKode !== '' ? ' ' . $wyKode : '');
                    $wyLat = is_numeric($settings['map_lat'] ?? null) ? (float) $settings['map_lat'] : -3.4321;
                    $wyLng = is_numeric($settings['map_lng'] ?? null) ? (float) $settings['map_lng'] : 119.3456;
                ?>
                <div class="p-3 bg-light rounded border small">
                    <h6 class="fw-bold text-success mb-2"><i class="bi bi-pin-map-fill text-danger me-1"></i> Titik Kantor PA Polewali</h6>
                    <p class="text-muted mb-1"><strong>Alamat:</strong> <?= esc($wyAlamatLengkap) ?></p>
                    <p class="text-muted mb-0"><strong>Koordinat:</strong> <?= esc((string) $wyLat) ?> Latitude, <?= esc((string) $wyLng) ?> Longitude</p>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    const wyDetailLat = <?= json_encode($wyLat) ?>;
    const wyDetailLng = <?= json_encode($wyLng) ?>;
    const wyDetailPopup = <?= json_encode('<b>' . esc($wyTitle) . '</b><br>' . esc($wyJalan . ($wyKel !== '' ? ', Kel. ' . $wyKel : ''))) ?>;

    const mapDetail = L.map('jurisdictionDetailMap').setView([wyDetailLat, wyDetailLng], 10);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(mapDetail);

    // Marker Kantor Utama
    L.marker([wyDetailLat, wyDetailLng]).addTo(mapDetail)
        .bindPopup(wyDetailPopup)
        .openPopup();

    // Kecamatan sentral perwakilan
    const kecamatanCoords = [
        { name: "Tinambung", lat: -3.5135, lng: 119.0620 },
        { name: "Wonomulyo", lat: -3.4560, lng: 119.2340 },
        { name: "Campalagian", lat: -3.4880, lng: 119.1450 },
        { name: "Tutar (Tubbi Taramanu)", lat: -3.2200, lng: 119.2100 },
        { name: "Matangnga", lat: -3.1500, lng: 119.3200 }
    ];

    kecamatanCoords.forEach(function(k) {
        L.circleMarker([k.lat, k.lng], {
            radius: 6,
            fillColor: "#056e4f",
            color: "#ffffff",
            weight: 2,
            opacity: 1,
            fillOpacity: 0.8
        }).addTo(mapDetail).bindPopup('Kecamatan ' + k.name);
    });
</script>
<?= $this->endSection() ?>
