<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h5 class="fw-bold mb-0 text-dark" style="font-size: 13.5px;"><i class="bi bi-people text-success me-1"></i> Manajemen Aparatur & Profil Pimpinan</h5>
        <small class="text-muted" style="font-size: 11px;">Data pimpinan, hakim, kepaniteraan, dan kesekretariatan (Kriteria 3.1 SK Dirjen Badilag)</small>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="<?= base_url('admin/pengaturan#struktur-organisasi') ?>" class="btn btn-outline-success btn-sm">
            <i class="bi bi-diagram-3-fill me-1"></i> Upload Bagan Struktur
        </a>
        <button class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambahPegawai">
            <i class="bi bi-person-plus-fill me-1"></i> Tambah Aparatur
        </button>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <span>Daftar Aparatur Sipil Negara</span>
        <span class="badge bg-secondary"><?= count($pegawai) ?> Pegawai</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th style="width: 55px;" class="text-center">Foto</th>
                        <th>Nama & Gelar</th>
                        <th>NIP</th>
                        <th>Jabatan</th>
                        <th>Kategori</th>
                        <th>Pangkat / Gol</th>
                        <th>Pendidikan</th>
                        <th style="width: 55px;" class="text-center">Urut</th>
                        <th style="width: 90px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($pegawai as $p): ?>
                        <?php
                            $fotoFile = (string) ($p['foto'] ?? '');
                            $hasFoto = $fotoFile !== '' && is_file(FCPATH . 'uploads/pegawai/' . $fotoFile);
                            $fotoUrl = $hasFoto ? base_url('uploads/pegawai/' . $fotoFile) : '';
                            if (!$hasFoto && ($p['kategori'] ?? '') === 'Pimpinan' && stripos((string) ($p['jabatan'] ?? ''), 'ketua') !== false && stripos((string) ($p['jabatan'] ?? ''), 'wakil') === false) {
                                $kf = (string) ($settings['ketua_foto'] ?? '');
                                if ($kf !== '' && is_file(FCPATH . $kf)) {
                                    $hasFoto = true;
                                    $fotoUrl = base_url($kf);
                                }
                            }
                        ?>
                        <tr>
                            <td class="text-center">
                                <?php if ($hasFoto): ?>
                                    <img src="<?= esc($fotoUrl) ?>"
                                         alt="<?= esc($p['nama']) ?>"
                                         title="Klik untuk memperbesar foto"
                                         class="rounded-circle border foto-admin-zoom"
                                         data-foto-src="<?= esc($fotoUrl, 'attr') ?>"
                                         data-foto-nama="<?= esc($p['nama'], 'attr') ?>"
                                         data-foto-jabatan="<?= esc($p['jabatan'] ?? '', 'attr') ?>"
                                         style="width: 34px; height: 34px; object-fit: cover; object-position: top center; cursor: zoom-in;">
                                <?php else: ?>
                                    <span class="rounded-circle bg-light border text-secondary d-inline-flex align-items-center justify-content-center" style="width: 34px; height: 34px; font-size: 14px;">
                                        <i class="bi bi-person-fill"></i>
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="fw-bold text-dark"><?= esc($p['nama']) ?></td>
                            <td class="text-muted" style="font-size: 10.5px;"><?= esc($p['nip']) ?></td>
                            <td><span class="badge bg-light text-dark border"><?= esc($p['jabatan']) ?></span></td>
                            <td><span class="badge bg-success"><?= esc($p['kategori']) ?></span></td>
                            <td><?= esc($p['pangkat_gol']) ?></td>
                            <td class="small text-muted"><?= esc($p['pendidikan_terakhir']) ?></td>
                            <td class="text-center text-muted"><?= (int) ($p['urutan'] ?? 1) ?></td>
                            <td>
                                <div class="d-flex gap-1">
                                    <button type="button"
                                        class="btn btn-xs btn-outline-primary btn-edit-pegawai"
                                        title="Edit & Upload Foto"
                                        data-id="<?= (int) $p['id'] ?>"
                                        data-nama="<?= esc($p['nama'], 'attr') ?>"
                                        data-nip="<?= esc($p['nip'] ?? '', 'attr') ?>"
                                        data-jabatan="<?= esc($p['jabatan'] ?? '', 'attr') ?>"
                                        data-kategori="<?= esc($p['kategori'] ?? 'Pimpinan', 'attr') ?>"
                                        data-pangkat="<?= esc($p['pangkat_gol'] ?? '', 'attr') ?>"
                                        data-pendidikan="<?= esc($p['pendidikan_terakhir'] ?? '', 'attr') ?>"
                                        data-tmt-jabatan="<?= esc($p['tmt_jabatan'] ?? '', 'attr') ?>"
                                        data-riwayat="<?= esc($p['riwayat_jabatan'] ?? '', 'attr') ?>"
                                        data-urutan="<?= (int) ($p['urutan'] ?? 1) ?>"
                                        data-foto-url="<?= esc($fotoUrl, 'attr') ?>"
                                        data-has-foto="<?= $hasFoto ? '1' : '0' ?>">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>
                                    <a href="<?= base_url('admin/pegawai/delete/' . $p['id']) ?>" class="btn btn-xs btn-outline-danger" title="Hapus" onclick="return confirm('Hapus data pegawai ini?');"><i class="bi bi-trash"></i></a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah Pegawai -->
