<?php

namespace App\Models;

use CodeIgniter\Model;

class StatistikPerkaraModel extends Model
{
    protected $table            = 'statistik_perkara';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'tahun', 'bulan', 'sisa_lalu', 'masuk', 'putus', 'sisa_sekarang', 'rasio_penyelesaian'
    ];
    protected $useTimestamps    = false;

    public const URUTAN_BULAN = [
        'Januari' => 1, 'Februari' => 2, 'Maret' => 3, 'April' => 4,
        'Mei' => 5, 'Juni' => 6, 'Juli' => 7, 'Agustus' => 8,
        'September' => 9, 'Oktober' => 10, 'November' => 11, 'Desember' => 12,
    ];

    public function getByYear(int $year): array
    {
        $rows = $this->where('tahun', $year)->findAll();
        usort($rows, static function (array $a, array $b): int {
            $oa = self::URUTAN_BULAN[$a['bulan'] ?? ''] ?? 99;
            $ob = self::URUTAN_BULAN[$b['bulan'] ?? ''] ?? 99;
            return $oa <=> $ob ?: ((int) ($a['id'] ?? 0) <=> (int) ($b['id'] ?? 0));
        });
        return $rows;
    }

    /**
     * @return list<int>
     */
    public function getAvailableYears(): array
    {
        $rows = $this->select('tahun')->distinct()->orderBy('tahun', 'DESC')->findAll();
        $years = array_map(static fn ($r) => (int) $r['tahun'], $rows);
        return $years ?: [(int) date('Y')];
    }

    /**
     * @param list<array<string,mixed>> $rows
     * @return array<string,int|float|string>
     */
    public static function hitungRingkasan(array $rows): array
    {
        if (empty($rows)) {
            return [
                'total_masuk'   => 0,
                'total_putus'   => 0,
                'sisa_awal'     => 0,
                'sisa_akhir'    => 0,
                'rasio_total'   => 0.0,
                'rentang_bulan' => '-',
            ];
        }

        $totalMasuk = 0;
        $totalPutus = 0;
        foreach ($rows as $r) {
            $totalMasuk += (int) ($r['masuk'] ?? 0);
            $totalPutus += (int) ($r['putus'] ?? 0);
        }

        $first = $rows[0];
        $last  = $rows[count($rows) - 1];
        $sisaAwal  = (int) ($first['sisa_lalu'] ?? 0);
        $sisaAkhir = (int) ($last['sisa_sekarang'] ?? 0);
        $beban     = $sisaAwal + $totalMasuk;
        $rasio     = $beban > 0 ? round(($totalPutus / $beban) * 100, 2) : 0.0;

        $firstShort = mb_substr((string) ($first['bulan'] ?? ''), 0, 3);
        $lastShort  = mb_substr((string) ($last['bulan'] ?? ''), 0, 3);
        $rentang    = ($firstShort === $lastShort) ? $firstShort : ($firstShort . ' - ' . $lastShort);

        return [
            'total_masuk'   => $totalMasuk,
            'total_putus'   => $totalPutus,
            'sisa_awal'     => $sisaAwal,
            'sisa_akhir'    => $sisaAkhir,
            'rasio_total'   => $rasio,
            'rentang_bulan' => $rentang,
        ];
    }
}
