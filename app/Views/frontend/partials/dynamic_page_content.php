<?php
/**
 * Partial reusable untuk menampilkan konten & lampiran halaman dinamis dari `/admin/halaman`.
 *
 * Variabel input:
 *   - $pageSlug (string): key slug di HalamanController::$pages
 *   - $settings (array): seluruh key-value dari tabel settings
 *
 * Jika mode === 'custom' dan konten tidak kosong, file view pemanggil menampilkan blok ini
 * dan melewati tampilan bawaan. Lampiran PDF/Gambar selalu tampil jika diunggah.
 */
$dynMode     = (string) ($settings["page_{$pageSlug}_mode"] ?? 'default');
$dynJudul    = trim((string) ($settings["page_{$pageSlug}_judul"] ?? ''));
$dynKonten   = (string) ($settings["page_{$pageSlug}_konten"] ?? '');
$dynLampiran = (string) ($settings["page_{$pageSlug}_lampiran"] ?? '');
$dynLabel    = trim((string) ($settings["page_{$pageSlug}_lampiran_label"] ?? ''));

$dynHasCustom   = $dynMode === 'custom' && trim(strip_tags($dynKonten, '<img><iframe><table>')) !== '';
$dynHasLampiran = $dynLampiran !== '' && is_file(FCPATH . $dynLampiran);
$dynExt         = $dynHasLampiran ? strtolower(pathinfo($dynLampiran, PATHINFO_EXTENSION)) : '';
$dynIsPdf       = $dynExt === 'pdf';
$dynLampiranUrl = $dynHasLampiran ? base_url($dynLampiran) : '';
?>

<?php if ($dynHasCustom): ?>
    <div class="card border-0 shadow-sm p-4 mb-4" style="border-radius: 12px;">
        <?php if ($dynJudul !== ''): ?>
            <h4 class="fw-bold text-success font-serif mb-3 pb-2 border-bottom"><?= esc($dynJudul) ?></h4>
        <?php endif; ?>
        <div class="dynamic-page-content" style="line-height: 1.75; color: #334155;">
            <?= $dynKonten ?>
        </div>
    </div>
<?php endif; ?>

<?php if ($dynHasLampiran): ?>
    <div class="card border-0 shadow-sm p-4 mb-4" style="border-radius: 12px;">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <h5 class="fw-bold text-success mb-0">
                <i class="bi <?= $dynIsPdf ? 'bi-file-earmark-pdf-fill text-danger' : 'bi-image text-success' ?> me-2"></i>
                <?= esc($dynLabel !== '' ? $dynLabel : 'Lampiran Resmi') ?>
            </h5>
            <div class="d-flex gap-2">
                <a href="<?= esc($dynLampiranUrl) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-outline-success btn-sm">
                    <i class="bi bi-box-arrow-up-right me-1"></i> Buka Penuh
                </a>
                <a href="<?= esc($dynLampiranUrl) ?>" download class="btn btn-success btn-sm">
                    <i class="bi bi-download me-1"></i> Unduh
                </a>
            </div>
        </div>
        <?php if ($dynIsPdf): ?>
            <div class="border rounded overflow-hidden shadow-sm">
                <iframe src="<?= esc($dynLampiranUrl) ?>" style="width: 100%; height: 640px; border: 0;" title="<?= esc($dynLabel !== '' ? $dynLabel : 'Lampiran PDF') ?>"></iframe>
            </div>
        <?php else: ?>
            <div class="text-center bg-light border rounded p-2">
                <img src="<?= esc($dynLampiranUrl) ?>" alt="<?= esc($dynLabel !== '' ? $dynLabel : 'Lampiran Gambar') ?>" class="img-fluid rounded shadow-sm" style="max-height: 680px; object-fit: contain;">
            </div>
        <?php endif; ?>
    </div>
<?php endif; ?>