<div class="modal fade" id="modalTambahPegawai" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="<?= base_url('admin/pegawai/store') ?>" method="post" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <div class="modal-header py-2">
                    <h6 class="modal-title fw-bold" style="font-size: 12.5px;">Tambah Aparatur Baru</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="p-2 mb-2 border rounded bg-light d-flex align-items-center gap-3">
                        <div class="rounded-circle border bg-white d-flex align-items-center justify-content-center overflow-hidden flex-shrink-0" style="width: 58px; height: 58px;">
                            <img id="tambahFotoPreview" src="" alt="" class="d-none" style="width: 100%; height: 100%; object-fit: cover; object-position: top center;">
                            <i id="tambahFotoIcon" class="bi bi-person-fill text-secondary fs-3"></i>
                        </div>
                        <div class="flex-grow-1">
                            <label class="form-label mb-1">Foto Aparatur (Opsional):</label>
                            <input type="file" name="foto_file" class="form-control form-control-sm" accept="image/png, image/jpeg, image/webp" onchange="previewPegawaiFoto(this, 'tambahFotoPreview', 'tambahFotoIcon')">
                            <small class="text-muted" style="font-size: 10px;">Format JPG, PNG, atau WEBP (maks. 2 MB).</small>
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Nama Lengkap & Gelar:</label>
                        <input type="text" name="nama" class="form-control" required placeholder="Contoh: Akbar Ali, S.H.I.">
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-6">
                            <label class="form-label">Nomor Induk Pegawai (NIP):</label>
                            <input type="text" name="nip" class="form-control" placeholder="198xxxx...">
                        </div>
                        <div class="col-6">
                            <label class="form-label">Kategori Jabatan:</label>
                            <select name="kategori" class="form-select">
                                <option value="Pimpinan">Pimpinan</option>
                                <option value="Hakim">Hakim</option>
                                <option value="Kepaniteraan">Kepaniteraan</option>
                                <option value="Kesekretariatan">Kesekretariatan</option>
                            </select>
                        </div>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-9">
                            <label class="form-label">Nama Jabatan:</label>
                            <input type="text" name="jabatan" class="form-control" required placeholder="Contoh: Panitera Muda Permohonan">
                        </div>
                        <div class="col-3">
                            <label class="form-label">Urutan:</label>
                            <input type="number" name="urutan" class="form-control" value="<?= count($pegawai) + 1 ?>" min="1">
                        </div>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-6">
                            <label class="form-label">Pangkat / Golongan:</label>
                            <input type="text" name="pangkat_gol" class="form-control" placeholder="Penata Tk. I (III/d)">
                        </div>
                        <div class="col-6">
                            <label class="form-label">Pendidikan Terakhir:</label>
                            <input type="text" name="pendidikan_terakhir" class="form-control" placeholder="S1 Hukum / S2 Magister">
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Riwayat Singkat Jabatan:</label>
                        <textarea name="riwayat_jabatan" class="form-control" rows="2" placeholder="Riwayat penugasan..."></textarea>
                    </div>
                </div>
                <div class="modal-footer py-2">
                    <button type="button" class="btn btn-secondary btn-xs" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success btn-xs"><i class="bi bi-save me-1"></i> Simpan Data Aparatur</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit Pegawai & Upload Foto -->
