<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class SettingController extends BaseController
{
    public function index(): string
    {
        $data = [
            'title'       => 'Pengaturan Identitas & Logo Website - PA Polewali',
            'activeAdmin' => 'pengaturan',
            'settings'    => $this->settingModel->getAllKeyValue(),
        ];
        return view('admin/pengaturan/index', $data);
    }

    public function update()
    {
        // Handle dynamic logo file upload
        $logoFile = $this->request->getFile('site_logo_file');
        if ($logoFile && $logoFile->isValid() && !$logoFile->hasMoved()) {
            $ext = strtolower($logoFile->getClientExtension());
            if (in_array($ext, ['png', 'jpg', 'jpeg', 'webp', 'svg'])) {
                $targetDir = FCPATH . 'uploads/settings';
                if (!is_dir($targetDir)) {
                    mkdir($targetDir, 0755, true);
                }
                $newName = 'logo_' . time() . '.' . $ext;
                $logoFile->move($targetDir, $newName);
                $this->settingModel->setVal('site_logo', 'uploads/settings/' . $newName);
            }
        }

        // Handle dynamic foto resmi Ketua Pengadilan
        $ketuaFoto = $this->request->getFile('ketua_foto_file');
        if ($ketuaFoto && $ketuaFoto->isValid() && !$ketuaFoto->hasMoved()) {
            $ext = strtolower($ketuaFoto->getClientExtension());
            if (in_array($ext, ['png', 'jpg', 'jpeg', 'webp'])) {
                $targetDir = FCPATH . 'uploads/settings';
                if (!is_dir($targetDir)) {
                    mkdir($targetDir, 0755, true);
                }
                $newName = 'ketua_' . time() . '.' . $ext;
                $ketuaFoto->move($targetDir, $newName);
                $this->settingModel->setVal('ketua_foto', 'uploads/settings/' . $newName);

                // Sinkronkan juga ke tabel pegawai untuk jabatan Ketua
                $pegawaiModel = new \App\Models\PegawaiModel();
                $ketuaRow = $pegawaiModel->where('jabatan LIKE', '%Ketua%')->where('jabatan NOT LIKE', '%Wakil%')->first();
                if ($ketuaRow) {
                    $pegawaiDir = FCPATH . 'uploads/pegawai';
                    if (!is_dir($pegawaiDir)) {
                        mkdir($pegawaiDir, 0755, true);
                    }
                    copy($targetDir . '/' . $newName, $pegawaiDir . '/' . $newName);
                    $pegawaiModel->update($ketuaRow['id'], ['foto' => $newName]);
                }
            }
        }

        $postData = $this->request->getPost();

        // Ekstrak URL src otomatis jika admin menempelkan kode <iframe> penuh pada gmaps_embed
        if (isset($postData['gmaps_embed'])) {
            $rawEmbed = trim((string) $postData['gmaps_embed']);
            if ($rawEmbed !== '' && preg_match('/<iframe[^>]+src=["\']([^"\']+)["\']/i', $rawEmbed, $matches)) {
                $rawEmbed = html_entity_decode($matches[1], ENT_QUOTES, 'UTF-8');
            }
            if ($rawEmbed === '' || preg_match('/^https?:\/\//i', $rawEmbed)) {
                $postData['gmaps_embed'] = $rawEmbed;
            } else {
                unset($postData['gmaps_embed']);
            }
        }

        if (isset($postData['gmaps_link'])) {
            $rawLink = trim((string) $postData['gmaps_link']);
            if ($rawLink === '' || preg_match('/^https?:\/\//i', $rawLink)) {
                $postData['gmaps_link'] = $rawLink;
            } else {
                unset($postData['gmaps_link']);
            }
        }

        foreach ($postData as $key => $val) {
            if ($key !== 'csrf_test_name' && $key !== 'site_logo_file' && $key !== 'ketua_foto_file') {
                $this->settingModel->setVal($key, (string)$val);
            }
        }
        return redirect()->to('/admin/pengaturan')->with('success', 'Pengaturan website, logo, dan peta lokasi berhasil diperbarui!');
    }
}
