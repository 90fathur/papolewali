<?= $this->extend('layouts/frontend') ?>

<?= $this->section('content') ?>
<div class="py-4 bg-light border-bottom">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1 small">
                <li class="breadcrumb-item"><a href="<?= base_url('/') ?>" class="text-success text-decoration-none">Beranda</a></li>
                <li class="breadcrumb-item">Layanan Hukum</li>
                <li class="breadcrumb-item active" aria-current="page">Panjar Biaya & SK Radius</li>
            </ol>
        </nav>
        <h2 class="fw-bold text-success font-serif mb-0">Rincian Panjar Biaya Perkara & SK Radius</h2>
    </div>
</div>

<div class="container py-5">
    <?php
        $_dynPageSlug = 'biaya_panjar';
        $_dynCustomActive = (($settings["page_{$_dynPageSlug}_mode"] ?? 'default') === 'custom')
            && trim(strip_tags((string) ($settings["page_{$_dynPageSlug}_konten"] ?? ''), '<img><iframe><table>')) !== '';
        echo view('frontend/partials/dynamic_page_content', ['pageSlug' => $_dynPageSlug, 'settings' => $settings ?? []]);
    ?>
    <?php if (!$_dynCustomActive): ?>
    <div class="row g-4">
        <!-- Kalkulator Simulasi Panjar Biaya Perkara -->
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm p-4 h-100" style="border-radius: 12px;">
                <h5 class="fw-bold text-success mb-3"><i class="bi bi-calculator-fill text-warning me-2"></i> Simulasi Kalkulator Panjar Biaya</h5>
                <p class="text-muted small">Hitung estimasi panjar biaya perkara secara mandiri berdasarkan jenis perkara dan domisili pihak.</p>
                
                <div class="mb-3">
                    <label class="form-label small fw-bold">Jenis Perkara:</label>
                    <select id="calc-jenis" class="form-select form-select-sm">
                        <option value="gugatan">Gugatan (Cerai Gugat, Waris, Harta Bersama)</option>
                        <option value="talak">Cerai Talak (Ada Ikrar Talak)</option>
                        <option value="permohonan">Permohonan (Itsbat Nikah, Dispensasi Kawin)</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold">Kecamatan Penggugat/Pemohon:</label>
                    <select id="calc-radius-p" class="form-select form-select-sm">
                        <option value="75000">Polewali, Wonomulyo, Matakali, Mapilli (Radius I - Rp 75.000)</option>
                        <option value="100000">Tinambung, Campalagian, Balanipa, Luyo, Tapango (Radius II - Rp 100.000)</option>
                        <option value="150000">Alu, Bulo, Matangnga (Radius III - Rp 150.000)</option>
                        <option value="200000">Tutar / Tubbi Taramanu (Radius Khusus - Rp 200.000)</option>
                    </select>
                </div>

                <div class="mb-3" id="group-tergugat">
                    <label class="form-label small fw-bold">Kecamatan Tergugat/Termohon:</label>
                    <select id="calc-radius-t" class="form-select form-select-sm">
                        <option value="75000">Polewali, Wonomulyo, Matakali, Mapilli (Radius I - Rp 75.000)</option>
                        <option value="100000" selected>Tinambung, Campalagian, Balanipa, Luyo, Tapango (Radius II - Rp 100.000)</option>
                        <option value="150000">Alu, Bulo, Matangnga (Radius III - Rp 150.000)</option>
                        <option value="200000">Tutar / Tubbi Taramanu (Radius Khusus - Rp 200.000)</option>
                        <option value="0">Ghaib / Tidak Diketahui Tempat Tinggal (Panggilan Koran/Web)</option>
                    </select>
                </div>

                <button type="button" class="btn btn-success w-100 fw-bold py-2 mt-2" onclick="hitungPanjar()">
                    <i class="bi bi-calculator me-1"></i> Hitung Estimasi Biaya
                </button>

                <div class="mt-4 p-3 bg-light rounded border text-center" id="hasil-kalkulator">
                    <span class="small text-muted d-block">Estimasi Panjar Biaya Perkara:</span>
                    <h3 class="fw-bold text-success my-1" id="total-biaya">Rp 650.000</h3>
                    <small class="text-muted" style="font-size: 0.72rem;">*Biaya akhir disesuaikan dengan jumlah pemanggilan riil di persidangan. Sisa panjar dikembalikan penuh.</small>
                </div>
            </div>
        </div>

        <!-- Tabel Komponen Panjar Biaya & SK Radius -->
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm p-4 mb-4" style="border-radius: 12px;">
                <h5 class="fw-bold text-dark mb-3"><i class="bi bi-card-checklist text-success me-2"></i> Komponen Baku Biaya Panjar Perkara</h5>
                <ul class="list-group list-group-flush small mb-4">
                    <li class="list-group-item d-flex justify-content-between">
                        <span>Biaya Pendaftaran (PNBP):</span>
                        <strong>Rp 30.000</strong>
                    </li>
                    <li class="list-group-item d-flex justify-content-between">
                        <span>Biaya Proses / Administrasi (PNBP):</span>
                        <strong>Rp 100.000</strong>
                    </li>
                    <li class="list-group-item d-flex justify-content-between">
                        <span>Biaya Redaksi Putusan:</span>
                        <strong>Rp 10.000</strong>
                    </li>
                    <li class="list-group-item d-flex justify-content-between">
                        <span>Biaya Meterai:</span>
                        <strong>Rp 10.000</strong>
                    </li>
                    <li class="list-group-item d-flex justify-content-between">
                        <span>Biaya Panggilan Sidang (Tergantung Radius Domisili):</span>
                        <strong>Sesuai SK Radius</strong>
                    </li>
                </ul>

                <h5 class="fw-bold text-dark mb-3"><i class="bi bi-geo-alt text-warning me-2"></i> SK Radius Pemanggilan Sidang PA Polewali</h5>
                <div class="table-responsive">
                    <table class="table table-sm table-bordered align-middle" style="font-size: 0.8rem;">
                        <thead class="table-success">
                            <tr>
                                <th>Zona Radius</th>
                                <th>Wilayah Kecamatan</th>
                                <th>Biaya / Panggilan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="fw-bold text-success">Radius I</td>
                                <td>Polewali, Wonomulyo, Matakali, Mapilli, Anreapi, Binuang</td>
                                <td class="fw-bold">Rp 75.000</td>
                            </tr>
                            <tr>
                                <td class="fw-bold text-primary">Radius II</td>
                                <td>Tinambung, Campalagian, Balanipa, Luyo, Limboro, Tapango</td>
                                <td class="fw-bold">Rp 100.000</td>
                            </tr>
                            <tr>
                                <td class="fw-bold text-warning">Radius III</td>
                                <td>Alu, Bulo, Matangnga</td>
                                <td class="fw-bold">Rp 150.000</td>
                            </tr>
                            <tr>
                                <td class="fw-bold text-danger">Radius Khusus</td>
                                <td>Tubbi Taramanu (Tutar) / Daerah Terpencil & Perbatasan</td>
                                <td class="fw-bold">Rp 200.000</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
function hitungPanjar() {
    const jenis = document.getElementById('calc-jenis').value;
    const radP = parseInt(document.getElementById('calc-radius-p').value);
    const radT = parseInt(document.getElementById('calc-radius-t').value);

    let pnbp = 30000 + 100000 + 10000 + 10000; // Pendaftaran + Proses + Redaksi + Meterai = 150.000
    let panggilan = 0;

    if (jenis === 'permohonan') {
        panggilan = radP * 2; // Panggilan pemohon 2 kali
    } else if (jenis === 'talak') {
        panggilan = (radP * 3) + (radT * 4); // Pemohon 3x, Termohon 4x (termasuk sidang ikrar)
    } else {
        panggilan = (radP * 2) + (radT * 3); // Penggugat 2x, Tergugat 3x
    }

    let total = pnbp + panggilan;
    document.getElementById('total-biaya').textContent = 'Rp ' + total.toLocaleString('id-ID');
}
</script>
<?= $this->endSection() ?>