<div class="modal fade" id="modalEditPegawai" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="formEditPegawai" action="" method="post" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <div class="modal-header py-2">
                    <h6 class="modal-title fw-bold" style="font-size: 12.5px;"><i class="bi bi-pencil-square text-primary me-1"></i> Edit Data & Foto Aparatur</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="p-2 mb-2 border rounded bg-light d-flex align-items-center gap-3">
                        <div class="rounded-circle border bg-white d-flex align-items-center justify-content-center overflow-hidden flex-shrink-0" style="width: 64px; height: 64px;">
                            <img id="editFotoPreview" src="" alt="" class="d-none" style="width: 100%; height: 100%; object-fit: cover; object-position: top center;">
                            <i id="editFotoIcon" class="bi bi-person-fill text-secondary fs-2"></i>
                        </div>
                        <div class="flex-grow-1">
                            <label class="form-label mb-1">Ganti / Upload Foto Aparatur:</label>
                            <input type="file" name="foto_file" id="editFotoInput" class="form-control form-control-sm" accept="image/png, image/jpeg, image/webp" onchange="previewPegawaiFoto(this, 'editFotoPreview', 'editFotoIcon')">
                            <small class="text-muted d-block" style="font-size: 10px;">JPG, PNG, atau WEBP (maks. 2 MB). Foto Ketua otomatis sinkron dengan beranda.</small>
                            <div class="form-check mt-1 d-none" id="wrapHapusFoto">
                                <input class="form-check-input" type="checkbox" name="hapus_foto" value="1" id="editHapusFoto">
                                <label class="form-check-label text-danger" for="editHapusFoto" style="font-size: 10.5px;">Hapus foto saat ini</label>
                            </div>
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Nama Lengkap & Gelar:</label>
                        <input type="text" name="nama" id="editNama" class="form-control" required>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-6">
                            <label class="form-label">Nomor Induk Pegawai (NIP):</label>
                            <input type="text" name="nip" id="editNip" class="form-control">
                        </div>
                        <div class="col-6">
                            <label class="form-label">Kategori Jabatan:</label>
                            <select name="kategori" id="editKategori" class="form-select">
                                <option value="Pimpinan">Pimpinan</option>
                                <option value="Hakim">Hakim</option>
                                <option value="Kepaniteraan">Kepaniteraan</option>
                                <option value="Kesekretariatan">Kesekretariatan</option>
                            </select>
                        </div>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-9">
                            <label class="form-label">Nama Jabatan:</label>
                            <input type="text" name="jabatan" id="editJabatan" class="form-control" required>
                        </div>
                        <div class="col-3">
                            <label class="form-label">Urutan:</label>
                            <input type="number" name="urutan" id="editUrutan" class="form-control" min="1">
                        </div>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-6">
                            <label class="form-label">Pangkat / Golongan:</label>
                            <input type="text" name="pangkat_gol" id="editPangkat" class="form-control">
                        </div>
                        <div class="col-6">
                            <label class="form-label">Pendidikan Terakhir:</label>
                            <input type="text" name="pendidikan_terakhir" id="editPendidikan" class="form-control">
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">TMT Jabatan:</label>
                        <input type="text" name="tmt_jabatan" id="editTmtJabatan" class="form-control" placeholder="Contoh: 2024-01-15">
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Riwayat Singkat Jabatan:</label>
                        <textarea name="riwayat_jabatan" id="editRiwayat" class="form-control" rows="2"></textarea>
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

