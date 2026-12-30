<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\DokumenSakipModel;

class SakipController extends BaseController
{
    protected $sakipModel;

    public function __construct()
    {
        $this->sakipModel = new DokumenSakipModel();
    }

    public function index(): string
    {
        $kategori = $this->request->getGet('kategori');
        $builder = $this->sakipModel;
        if ($kategori) {
            $builder = $builder->where('kategori', $kategori);
        }
        $data = [
            'title'       => 'Manajemen Dokumen SAKIP & Keuangan - PA Polewali',
            'activeAdmin' => 'sakip',
            'selectedKat' => $kategori,
            'dokumen'     => $builder->orderBy('tahun', 'DESC')->findAll(),
        ];
        return view('admin/sakip/index', $data);
    }

    public function store()
    {
        $fileUrl = trim((string) $this->request->getPost('file_url'));
        $upload = $this->handleFileUpload($this->request->getFile('dokumen_file'));
        if ($upload['error'] !== null) {
            return redirect()->to(base_url('admin/sakip'))->with('error', $upload['error']);
        }
        if ($upload['path'] !== null) {
            $fileUrl = $upload['path'];
        }

        $this->sakipModel->insert([
            'kategori'   => trim((string) $this->request->getPost('kategori')),
            'judul'      => trim((string) $this->request->getPost('judul')),
            'tahun'      => trim((string) $this->request->getPost('tahun')),
            'file_url'   => $fileUrl,
            'keterangan' => trim((string) $this->request->getPost('keterangan')),
            'urutan'     => (int) $this->request->getPost('urutan') ?: 1,
        ]);

        return redirect()->to(base_url('admin/sakip'))->with('success', 'Dokumen SAKIP / Keuangan berhasil ditambahkan!');
    }

    public function update(int $id)
    {
        $existing = $this->sakipModel->find($id);
        if (!$existing) {
            return redirect()->to(base_url('admin/sakip'))->with('error', 'Dokumen tidak ditemukan.');
        }

        $fileUrl = trim((string) $this->request->getPost('file_url'));
        $upload = $this->handleFileUpload($this->request->getFile('dokumen_file'), (string) ($existing['file_url'] ?? ''));
        if ($upload['error'] !== null) {
            return redirect()->to(base_url('admin/sakip'))->with('error', $upload['error']);
        }
        if ($upload['path'] !== null) {
            $fileUrl = $upload['path'];
        } elseif ($fileUrl === '') {
            $fileUrl = (string) ($existing['file_url'] ?? '');
        }

        $this->sakipModel->update($id, [
            'kategori'   => trim((string) $this->request->getPost('kategori')),
            'judul'      => trim((string) $this->request->getPost('judul')),
            'tahun'      => trim((string) $this->request->getPost('tahun')),
            'file_url'   => $fileUrl,
            'keterangan' => trim((string) $this->request->getPost('keterangan')),
        ]);

        return redirect()->to(base_url('admin/sakip'))->with('success', 'Dokumen berhasil diperbarui!');
    }

    public function delete(int $id)
    {
        $existing = $this->sakipModel->find($id);
        if ($existing && !empty($existing['file_url'])) {
            $this->removeUploadedFile((string) $existing['file_url']);
        }
        $this->sakipModel->delete($id);
        return redirect()->to(base_url('admin/sakip'))->with('success', 'Dokumen berhasil dihapus.');
    }

    /**
     * @return array{path: ?string, error: ?string}
     */
    private function handleFileUpload($file, ?string $oldPath = null): array
    {
        if (!$file || $file->getError() === UPLOAD_ERR_NO_FILE) {
            return ['path' => null, 'error' => null];
        }
        if (!$file->isValid() || $file->hasMoved()) {
            return ['path' => null, 'error' => 'Gagal mengunggah dokumen: ' . $file->getErrorString()];
        }

        $ext = strtolower($file->getClientExtension());
        if (!in_array($ext, ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'png', 'jpg', 'jpeg', 'webp'], true)) {
            return ['path' => null, 'error' => 'Format file tidak didukung (gunakan PDF, DOC/X, XLS/X, PNG, JPG, atau WEBP).'];
        }
        if ($file->getSizeByUnit('kb') > 10240) {
            return ['path' => null, 'error' => 'Ukuran file maksimal 10 MB.'];
        }

        $targetDir = FCPATH . 'uploads/dokumen';
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0755, true);
        }

        $newName = 'sakip_' . time() . '_' . bin2hex(random_bytes(2)) . '.' . $ext;
        $file->move($targetDir, $newName);

        if ($oldPath) {
            $this->removeUploadedFile($oldPath);
        }

        return ['path' => 'uploads/dokumen/' . $newName, 'error' => null];
    }

    private function removeUploadedFile(string $path): void
    {
        $safe = basename($path);
        if ($safe === '' || !str_starts_with($safe, 'sakip_')) {
            return;
        }
        $full = FCPATH . 'uploads/dokumen/' . $safe;
        if (is_file($full)) {
            @unlink($full);
        }
    }
}
