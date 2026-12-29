<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h5 class="fw-bold mb-0 text-dark" style="font-size: 13.5px;"><i class="bi bi-people text-success me-1"></i> Manajemen Pengguna & Hak Akses Dinamis</h5>
        <small class="text-muted" style="font-size: 11px;">Kelola akun pegawai, peran, MFA PIN, dan hak akses modul secara dinamis</small>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= base_url('admin/roles') ?>" class="btn btn-outline-primary btn-xs">
            <i class="bi bi-shield-check me-1"></i> Atur Hak Akses Peran (RBAC)
        </a>
        <button class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambahUser">
            <i class="bi bi-person-plus-fill me-1"></i> Tambah Pengguna Baru
        </button>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <span>Daftar Pengguna Sistem</span>
        <span class="badge bg-secondary"><?= count($users) ?> Pengguna</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th style="width: 40px;">No</th>
                        <th>Username</th>
                        <th>Nama Lengkap</th>
                        <th>Email</th>
                        <th>Peran (Role)</th>
                        <th>PIN MFA</th>
                        <th>Status</th>
                        <th>Login Terakhir</th>
                        <th style="width: 90px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $idx => $u): ?>
                        <tr>
                            <td><?= $idx + 1 ?></td>
                            <td class="fw-bold text-dark"><?= esc($u['username']) ?></td>
                            <td><?= esc($u['nama_lengkap']) ?></td>
                            <td class="text-muted"><?= esc($u['email']) ?></td>
                            <td>
                                <span class="badge bg-primary">
                                    <?= esc($roleMap[$u['role_id']] ?? $u['role']) ?>
                                </span>
                            </td>
                            <td><code><?= esc($u['mfa_pin']) ?></code></td>
                            <td>
                                <span class="badge <?= $u['status'] ? 'bg-success' : 'bg-danger' ?>">
                                    <?= $u['status'] ? 'Aktif' : 'Nonaktif' ?>
                                </span>
                            </td>
                            <td style="font-size: 10px;"><?= $u['last_login'] ? date('d/m/Y H:i', strtotime($u['last_login'])) : '-' ?></td>
                            <td>
                                <button class="btn btn-xs btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalEditUser<?= $u['id'] ?>" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <?php if ($u['id'] !== 1): ?>
                                    <a href="<?= base_url('admin/users/delete/' . $u['id']) ?>" class="btn btn-xs btn-outline-danger" onclick="return confirm('Hapus pengguna ini?');" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                <?php endif; ?>
                            </td>
                        </tr>

                        <!-- Modal Edit User -->
                        <div class="modal fade" id="modalEditUser<?= $u['id'] ?>" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <form action="<?= base_url('admin/users/update/' . $u['id']) ?>" method="post">
                                        <?= csrf_field() ?>
                                        <div class="modal-header py-2">
                                            <h6 class="modal-title fw-bold" style="font-size: 12.5px;">Edit Pengguna: <?= esc($u['username']) ?></h6>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="mb-2">
                                                <label class="form-label">Nama Lengkap:</label>
                                                <input type="text" name="nama_lengkap" class="form-control" required value="<?= esc($u['nama_lengkap']) ?>">
                                            </div>
                                            <div class="mb-2">
                                                <label class="form-label">Email:</label>
                                                <input type="email" name="email" class="form-control" required value="<?= esc($u['email']) ?>">
                                            </div>
                                            <div class="row g-2 mb-2">
                                                <div class="col-6">
                                                    <label class="form-label">Peran Dinamis:</label>
                                                    <select name="role_id" class="form-select">
                                                        <?php foreach ($roles as $r): ?>
                                                            <option value="<?= $r['id'] ?>" <?= $u['role_id'] == $r['id'] ? 'selected' : '' ?>>
                                                                <?= esc($r['nama_role']) ?>
                                                            </option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </div>
                                                <div class="col-6">
                                                    <label class="form-label">PIN MFA:</label>
                                                    <input type="text" name="mfa_pin" class="form-control" maxlength="6" value="<?= esc($u['mfa_pin']) ?>">
                                                </div>
                                            </div>
                                            <div class="row g-2 mb-2">
                                                <div class="col-6">
                                                    <label class="form-label">Password Baru (Kosongkan jika tetap):</label>
                                                    <input type="password" name="password" class="form-control" placeholder="Password baru...">
                                                </div>
                                                <div class="col-6">
                                                    <label class="form-label">Status Akun:</label>
                                                    <select name="status" class="form-select">
                                                        <option value="1" <?= $u['status'] ? 'selected' : '' ?>>Aktif</option>
                                                        <option value="0" <?= !$u['status'] ? 'selected' : '' ?>>Nonaktif</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer py-2">
                                            <button type="button" class="btn btn-secondary btn-xs" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-primary btn-xs"><i class="bi bi-save me-1"></i> Simpan</button>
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

<!-- Modal Tambah User -->
<div class="modal fade" id="modalTambahUser" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="<?= base_url('admin/users/store') ?>" method="post">
                <?= csrf_field() ?>
                <div class="modal-header py-2">
                    <h6 class="modal-title fw-bold" style="font-size: 12.5px;">Tambah Pengguna Baru</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-2 mb-2">
                        <div class="col-6">
                            <label class="form-label">Username:</label>
                            <input type="text" name="username" class="form-control" required placeholder="Contoh: panitera">
                        </div>
                        <div class="col-6">
                            <label class="form-label">Password:</label>
                            <input type="password" name="password" class="form-control" required placeholder="Password awal...">
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Nama Lengkap & Gelar:</label>
                        <input type="text" name="nama_lengkap" class="form-control" required placeholder="Nama pegawai...">
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Email Kedinasan:</label>
                        <input type="email" name="email" class="form-control" required placeholder="pegawai@pa-polewali.go.id">
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-6">
                            <label class="form-label">Pilih Peran Dinamis:</label>
                            <select name="role_id" class="form-select">
                                <?php foreach ($roles as $r): ?>
                                    <option value="<?= $r['id'] ?>"><?= esc($r['nama_role']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label">Kode PIN Keamanan MFA:</label>
                            <input type="text" name="mfa_pin" class="form-control" maxlength="6" value="123456" required>
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Status:</label>
                        <select name="status" class="form-select">
                            <option value="1">Aktif</option>
                            <option value="0">Nonaktif</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer py-2">
                    <button type="button" class="btn btn-secondary btn-xs" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success btn-xs"><i class="bi bi-save me-1"></i> Simpan Pengguna</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
