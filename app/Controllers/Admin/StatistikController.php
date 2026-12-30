<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\StatistikPerkaraModel;

class StatistikController extends BaseController
{
    protected StatistikPerkaraModel $statModel;

    public function __construct()
    {
        $this->statModel = new StatistikPerkaraModel();
    }

    public function index(): string
    {
        $tahunList = $this->statModel->getAvailableYears();
        $reqTahun  = (int) $this->request->getGet('tahun');
        $tahun     = $reqTahun > 0 ? $reqTahun : $tahunList[0];

        if (!in_array($tahun, $tahunList, true)) {
            array_unshift($tahunList, $tahun);
            rsort($tahunList);
        }

        $rows = $this->statModel->getByYear($tahun);

        $data = [
            'title'       => 'Statistik Keadaan Perkara Bulanan - PA Polewali',
            'activeAdmin' => 'statistik',
            'tahun'       => $tahun,
            'tahunList'   => $tahunList,
            'statistik'   => $rows,
            'ringkasan'   => StatistikPerkaraModel::hitungRingkasan($rows),
            'bulanList'   => array_keys(StatistikPerkaraModel::URUTAN_BULAN),
        ];

        return view('admin/statistik/index', $data);
    }

    public function store()
    {
        $tahun     = (int) ($this->request->getPost('tahun') ?: date('Y'));
        $bulan     = trim((string) $this->request->getPost('bulan'));
        $sisaLalu  = max(0, (int) $this->request->getPost('sisa_lalu'));
        $masuk     = max(0, (int) $this->request->getPost('masuk'));
        $putus     = max(0, (int) $this->request->getPost('putus'));

        if ($tahun < 2000 || $tahun > 2100 || !isset(StatistikPerkaraModel::URUTAN_BULAN[$bulan])) {
            return redirect()->to(base_url('admin/statistik-perkara?tahun=' . $tahun))
                ->with('error', 'Tahun atau bulan tidak valid.');
        }

        $existing = $this->statModel->where('tahun', $tahun)->where('bulan', $bulan)->first();
        if ($existing) {
            return redirect()->to(base_url('admin/statistik-perkara?tahun=' . $tahun))
                ->with('error', "Data statistik {$bulan} {$tahun} sudah ada. Silakan gunakan tombol Edit.");
        }

        $payload = $this->buildPayload($tahun, $bulan, $sisaLalu, $masuk, $putus);
        $this->statModel->insert($payload);

        return redirect()->to(base_url('admin/statistik-perkara?tahun=' . $tahun))
            ->with('success', "Statistik perkara {$bulan} {$tahun} berhasil ditambahkan!");
    }

    public function update(int $id)
    {
        $existing = $this->statModel->find($id);
        if (!$existing) {
            return redirect()->to(base_url('admin/statistik-perkara'))
                ->with('error', 'Data statistik perkara tidak ditemukan.');
        }

        $tahun    = (int) ($this->request->getPost('tahun') ?: $existing['tahun']);
        $bulan    = trim((string) ($this->request->getPost('bulan') ?: $existing['bulan']));
        $sisaLalu = max(0, (int) $this->request->getPost('sisa_lalu'));
        $masuk    = max(0, (int) $this->request->getPost('masuk'));
        $putus    = max(0, (int) $this->request->getPost('putus'));

        if ($tahun < 2000 || $tahun > 2100 || !isset(StatistikPerkaraModel::URUTAN_BULAN[$bulan])) {
            return redirect()->to(base_url('admin/statistik-perkara?tahun=' . $existing['tahun']))
                ->with('error', 'Tahun atau bulan tidak valid.');
        }

        $dup = $this->statModel
            ->where('tahun', $tahun)
            ->where('bulan', $bulan)
            ->where('id !=', $id)
            ->first();
        if ($dup) {
            return redirect()->to(base_url('admin/statistik-perkara?tahun=' . $tahun))
                ->with('error', "Data statistik {$bulan} {$tahun} sudah ada pada baris lain.");
        }

        $payload = $this->buildPayload($tahun, $bulan, $sisaLalu, $masuk, $putus);
        $this->statModel->update($id, $payload);

        return redirect()->to(base_url('admin/statistik-perkara?tahun=' . $tahun))
            ->with('success', "Statistik perkara {$bulan} {$tahun} berhasil diperbarui!");
    }

    public function delete(int $id)
    {
        $existing = $this->statModel->find($id);
        $tahun = $existing ? (int) $existing['tahun'] : (int) date('Y');
        $this->statModel->delete($id);

        return redirect()->to(base_url('admin/statistik-perkara?tahun=' . $tahun))
            ->with('success', 'Data statistik perkara berhasil dihapus.');
    }

    /**
     * @return array<string,int|float|string>
     */
    private function buildPayload(int $tahun, string $bulan, int $sisaLalu, int $masuk, int $putus): array
    {
        $rawSisa  = trim((string) $this->request->getPost('sisa_sekarang'));
        $rawRasio = trim((string) $this->request->getPost('rasio_penyelesaian'));

        $sisaSekarang = ($rawSisa !== '' && is_numeric($rawSisa))
            ? max(0, (int) $rawSisa)
            : max(0, $sisaLalu + $masuk - $putus);

        $beban = $sisaLalu + $masuk;
        $rasio = ($rawRasio !== '' && is_numeric($rawRasio))
            ? min(100.0, max(0.0, round((float) $rawRasio, 2)))
            : ($beban > 0 ? round(($putus / $beban) * 100, 2) : 0.0);

        return [
            'tahun'              => $tahun,
            'bulan'              => $bulan,
            'sisa_lalu'          => $sisaLalu,
            'masuk'              => $masuk,
            'putus'              => $putus,
            'sisa_sekarang'      => $sisaSekarang,
            'rasio_penyelesaian' => $rasio,
        ];
    }
}