<!-- Modal Zoom Foto Aparatur (Admin) -->
<div class="modal fade" id="modalZoomFotoAdmin" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content text-white position-relative p-3" style="background: rgba(15, 23, 42, 0.94); border: 1px solid rgba(255, 255, 255, 0.12); border-radius: 12px;">
            <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3" data-bs-dismiss="modal" aria-label="Tutup" style="z-index: 2;"></button>
            <div class="text-center pt-2">
                <img id="zoomFotoAdminImg" src="" alt="Foto Aparatur" class="shadow" style="max-height: 72vh; width: auto; max-width: 100%; object-fit: contain; border-radius: 8px;">
                <div class="mt-2">
                    <div id="zoomFotoAdminNama" class="fw-bold" style="font-size: 14px;"></div>
                    <span id="zoomFotoAdminJabatan" class="badge bg-warning text-dark mt-1"></span>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function previewPegawaiFoto(input, imgId, iconId) {
    const img = document.getElementById(imgId);
    const icon = document.getElementById(iconId);
    if (!img || !icon) return;

    const file = input.files && input.files[0];
    if (!file) return;

    const reader = new FileReader();
    reader.onload = function (e) {
        img.src = e.target.result;
        img.classList.remove('d-none');
        icon.classList.add('d-none');
    };
    reader.readAsDataURL(file);
}

document.addEventListener('DOMContentLoaded', function () {
    const modalEl = document.getElementById('modalEditPegawai');
    if (!modalEl) return;
    const editModal = new bootstrap.Modal(modalEl);
    const baseUpdateUrl = '<?= base_url('admin/pegawai/update/') ?>';

    document.querySelectorAll('.btn-edit-pegawai').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const d = this.dataset;
            document.getElementById('formEditPegawai').action = baseUpdateUrl + d.id;
            document.getElementById('editNama').value = d.nama || '';
            document.getElementById('editNip').value = d.nip || '';
            document.getElementById('editJabatan').value = d.jabatan || '';
            document.getElementById('editKategori').value = d.kategori || 'Pimpinan';
            document.getElementById('editPangkat').value = d.pangkat || '';
            document.getElementById('editPendidikan').value = d.pendidikan || '';
            document.getElementById('editTmtJabatan').value = d.tmtJabatan || '';
            document.getElementById('editRiwayat').value = d.riwayat || '';
            document.getElementById('editUrutan').value = d.urutan || '1';
            document.getElementById('editFotoInput').value = '';
            document.getElementById('editHapusFoto').checked = false;

            const img = document.getElementById('editFotoPreview');
            const icon = document.getElementById('editFotoIcon');
            const wrapHapus = document.getElementById('wrapHapusFoto');

            if (d.hasFoto === '1' && d.fotoUrl) {
                img.src = d.fotoUrl;
                img.classList.remove('d-none');
                icon.classList.add('d-none');
                wrapHapus.classList.remove('d-none');
            } else {
                img.src = '';
                img.classList.add('d-none');
                icon.classList.remove('d-none');
                wrapHapus.classList.add('d-none');
            }

            editModal.show();
        });
    });

    const zoomModalEl = document.getElementById('modalZoomFotoAdmin');
    if (zoomModalEl) {
        const zoomModal = new bootstrap.Modal(zoomModalEl);
        document.querySelectorAll('.foto-admin-zoom').forEach(function (el) {
            el.addEventListener('click', function () {
                document.getElementById('zoomFotoAdminImg').src = this.dataset.fotoSrc || this.src;
                document.getElementById('zoomFotoAdminNama').textContent = this.dataset.fotoNama || '';
                document.getElementById('zoomFotoAdminJabatan').textContent = this.dataset.fotoJabatan || '';
                zoomModal.show();
            });
        });
    }
});
</script>

<?= $this->endSection() ?>
