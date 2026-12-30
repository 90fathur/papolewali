<?= $this->extend('layouts/frontend') ?>

<?= $this->section('content') ?>
<div class="py-4 bg-light border-bottom">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1 small">
                <li class="breadcrumb-item"><a href="<?= base_url('/') ?>" class="text-success text-decoration-none">Beranda</a></li>
                <li class="breadcrumb-item">Layanan Publik & Dumas</li>
                <li class="breadcrumb-item active" aria-current="page">Survei Pelayanan</li>
            </ol>
        </nav>
        <h2 class="fw-bold text-success font-serif mb-0">Survei Pelayanan Publik (SKM, SPAK, SPKP)</h2>
    </div>
</div>

<div class="container py-5">
    <?php $surveiUrl = !empty($settings['link_survei']) ? $settings['link_survei'] : 'https://survei.badilag.net/'; ?>
    <div class="alert alert-success border-success shadow-sm d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4" style="border-radius: 10px;">
        <div class="small">
            <strong class="d-block text-success"><i class="bi bi-globe me-1"></i> Portal Survei Resmi Ditjen Badilag MA RI</strong>
            <span class="text-muted">Pengisian survei kepuasan masyarakat resmi dapat dilakukan langsung melalui <code><?= esc($surveiUrl) ?></code>.</span>
        </div>
        <a href="<?= esc($surveiUrl) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-success btn-sm fw-bold">
            <i class="bi bi-box-arrow-up-right me-1"></i> Isi Survei di Badilag
        </a>
    </div>

    <div class="row g-4">
        <!-- Form Pengisian Survei Interaktif -->
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm p-4 h-100" style="border-radius: 12px;">
                <h5 class="fw-bold text-success mb-2"><i class="bi bi-star-fill text-warning me-2"></i> Formulir Penilaian Mandiri Masyarakat</h5>
                <p class="small text-muted mb-3">Mohon berikan penilaian objektif atas pelayanan yang Anda terima di Pengadilan Agama Polewali.</p>

                <form action="<?= base_url('layanan-publik/kirim-survei') ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="row g-2 mb-2">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Jenis Survei:</label>
                            <select name="jenis_survei" class="form-select form-select-sm">
                                <option value="SKM">Survei Kepuasan Masyarakat (SKM)</option>
                                <option value="SPAK">Survei Persepsi Anti Korupsi (SPAK)</option>
                                <option value="SPKP">Survei Persepsi Kualitas Pelayanan (SPKP)</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Nama Responden (Boleh Samaran):</label>
                            <input type="text" name="nama_responden" class="form-control form-control-sm" placeholder="Masyarakat / Inisial">
                        </div>
                    </div>

                    <div class="p-3 bg-light rounded border my-3">
                        <h6 class="fw-bold text-dark small mb-2">Penilaian Unsur Pelayanan (Skala 1 - 4):</h6>
                        <div class="mb-2">
                            <label class="small text-muted d-block">1. Kemudahan persyaratan pelayanan PTSP:</label>
                            <div class="d-flex gap-3 small">
                                <label><input type="radio" name="q1" value="4" checked> Sangat Baik</label>
                                <label><input type="radio" name="q1" value="3"> Baik</label>
                                <label><input type="radio" name="q1" value="2"> Cukup</label>
                                <label><input type="radio" name="q1" value="1"> Kurang</label>
                            </div>
                        </div>
                        <div class="mb-2">
                            <label class="small text-muted d-block">2. Kecepatan dan ketepatan waktu pelayanan:</label>
                            <div class="d-flex gap-3 small">
                                <label><input type="radio" name="q2" value="4" checked> Sangat Cepat</label>
                                <label><input type="radio" name="q2" value="3"> Cepat</label>
                                <label><input type="radio" name="q2" value="2"> Cukup</label>
                                <label><input type="radio" name="q2" value="1"> Lambat</label>
                            </div>
                        </div>
                        <div class="mb-2">
                            <label class="small text-muted d-block">3. Kesesuaian tarif dengan SK Panjar resmi (Bebas Pungli):</label>
                            <div class="d-flex gap-3 small">
                                <label><input type="radio" name="q3" value="4" checked> Sangat Sesuai</label>
                                <label><input type="radio" name="q3" value="3"> Sesuai</label>
                                <label><input type="radio" name="q3" value="2"> Cukup</label>
                                <label><input type="radio" name="q3" value="1"> Tidak Sesuai</label>
                            </div>
                        </div>
                        <div class="mb-2">
                            <label class="small text-muted d-block">4. Kesopanan, keramahan, dan integritas petugas:</label>
                            <div class="d-flex gap-3 small">
                                <label><input type="radio" name="q4" value="4" checked> Sangat Ramah</label>
                                <label><input type="radio" name="q4" value="3"> Ramah</label>
                                <label><input type="radio" name="q4" value="2"> Cukup</label>
                                <label><input type="radio" name="q4" value="1"> Kurang</label>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Saran dan Masukan untuk Perbaikan:</label>
                        <textarea name="saran" class="form-control form-control-sm" rows="2" placeholder="Tuliskan masukan Anda..."></textarea>
                    </div>

                    <button type="submit" class="btn btn-warning w-100 fw-bold py-2 text-dark">
                        <i class="bi bi-check2-circle me-1"></i> Kirim Penilaian Survei
                    </button>
                </form>
            </div>
        </div>

        <!-- Rekap Nilai SKM & SPAK -->
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm p-4 h-100" style="border-radius: 12px;">
                <h5 class="fw-bold text-dark mb-3"><i class="bi bi-award-fill text-warning me-2"></i> Nilai Indeks Survei Terbaru</h5>
                
                <div class="p-3 bg-success bg-opacity-10 rounded border border-success mb-3 text-center">
                    <span class="small text-success fw-bold text-uppercase d-block">Survei Kepuasan Masyarakat (SKM)</span>
                    <h2 class="fw-bold text-success my-1"><?= esc($settings['skm_nilai'] ?? '3.92') ?> / 4.00</h2>
                    <span class="badge bg-success">Mutu Pelayanan A (Sangat Baik)</span>
                </div>

                <div class="p-3 bg-primary bg-opacity-10 rounded border border-primary text-center mb-3">
                    <span class="small text-primary fw-bold text-uppercase d-block">Survei Persepsi Anti Korupsi (SPAK)</span>
                    <h2 class="fw-bold text-primary my-1"><?= esc($settings['spak_nilai'] ?? '3.96') ?> / 4.00</h2>
                    <span class="badge bg-primary">Sangat Bersih dari Korupsi</span>
                </div>

                <div class="p-3 bg-light rounded border small text-muted">
                    <i class="bi bi-info-circle me-1"></i> Data survei diperbarui secara berkala dan menjadi eviden wajib evaluasi SINOVA Badan Peradilan Agama.
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
