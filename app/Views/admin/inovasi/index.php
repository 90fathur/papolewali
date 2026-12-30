<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h5 class="fw-bold mb-0 text-dark" style="font-size: 13.5px;"><i class="bi bi-lightbulb text-warning me-1"></i> Manajemen Inovasi Layanan Satker</h5>
        <small class="text-muted" style="font-size: 11px;">Publikasi aplikasi inovasi digital mandiri (SICEKATAN, e-Hadir, e-Cuti, dll.)</small>
    </div>
    <button class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambahInovasi">
        <i class="bi bi-plus-lg me-1"></i> Tambah Inovasi Baru
    </button>
</div>

<div class="card">
    <div class="card-header">
        <span>Daftar Inovasi Satuan Kerja</span>
        <span class="badge bg-secondary"><?= count($inovasi) ?> Inovasi</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Singkatan</th>
                        <th>Nama Aplikasi</th>
                        <th>Deskripsi</th>
                        <th>Ikon Bootstrap</th>
                        <th>URL Tautan</th>
                        <th style="width: 55px;" class="text-center">Urut</th>
                        <th style="width: 90px;" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($inovasi as $i): ?>
                        <tr>
                            <td class="fw-bold text-success"><?= esc($i['singkatan']) ?></td>
                            <td class="fw-semibold text-dark"><?= esc($i['nama_aplikasi']) ?></td>
                            <td class="small text-muted"><?= character_limiter(esc($i['deskripsi']), 50) ?></td>
                            <td><i class="bi <?= esc($i['icon']) ?> text-success me-1"></i><code><?= esc($i['icon']) ?></code></td>
                            <td class="text-muted" style="font-size: 10.5px; max-width: 180px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;"><?= esc($i['url_aplikasi']) ?></td>
                            <td class="text-center text-muted"><?= (int) ($i['urutan'] ?? 1) ?></td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-1">
                                    <button type="button"
                                        class="btn btn-xs btn-outline-primary btn-edit-inovasi"
                                        title="Edit Inovasi"
                                        data-id="<?= (int) $i['id'] ?>"
                                        data-singkatan="<?= esc($i['singkatan'], 'attr') ?>"
                                        data-nama="<?= esc($i['nama_aplikasi'], 'attr') ?>"
                                        data-deskripsi="<?= esc($i['deskripsi'], 'attr') ?>"
                                        data-icon="<?= esc($i['icon'] ?? 'bi-laptop', 'attr') ?>"
                                        data-url="<?= esc($i['url_aplikasi'] ?? '', 'attr') ?>"
                                        data-urutan="<?= (int) ($i['urutan'] ?? 1) ?>">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>
                                    <a href="<?= base_url('admin/inovasi/delete/' . $i['id']) ?>" class="btn btn-xs btn-outline-danger" title="Hapus" onclick="return confirm('Hapus inovasi ini?');"><i class="bi bi-trash"></i></a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah Inovasi -->
<div class="modal fade" id="modalTambahInovasi" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="<?= base_url('admin/inovasi/store') ?>" method="post">
                <?= csrf_field() ?>
                <div class="modal-header py-2">
                    <h6 class="modal-title fw-bold" style="font-size: 12.5px;">Tambah Inovasi Layanan</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-2 mb-2">
                        <div class="col-4">
                            <label class="form-label">Singkatan:</label>
                            <input type="text" name="singkatan" class="form-control" required placeholder="e-Hadir">
                        </div>
                        <div class="col-8">
                            <label class="form-label">Nama Lengkap Aplikasi:</label>
                            <input type="text" name="nama_aplikasi" class="form-control" required placeholder="Aplikasi Absensi Rapat">
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Deskripsi Inovasi:</label>
                        <textarea name="deskripsi" class="form-control" rows="4" required placeholder="Jelaskan manfaat inovasi bagi masyarakat..."></textarea>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-5">
                            <label class="form-label">Ikon Bootstrap:</label>
                            <input type="text" name="icon" class="form-control" value="bi-laptop" placeholder="bi-patch-check">
                        </div>
                        <div class="col-5">
                            <label class="form-label">URL / Tautan Aplikasi:</label>
                            <input type="text" name="url_aplikasi" class="form-control" required value="/inovasi">
                        </div>
                        <div class="col-2">
                            <label class="form-label">Urut:</label>
                            <input type="number" name="urutan" class="form-control" value="<?= count($inovasi) + 1 ?>" min="1">
                        </div>
                    </div>
                </div>
                <div class="modal-footer py-2">
                    <button type="button" class="btn btn-secondary btn-xs" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success btn-xs"><i class="bi bi-save me-1"></i> Simpan Inovasi</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit Inovasi -->
<div class="modal fade" id="modalEditInovasi" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="formEditInovasi" action="" method="post">
                <?= csrf_field() ?>
                <div class="modal-header py-2">
                    <h6 class="modal-title fw-bold" style="font-size: 12.5px;"><i class="bi bi-pencil-square text-primary me-1"></i> Edit Inovasi Layanan</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-2 mb-2">
                        <div class="col-4">
                            <label class="form-label">Singkatan:</label>
                            <input type="text" name="singkatan" id="editInovSingkatan" class="form-control" required>
                        </div>
                        <div class="col-8">
                            <label class="form-label">Nama Lengkap Aplikasi:</label>
                            <input type="text" name="nama_aplikasi" id="editInovNama" class="form-control" required>
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Deskripsi Inovasi:</label>
                        <textarea name="deskripsi" id="editInovDeskripsi" class="form-control" rows="5" required></textarea>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-5">
                            <label class="form-label">Ikon Bootstrap:</label>
                            <input type="text" name="icon" id="editInovIcon" class="form-control" placeholder="bi-laptop">
                        </div>
                        <div class="col-5">
                            <label class="form-label">URL / Tautan Aplikasi:</label>
                            <input type="text" name="url_aplikasi" id="editInovUrl" class="form-control" required>
                        </div>
                        <div class="col-2">
                            <label class="form-label">Urut:</label>
                            <input type="number" name="urutan" id="editInovUrutan" class="form-control" min="1">
                        </div>
                    </div>
                </div>
                <div class="modal-footer py-2">
                    <button type="button" class="btn btn-secondary btn-xs" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-xs"><i class="bi bi-save me-1"></i> Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const modalEl = document.getElementById('modalEditInovasi');
    if (!modalEl) return;
    const editModal = new bootstrap.Modal(modalEl);
    const baseUpdateUrl = '<?= base_url('admin/inovasi/update/') ?>';

    document.querySelectorAll('.btn-edit-inovasi').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const d = this.dataset;
            document.getElementById('formEditInovasi').action = baseUpdateUrl + d.id;
            document.getElementById('editInovSingkatan').value = d.singkatan || '';
            document.getElementById('editInovNama').value = d.nama || '';
            document.getElementById('editInovDeskripsi').value = d.deskripsi || '';
            document.getElementById('editInovIcon').value = d.icon || 'bi-laptop';
            document.getElementById('editInovUrl').value = d.url || '';
            document.getElementById('editInovUrutan').value = d.urutan || '1';
            editModal.show();
        });
    });
});
</script>

<?= $this->endSection() ?>
