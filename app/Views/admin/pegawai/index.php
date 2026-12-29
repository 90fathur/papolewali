<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h5 class="fw-bold mb-0 text-dark" style="font-size: 13.5px;"><i class="bi bi-people text-success me-1"></i> Manajemen Aparatur & Profil Pimpinan</h5>
        <small class="text-muted" style="font-size: 11px;">Data pimpinan, hakim, kepaniteraan, dan kesekretariatan (Kriteria 3.1 SK Dirjen Badilag)</small>
    </div>
    <button class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambahPegawai">
        <i class="bi bi-person-plus-fill me-1"></i> Tambah Aparatur
    </button>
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
                        <th>Nama & Gelar</th>
                        <th>NIP</th>
                        <th>Jabatan</th>
                        <th>Kategori</th>
                        <th>Pangkat / Gol</th>
                        <th>Pendidikan</th>
                        <th style="width: 80px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($pegawai as $p): ?>
                        <tr>
                            <td class="fw-bold text-dark"><?= esc($p['nama']) ?></td>
                            <td class="text-muted" style="font-size: 10.5px;"><?= esc($p['nip']) ?></td>
                            <td><span class="badge bg-light text-dark border"><?= esc($p['jabatan']) ?></span></td>
                            <td><span class="badge bg-success"><?= esc($p['kategori']) ?></span></td>
                            <td><?= esc($p['pangkat_gol']) ?></td>
                            <td class="small text-muted"><?= esc($p['pendidikan_terakhir']) ?></td>
                            <td>
                                <a href="<?= base_url('admin/pegawai/delete/' . $p['id']) ?>" class="btn btn-xs btn-outline-danger" onclick="return confirm('Hapus data pegawai ini?');"><i class="bi bi-trash"></i></a>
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
            <form action="<?= base_url('admin/pegawai/store') ?>" method="post">
                <?= csrf_field() ?>
                <div class="modal-header py-2">
                    <h6 class="modal-title fw-bold" style="font-size: 12.5px;">Tambah Aparatur Baru</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-2">
                        <label class="form-label">Nama Lengkap & Gelar:</label>
                        <input type="text" name="nama" class="form-control" required placeholder="Contoh: M. Zaenal Fanani, S.H.I., M.H.">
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
                    <div class="mb-2">
                        <label class="form-label">Nama Jabatan:</label>
                        <input type="text" name="jabatan" class="form-control" required placeholder="Contoh: Panitera Muda Permohonan">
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

<?= $this->endSection() ?>
