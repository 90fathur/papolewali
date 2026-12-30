<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h5 class="fw-bold mb-0 text-dark" style="font-size: 13.5px;">
            <i class="bi bi-pencil-square text-success me-1"></i> Edit Halaman: <?= esc($meta['label']) ?>
        </h5>
        <small class="text-muted" style="font-size: 11px;">
            Menu: <strong><?= esc($meta['group']) ?></strong> &bull; URL Publik: <code>/<?= esc($meta['url']) ?></code>
        </small>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="<?= base_url($meta['url']) ?>" target="_blank" class="btn btn-outline-success btn-sm">
            <i class="bi bi-box-arrow-up-right me-1"></i> Lihat Halaman
        </a>
        <a href="<?= base_url('admin/halaman') ?>" class="btn btn-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <span><i class="bi bi-file-earmark-richtext text-success me-1"></i> Editor Konten &amp; Lampiran Dinamis</span>
        <span class="badge <?= $mode === 'custom' ? 'bg-success' : 'bg-secondary' ?>">
            <?= $mode === 'custom' ? 'Mode: Kustom Dinamis' : 'Mode: Bawaan Sistem' ?>
        </span>
    </div>
    <div class="card-body">
        <form action="<?= base_url('admin/halaman/update/' . $slug) ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>

            <div class="p-3 mb-3 border rounded bg-light">
                <label class="form-label fw-bold text-dark d-block mb-2">Mode Tampilan Halaman:</label>
                <div class="d-flex flex-wrap gap-4">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="mode" id="modeDefault" value="default" <?= $mode !== 'custom' ? 'checked' : '' ?>>
                        <label class="form-check-label" for="modeDefault" style="font-size: 11.5px;">
                            <strong>Gunakan Desain Bawaan Sistem</strong>
                            <small class="text-muted d-block">Menampilkan tata letak bawaan (lampiran PDF/gambar di bawah tetap muncul jika diunggah).</small>
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="mode" id="modeCustom" value="custom" <?= $mode === 'custom' ? 'checked' : '' ?>>
                        <label class="form-check-label" for="modeCustom" style="font-size: 11.5px;">
                            <strong>Tampilkan Konten Kustom (Editor)</strong>
                            <small class="text-muted d-block">Mengganti isi halaman dengan konten yang Anda tulis pada editor di bawah ini.</small>
                        </label>
                    </div>
                </div>
            </div>

            <div class="mb-2">
                <label class="form-label">Judul Bagian / Subjudul (Opsional):</label>
                <input type="text" name="judul" class="form-control" value="<?= esc($judul) ?>" placeholder="Contoh: <?= esc($meta['label']) ?> Tahun <?= date('Y') ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Isi Konten Halaman (Rich Text Editor):</label>
                <textarea name="konten" class="form-control text-editor" rows="10"><?= $konten ?></textarea>
                <small class="text-muted d-block mt-1" style="font-size: 10.5px;">
                    <i class="bi bi-info-circle text-primary"></i> Anda dapat membuat paragraf, daftar, tabel, tautan, maupun menyisipkan gambar. Jangan lupa pilih mode <strong>Tampilkan Konten Kustom (Editor)</strong> agar konten ini muncul menggantikan isi bawaan.
                </small>
            </div>

            <!-- Lampiran PDF / Gambar -->
            <?php
                $hasLampiran = $lampiran !== '' && is_file(FCPATH . $lampiran);
                $lampiranExt = $hasLampiran ? strtolower(pathinfo($lampiran, PATHINFO_EXTENSION)) : '';
            ?>
            <div class="p-3 mb-3 border rounded bg-light">
                <h6 class="fw-bold text-dark mb-2" style="font-size: 11.5px;">
                    <i class="bi bi-paperclip text-danger me-1"></i> Lampiran Dokumen / Infografis (Opsional)
                </h6>
                <div class="row g-2 align-items-center">
                    <div class="col-md-6">
                        <label class="form-label mb-1">Unggah File (PDF / PNG / JPG / WEBP, maks. 5 MB):</label>
                        <input type="file" name="lampiran_file" class="form-control form-control-sm" accept="application/pdf, image/png, image/jpeg, image/webp">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label mb-1">Judul / Label Lampiran:</label>
                        <input type="text" name="lampiran_label" class="form-control form-control-sm" value="<?= esc($lampiranLabel) ?>" placeholder="Contoh: SK Radius Panjar Biaya Terbaru Tahun <?= date('Y') ?>">
                    </div>
                </div>
                <?php if ($hasLampiran): ?>
                    <div class="mt-2 pt-2 border-top d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <div class="small">
                            <span class="badge <?= $lampiranExt === 'pdf' ? 'bg-danger' : 'bg-info text-dark' ?> me-1"><?= strtoupper($lampiranExt) ?></span>
                            <a href="<?= base_url(esc($lampiran)) ?>" target="_blank" class="text-decoration-none fw-semibold">
                                <?= esc($lampiranLabel !== '' ? $lampiranLabel : basename($lampiran)) ?>
                            </a>
                        </div>
                        <div class="form-check mb-0">
                            <input class="form-check-input" type="checkbox" name="hapus_lampiran" value="1" id="hapusLampiranCheck">
                            <label class="form-check-label text-danger" for="hapusLampiranCheck" style="font-size: 11px;">Hapus lampiran saat ini</label>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                <a href="<?= base_url('admin/halaman/reset/' . $slug) ?>" class="btn btn-outline-danger btn-sm" onclick="return confirm('Kembalikan halaman ini ke konten bawaan sistem? Konten kustom &amp; lampiran akan dihapus.');">
                    <i class="bi bi-arrow-counterclockwise me-1"></i> Reset ke Bawaan
                </a>
                <button type="submit" class="btn btn-success fw-bold px-4">
                    <i class="bi bi-save me-1"></i> Simpan Perubahan Halaman
                </button>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>
