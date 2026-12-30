<?= $this->extend('layouts/frontend') ?>

<?= $this->section('content') ?>
<div class="py-4 bg-light border-bottom">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1 small">
                <li class="breadcrumb-item"><a href="<?= base_url('/') ?>" class="text-success text-decoration-none">Beranda</a></li>
                <li class="breadcrumb-item">Layanan Hukum</li>
                <li class="breadcrumb-item active" aria-current="page">Prosedur Berperkara</li>
            </ol>
        </nav>
        <h2 class="fw-bold text-success font-serif mb-0">Prosedur Berperkara di Pengadilan Agama</h2>
    </div>
</div>

<div class="container py-5">
    <?php
        $_dynPageSlug = 'prosedur';
        $_dynCustomActive = (($settings["page_{$_dynPageSlug}_mode"] ?? 'default') === 'custom')
            && trim(strip_tags((string) ($settings["page_{$_dynPageSlug}_konten"] ?? ''), '<img><iframe><table>')) !== '';
        echo view('frontend/partials/dynamic_page_content', ['pageSlug' => $_dynPageSlug, 'settings' => $settings ?? []]);
    ?>
    <?php if (!$_dynCustomActive): ?>
    <div class="row g-4">
        <div class="col-lg-3">
            <div class="nav flex-column nav-pills shadow-sm p-2 bg-white rounded" id="v-pills-tab" role="tablist" style="font-size: 0.85rem;">
                <button class="nav-link active text-start py-2" id="v-tk1-tab" data-bs-toggle="pill" data-bs-target="#v-tk1" type="button" role="tab">1. Tingkat Pertama</button>
                <button class="nav-link text-start py-2" id="v-banding-tab" data-bs-toggle="pill" data-bs-target="#v-banding" type="button" role="tab">2. Tingkat Banding</button>
                <button class="nav-link text-start py-2" id="v-kasasi-tab" data-bs-toggle="pill" data-bs-target="#v-kasasi" type="button" role="tab">3. Kasasi</button>
                <button class="nav-link text-start py-2" id="v-pk-tab" data-bs-toggle="pill" data-bs-target="#v-pk" type="button" role="tab">4. Peninjauan Kembali (PK)</button>
                <button class="nav-link text-start py-2" id="v-gs-tab" data-bs-toggle="pill" data-bs-target="#v-gs" type="button" role="tab">5. Gugatan Sederhana</button>
                <button class="nav-link text-start py-2" id="v-produk-tab" data-bs-toggle="pill" data-bs-target="#v-produk" type="button" role="tab">6. Pengambilan Produk Pengadilan</button>
            </div>
        </div>

        <div class="col-lg-9">
            <div class="tab-content card border-0 shadow-sm p-4" id="v-pills-tabContent" style="border-radius: 12px;">
                <!-- 1. Tingkat Pertama -->
                <div class="tab-pane fade show active" id="v-tk1" role="tabpanel">
                    <h5 class="fw-bold text-success mb-3">Prosedur Berperkara Tingkat Pertama</h5>
                    <ol class="small text-muted leading-relaxed">
                        <li class="mb-2"><strong>Pendaftaran:</strong> Penggugat/Pemohon mendaftarkan gugatan/permohonan secara mandiri melalui Meja PTSP atau secara elektronik melalui aplikasi <em>e-Court Mahkamah Agung</em>.</li>
                        <li class="mb-2"><strong>Pembayaran Panjar:</strong> Membayar taksiran panjar biaya perkara ke rekening kas peradilan (Virtual Account Bank BTN/BRI/BSI).</li>
                        <li class="mb-2"><strong>Penetapan Majelis & Hari Sidang:</strong> Ketua Pengadilan Agama Polewali menunjuk Majelis Hakim dan menetapkan hari persidangan pertama.</li>
                        <li class="mb-2"><strong>Pemanggilan Para Pihak:</strong> Jurusita/Jurusita Pengganti memanggil para pihak secara resmi dan patut atau melalui surat elektronik (e-Summons).</li>
                        <li class="mb-2"><strong>Proses Persidangan & Mediasi:</strong> Sidang pertama didahului upaya perdamaian melalui mediasi oleh Hakim Mediator bersertifikat.</li>
                    </ol>
                </div>

                <!-- 2. Banding -->
                <div class="tab-pane fade" id="v-banding" role="tabpanel">
                    <h5 class="fw-bold text-success mb-3">Prosedur Permohonan Banding</h5>
                    <p class="small text-muted">Permohonan banding diajukan kepada Pengadilan Tinggi Agama Sulawesi Barat melalui Pengadilan Agama Polewali dalam tenggang waktu 14 hari sejak putusan diucapkan atau diberitahukan secara sah.</p>
                </div>

                <!-- 3. Kasasi -->
                <div class="tab-pane fade" id="v-kasasi" role="tabpanel">
                    <h5 class="fw-bold text-success mb-3">Prosedur Permohonan Kasasi</h5>
                    <p class="small text-muted">Permohonan kasasi diajukan ke Mahkamah Agung RI melalui Panitera PA Polewali dalam tenggang waktu 14 hari kalender dengan menyertakan Memori Kasasi.</p>
                </div>

                <!-- 4. Peninjauan Kembali -->
                <div class="tab-pane fade" id="v-pk" role="tabpanel">
                    <h5 class="fw-bold text-success mb-3">Prosedur Peninjauan Kembali (PK)</h5>
                    <p class="small text-muted">Diajukan berdasarkan alasan novum (bukti baru) yang belum pernah diperiksa atau adanya pertentangan putusan dalam tenggang waktu 180 hari.</p>
                </div>

                <!-- 5. Gugatan Sederhana -->
                <div class="tab-pane fade" id="v-gs" role="tabpanel">
                    <h5 class="fw-bold text-success mb-3">Prosedur Gugatan Sederhana (Small Claim Court)</h5>
                    <p class="small text-muted">Tata cara pemeriksaan perkara sengketa ekonomi syariah dengan nilai gugatan materiil paling banyak Rp 500.000.000,- dengan proses penyelesaian paling lambat 25 hari kerja.</p>
                </div>

                <!-- 6. Pengambilan Produk Pengadilan -->
                <div class="tab-pane fade" id="v-produk" role="tabpanel">
                    <h5 class="fw-bold text-success mb-3">Prosedur Pengambilan Akta Cerai & Salinan Putusan</h5>
                    <p class="small text-muted">Para pihak dapat mengambil Akta Cerai atau Salinan Putusan/Penetapan di Meja Pengambilan Produk PTSP PA Polewali dengan membawa KTP Asli dan bukti pembayaran resmi, atau menggunakan inovasi <strong>SICEKATAN</strong>.</p>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
