<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PegawaiModel;

class PegawaiController extends BaseController
{
    protected $pegawaiModel;

    public function __construct()
    {
        $this->pegawaiModel = new PegawaiModel();
    }

    public function index(): string
    {
        $data = [
            'title'       => 'Manajemen Aparatur & Pimpinan - PA Polewali',
            'activeAdmin' => 'pegawai',
            'pegawai'     => $this->pegawaiModel->orderBy('urutan', 'ASC')->findAll(),
            'settings'    => $this->settingModel->getAllKeyValue(),
        ];
        return view('admin/pegawai/index', $data);
    }

    public function store()
    {
        $upload = $this->handleFotoUpload($this->request->getFile('foto_file'));
        if ($upload['error'] !== null) {
            return redirect()->to(base_url('admin/pegawai'))->with('error', $upload['error']);
        }

        $jabatan  = trim((string) $this->request->getPost('jabatan'));
        $kategori = (string) $this->request->getPost('kategori');
        $fotoName = $upload['filename'] ?? '';

        $this->pegawaiModel->insert([
            'nama'                => trim((string) $this->request->getPost('nama')),
            'nip'                 => trim((string) $this->request->getPost('nip')),
            'jabatan'             => $jabatan,
            'kategori'            => $kategori,
            'pangkat_gol'         => trim((string) $this->request->getPost('pangkat_gol')),
            'tmt_jabatan'         => trim((string) $this->request->getPost('tmt_jabatan')),
            'tmt_bekerja'         => trim((string) $this->request->getPost('tmt_bekerja')),
            'pendidikan_terakhir' => trim((string) $this->request->getPost('pendidikan_terakhir')),
            'riwayat_jabatan'     => trim((string) $this->request->getPost('riwayat_jabatan')),
            'foto'                => $fotoName,
            'urutan'              => (int) $this->request->getPost('urutan') ?: 1,
        ]);

        if ($fotoName !== '' && $this->isKetua($kategori, $jabatan)) {
            $this->syncKetuaFotoToSettings($fotoName);
        }

        return redirect()->to(base_url('admin/pegawai'))->with('success', 'Data aparatur berhasil ditambahkan!');
    }

    public function update(int $id)
    {
        $existing = $this->pegawaiModel->find($id);
        if (!$existing) {
            return redirect()->to(base_url('admin/pegawai'))->with('error', 'Data aparatur tidak ditemukan.');
        }

        $fotoName = (string) ($existing['foto'] ?? '');
        $hapusFoto = $this->request->getPost('hapus_foto') === '1';

        if ($hapusFoto && $fotoName !== '') {
            $this->removeFotoFile($fotoName);
            $fotoName = '';
        }

        $upload = $this->handleFotoUpload($this->request->getFile('foto_file'), $fotoName !== '' ? $fotoName : null);
        if ($upload['error'] !== null) {
            return redirect()->to(base_url('admin/pegawai'))->with('error', $upload['error']);
        }
        if ($upload['filename'] !== null) {
            $fotoName = $upload['filename'];
        }

        $jabatan  = trim((string) $this->request->getPost('jabatan'));
        $kategori = (string) $this->request->getPost('kategori');

        $this->pegawaiModel->update($id, [
            'nama'                => trim((string) $this->request->getPost('nama')),
            'nip'                 => trim((string) $this->request->getPost('nip')),
            'jabatan'             => $jabatan,
            'kategori'            => $kategori,
            'pangkat_gol'         => trim((string) $this->request->getPost('pangkat_gol')),
            'tmt_jabatan'         => trim((string) $this->request->getPost('tmt_jabatan')),
            'pendidikan_terakhir' => trim((string) $this->request->getPost('pendidikan_terakhir')),
            'riwayat_jabatan'     => trim((string) $this->request->getPost('riwayat_jabatan')),
            'urutan'              => (int) $this->request->getPost('urutan') ?: (int) ($existing['urutan'] ?? 1),
            'foto'                => $fotoName,
        ]);

        if ($upload['filename'] !== null && $this->isKetua($kategori, $jabatan)) {
            $this->syncKetuaFotoToSettings($upload['filename']);
        }

        return redirect()->to(base_url('admin/pegawai'))->with('success', 'Data aparatur dan foto berhasil diperbarui!');
    }

    public function delete(int $id)
    {
        $existing = $this->pegawaiModel->find($id);
        if ($existing && !empty($existing['foto'])) {
            $this->removeFotoFile($existing['foto']);
        }
        $this->pegawaiModel->delete($id);
        return redirect()->to(base_url('admin/pegawai'))->with('success', 'Data aparatur berhasil dihapus.');
    }

    /**
     * Handle optional upload of pegawai photo into public/uploads/pegawai.
     *
     * @return array{filename: ?string, error: ?string}
     */
    private function handleFotoUpload($file, ?string $oldFoto = null): array
    {
        if (!$file || $file->getError() === UPLOAD_ERR_NO_FILE) {
            return ['filename' => null, 'error' => null];
        }

        if (!$file->isValid() || $file->hasMoved()) {
            return ['filename' => null, 'error' => 'Gagal mengunggah foto: ' . $file->getErrorString()];
        }

        $ext = strtolower($file->getClientExtension());
        if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) {
            return ['filename' => null, 'error' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.'];
        }

        if ($file->getSizeByUnit('kb') > 2048) {
            return ['filename' => null, 'error' => 'Ukuran foto maksimal 2 MB.'];
        }

        $targetDir = FCPATH . 'uploads/pegawai';
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0755, true);
        }

        $newName = 'pegawai_' . time() . '_' . bin2hex(random_bytes(3)) . '.' . $ext;
        $file->move($targetDir, $newName);

        if ($oldFoto) {
            $this->removeFotoFile($oldFoto);
        }

        return ['filename' => $newName, 'error' => null];
    }

    private function removeFotoFile(string $filename): void
    {
        $safeName = basename($filename);
        if ($safeName === '' || $safeName === 'default-pegawai.jpg') {
            return;
        }
        $path = FCPATH . 'uploads/pegawai/' . $safeName;
        if (is_file($path)) {
            @unlink($path);
        }
    }

    private function isKetua(string $kategori, string $jabatan): bool
    {
        return $kategori === 'Pimpinan'
            && stripos($jabatan, 'ketua') !== false
            && stripos($jabatan, 'wakil') === false;
    }

    private function syncKetuaFotoToSettings(string $pegawaiFotoName): void
    {
        $src = FCPATH . 'uploads/pegawai/' . $pegawaiFotoName;
        if (!is_file($src)) {
            return;
        }
        $settingsDir = FCPATH . 'uploads/settings';
        if (!is_dir($settingsDir)) {
            mkdir($settingsDir, 0755, true);
        }
        $ext = strtolower(pathinfo($pegawaiFotoName, PATHINFO_EXTENSION));
        $destName = 'ketua_' . time() . '.' . $ext;
        if (@copy($src, $settingsDir . '/' . $destName)) {
            $this->settingModel->setVal('ketua_foto', 'uploads/settings/' . $destName);
        }
    }
}
