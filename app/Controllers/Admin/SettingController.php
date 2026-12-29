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
        $errors = [];

        try {
            // Handle dynamic logo file upload
            $logoFile = $this->request->getFile('site_logo_file');
            if ($logoFile && $logoFile->getError() !== UPLOAD_ERR_NO_FILE) {
                if ($logoFile->isValid() && !$logoFile->hasMoved()) {
                    $ext = strtolower($logoFile->getClientExtension());
                    if (in_array($ext, ['png', 'jpg', 'jpeg', 'webp', 'svg'], true)) {
                        $targetDir = FCPATH . 'uploads/settings';
                        if (!is_dir($targetDir)) {
                            mkdir($targetDir, 0755, true);
                        }
                        $newName = 'logo_' . time() . '.' . $ext;
                        $logoFile->move($targetDir, $newName);
                        $this->settingModel->setVal('site_logo', 'uploads/settings/' . $newName);
                    } else {
                        $errors[] = 'Format logo tidak didukung (gunakan PNG, JPG, JPEG, WEBP, atau SVG).';
                    }
                } else {
                    $errors[] = 'Gagal mengunggah logo: ' . $logoFile->getErrorString();
                }
            }

            // Handle dynamic foto resmi Ketua Pengadilan
            $ketuaFoto = $this->request->getFile('ketua_foto_file');
            if ($ketuaFoto && $ketuaFoto->getError() !== UPLOAD_ERR_NO_FILE) {
                if ($ketuaFoto->isValid() && !$ketuaFoto->hasMoved()) {
                    $ext = strtolower($ketuaFoto->getClientExtension());
                    if (in_array($ext, ['png', 'jpg', 'jpeg', 'webp'], true)) {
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
                            @copy($targetDir . '/' . $newName, $pegawaiDir . '/' . $newName);
                            $pegawaiModel->update($ketuaRow['id'], ['foto' => $newName]);
                        }
                    } else {
                        $errors[] = 'Format foto ketua tidak didukung (gunakan PNG, JPG, JPEG, atau WEBP).';
                    }
                } else {
                    $errors[] = 'Gagal mengunggah foto ketua: ' . $ketuaFoto->getErrorString();
                }
            }

            $postData = $this->request->getPost();

            // Ekstrak URL src otomatis jika admin menempelkan kode <iframe> penuh pada gmaps_embed
            if (array_key_exists('gmaps_embed', $postData)) {
                $rawEmbed = trim((string) $postData['gmaps_embed']);
                if ($rawEmbed !== '' && preg_match('/<iframe[^>]+src=["\']([^"\']+)["\']/i', $rawEmbed, $matches)) {
                    $rawEmbed = html_entity_decode($matches[1], ENT_QUOTES, 'UTF-8');
                }
                if ($rawEmbed === '' || preg_match('/^https?:\/\//i', $rawEmbed)) {
                    $postData['gmaps_embed'] = $rawEmbed;
                } else {
                    unset($postData['gmaps_embed']);
                    $errors[] = 'URL Embed Google Maps tidak valid (harus diawali http:// atau https://).';
                }
            }

            if (array_key_exists('gmaps_link', $postData)) {
                $rawLink = trim((string) $postData['gmaps_link']);
                if ($rawLink === '' || preg_match('/^https?:\/\//i', $rawLink)) {
                    $postData['gmaps_link'] = $rawLink;
                } else {
                    unset($postData['gmaps_link']);
                    $errors[] = 'Tautan Google Maps tidak valid (harus diawali http:// atau https://).';
                }
            }

            $skipKeys = ['csrf_test_name', 'site_logo_file', 'ketua_foto_file'];
            $failedKeys = [];

            foreach ($postData as $key => $val) {
                if (in_array($key, $skipKeys, true) || str_starts_with((string) $key, 'csrf_')) {
                    continue;
                }
                $ok = $this->settingModel->setVal((string) $key, trim((string) $val));
                if ($ok === false) {
                    $failedKeys[] = $key;
                }
            }

            if (!empty($failedKeys)) {
                $errors[] = 'Gagal menyimpan field: ' . implode(', ', $failedKeys);
            }
        } catch (\Throwable $e) {
            log_message('error', 'SettingController::update error: ' . $e->getMessage());
            return redirect()->to(base_url('admin/pengaturan'))->with('error', 'Terjadi kesalahan saat menyimpan pengaturan: ' . $e->getMessage());
        }

        if (!empty($errors)) {
            return redirect()->to(base_url('admin/pengaturan'))
                ->with('error', implode(' ', $errors))
                ->with('success', 'Pengaturan lainnya tetap diperbarui.');
        }

        return redirect()->to(base_url('admin/pengaturan'))->with('success', 'Pengaturan website, alamat kantor, logo, dan peta lokasi berhasil diperbarui!');
    }
}
