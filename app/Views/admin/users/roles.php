<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h5 class="fw-bold mb-0 text-dark" style="font-size: 13.5px;"><i class="bi bi-shield-check text-primary me-1"></i> Peran & Manajemen Hak Akses Dinamis (RBAC)</h5>
        <small class="text-muted" style="font-size: 11px;">Konfigurasi izin modul untuk setiap tingkatan staf (Kepaniteraan, Kesekretariatan, Humas, TI)</small>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= base_url('admin/users') ?>" class="btn btn-outline-secondary btn-xs">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Pengguna
        </a>
        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambahRole">
            <i class="bi bi-plus-lg me-1"></i> Tambah Peran Baru
        </button>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <span>Daftar Peran & Hak Akses Terdaftar</span>
        <span class="badge bg-secondary"><?= count($roles) ?> Peran</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th style="width: 40px;">No</th>
                        <th>Nama Peran</th>
                        <th>Deskripsi</th>
                        <th>Modul yang Dapat Diakses</th>
                        <th style="width: 90px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($roles as $idx => $r): 
                        $perms = json_decode($r['permissions'], true) ?: [];
                    ?>
                        <tr>
                            <td><?= $idx + 1 ?></td>
                            <td class="fw-bold text-dark"><?= esc($r['nama_role']) ?></td>
                            <td class="small text-muted"><?= esc($r['deskripsi']) ?></td>
                            <td>
                                <div class="d-flex flex-wrap gap-1">
                                    <?php foreach ($perms as $p): ?>
                                        <span class="badge bg-light text-dark border">
                                            <?= esc($availableModules[$p] ?? $p) ?>
                                        </span>
                                    <?php endforeach; ?>
                                </div>
                            </td>
                            <td>
                                <button class="btn btn-xs btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalEditRole<?= $r['id'] ?>" title="Edit Izin">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <?php if ($r['id'] !== 1): ?>
                                    <a href="<?= base_url('admin/roles/delete/' . $r['id']) ?>" class="btn btn-xs btn-outline-danger" onclick="return confirm('Hapus peran ini?');" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                <?php endif; ?>
                            </td>
                        </tr>

                        <!-- Modal Edit Role & Permissions -->
                        <div class="modal fade" id="modalEditRole<?= $r['id'] ?>" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <form action="<?= base_url('admin/roles/update/' . $r['id']) ?>" method="post">
                                        <?= csrf_field() ?>
                                        <div class="modal-header py-2">
                                            <h6 class="modal-title fw-bold" style="font-size: 12.5px;">Atur Hak Akses: <?= esc($r['nama_role']) ?></h6>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="mb-2">
                                                <label class="form-label">Nama Peran:</label>
                                                <input type="text" name="nama_role" class="form-control" required value="<?= esc($r['nama_role']) ?>">
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Deskripsi:</label>
                                                <input type="text" name="deskripsi" class="form-control" value="<?= esc($r['deskripsi']) ?>">
                                            </div>
                                            <label class="form-label fw-bold text-success">Pilih Modul yang Diizinkan:</label>
                                            <div class="row g-2">
                                                <?php foreach ($availableModules as $key => $label): ?>
                                                    <div class="col-md-4 col-6">
                                                        <div class="form-check p-2 border rounded bg-light">
                                                            <input class="form-check-input" type="checkbox" name="permissions[]" value="<?= $key ?>" id="perm_<?= $r['id'] ?>_<?= $key ?>" <?= in_array($key, $perms) ? 'checked' : '' ?>>
                                                            <label class="form-check-label small fw-semibold" for="perm_<?= $r['id'] ?>_<?= $key ?>">
                                                                <?= esc($label) ?>
                                                            </label>
                                                        </div>
                                                    </div>
                                                <?php endforeach; ?>
                                            </div>
                                        </div>
                                        <div class="modal-footer py-2">
                                            <button type="button" class="btn btn-secondary btn-xs" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-primary btn-xs"><i class="bi bi-save me-1"></i> Simpan Hak Akses</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah Role -->
<div class="modal fade" id="modalTambahRole" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="<?= base_url('admin/roles/store') ?>" method="post">
                <?= csrf_field() ?>
                <div class="modal-header py-2">
                    <h6 class="modal-title fw-bold" style="font-size: 12.5px;">Tambah Peran Baru</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-2">
                        <label class="form-label">Nama Peran:</label>
                        <input type="text" name="nama_role" class="form-control" required placeholder="Contoh: Petugas Meja 1">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Deskripsi:</label>
                        <input type="text" name="deskripsi" class="form-control" placeholder="Tugas utama peran ini...">
                    </div>
                    <label class="form-label fw-bold text-success">Pilih Hak Akses Modul:</label>
                    <div class="row g-2">
                        <?php foreach ($availableModules as $key => $label): ?>
                            <div class="col-md-4 col-6">
                                <div class="form-check p-2 border rounded bg-light">
                                    <input class="form-check-input" type="checkbox" name="permissions[]" value="<?= $key ?>" id="new_perm_<?= $key ?>" <?= in_array($key, ['dashboard']) ? 'checked' : '' ?>>
                                    <label class="form-check-label small fw-semibold" for="new_perm_<?= $key ?>">
                                        <?= esc($label) ?>
                                    </label>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="modal-footer py-2">
                    <button type="button" class="btn btn-secondary btn-xs" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-xs"><i class="bi bi-save me-1"></i> Buat Peran</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
