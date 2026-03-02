<?php

namespace App\Models;

use CodeIgniter\Model;

class RekapTriwulanModel extends Model
{
    function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    public function getTahunRekap()
    {
        $getTahun = $this->db->query(" SELECT DISTINCT tahun FROM rekapbulan ORDER BY tahun DESC")->getResultArray();

        return $getTahun;
    }

    // public function getRekapTriwulan($triwulan, $tahun)
    // {
    //     $range = [
    //         1 => [1, 3],
    //         2 => [4, 6],
    //         3 => [7, 9],
    //         4 => [10, 12]
    //     ];

    //     if (!isset($range[$triwulan])) return [];

    //     [$bulanAwal, $bulanAkhir] = $range[$triwulan];

    //     $rows = $this->db->query("
    //     SELECT 
    //         rb.idPegawai,
    //         p.namaPegawai,
    //         p.jenisFungsional,
    //         rb.bulan,
    //         rb.nilaiBulan
    //     FROM rekapbulan rb
    //     JOIN pegawai p ON p.idPegawai = rb.idPegawai
    //     WHERE rb.tahun = ?
    //     AND rb.bulan BETWEEN ? AND ?
    //     AND NOT EXISTS (
    //         SELECT 1
    //         FROM nilaipenilaian np
    //         WHERE np.idPegawai = rb.idPegawai
    //         AND np.idSubKategori = 2
    //         AND np.nilaiInput >= 1
    //         AND np.tahun = rb.tahun
    //         AND np.bulan BETWEEN ? AND ?
    //     )
    //     ORDER BY rb.idPegawai, rb.bulan
    // ", [
    //         $tahun,
    //         $bulanAwal,
    //         $bulanAkhir,
    //         $bulanAwal,
    //         $bulanAkhir
    //     ])->getResultArray();

    //     // olah per pegawai
    //     $result = [];

    //     foreach ($rows as $r) {
    //         $id = $r['idPegawai'];

    //         if (!isset($result[$id])) {
    //             $result[$id] = [
    //                 'idPegawai' => $id,
    //                 'namaPegawai' => $r['namaPegawai'],
    //                 'jenisFungsional' => $r['jenisFungsional'],
    //                 'bulan' => [],
    //                 'total' => 0
    //             ];
    //         }

    //         if (!isset($result[$id]['bulan'][$r['bulan']])) {
    //             $result[$id]['bulan'][$r['bulan']] = (float)$r['nilaiBulan'];
    //             $result[$id]['total'] += (float)$r['nilaiBulan'];
    //         }
    //     }

    //     foreach ($result as &$r) {
    //         $r['nilaiTriwulan'] = floor($r['total'] / 3);
    //         unset($r['total']);
    //     }

    //     return array_values($result);
    // }

    public function getRekapTriwulan($triwulan, $tahun, $kelompokJabatan)
    {
        $range = [
            1 => [1, 3],
            2 => [4, 6],
            3 => [7, 9],
            4 => [10, 12]
        ];

        if (!isset($range[$triwulan])) return [];

        [$bulanAwal, $bulanAkhir] = $range[$triwulan];

        // QUERY AMBIL NILAI BULAN
        $sql = "
            SELECT 
                rb.idPegawai,
                p.namaPegawai,
                p.jenisFungsional,
                rb.bulan,
                rb.nilaiBulan
            FROM rekapbulan rb
            JOIN pegawai p ON p.idPegawai = rb.idPegawai
            WHERE rb.tahun = ?
            AND rb.bulan BETWEEN ? AND ?
        ";

        $params = [$tahun, $bulanAwal, $bulanAkhir];

        // FILTER JABATAN
        if (!empty($kelompokJabatan) && $kelompokJabatan !== "all") {

            $jabatanArray = array_map('intval', explode(',', $kelompokJabatan));
            $placeholders = implode(',', array_fill(0, count($jabatanArray), '?'));

            $sql .= " AND p.jenisFungsional IN ($placeholders)";
            $params = array_merge($params, $jabatanArray);
        }

        $sql .= "
            AND NOT EXISTS (
                SELECT 1
                FROM nilaipenilaian np
                WHERE np.idPegawai = rb.idPegawai
                AND np.idSubKategori = 2
                AND np.nilaiInput >= 1
                AND np.tahun = rb.tahun
                AND np.bulan BETWEEN ? AND ?
            )
            ORDER BY rb.idPegawai, rb.bulan
        ";

        $params[] = $bulanAwal;
        $params[] = $bulanAkhir;

        $rows = $this->db->query($sql, $params)->getResultArray();

        // KELOMPOKKAN PER PEGAWAI
        $result = [];

        foreach ($rows as $r) {
            $id = $r['idPegawai'];

            if (!isset($result[$id])) {
                $result[$id] = [
                    'idPegawai' => $id,
                    'namaPegawai' => $r['namaPegawai'],
                    'jenisFungsional' => $r['jenisFungsional'],
                    'bulan' => [],
                    'total' => 0
                ];
            }

            $result[$id]['bulan'][$r['bulan']] = (float)$r['nilaiBulan'];
            $result[$id]['total'] += (float)$r['nilaiBulan'];
        }

        // HITUNG NILAI TRIWULAN & SIMPAN
        $simpan = [];

        foreach ($result as $r) {

            $nilaiTriwulan = floor($r['total'] / 3);

            // cek sudah ada rekaptriwulan?
            $cek = $this->db->table('rekaptriwulan')
                ->where([
                    'idPegawai' => $r['idPegawai'],
                    'tahun' => $tahun,
                    'triwulan' => $triwulan
                ])->get()->getRow();

            if ($cek) {
                $this->db->table('rekaptriwulan')
                    ->where('idTriwulan', $cek->idTriwulan)
                    ->update(['nilaiTriwulan' => $nilaiTriwulan]);
            } else {
                $this->db->table('rekaptriwulan')->insert([
                    'idPegawai'     => $r['idPegawai'],
                    'tahun'         => $tahun,
                    'triwulan'      => $triwulan,
                    'nilaiTriwulan' => $nilaiTriwulan
                ]);
            }

            $simpan[] = [
                'idPegawai' => $r['idPegawai'],
                'namaPegawai' => $r['namaPegawai'],
                'jenisFungsional' => $r['jenisFungsional'],
                'bulan' => $r['bulan'],
                'nilaiTriwulan' => $nilaiTriwulan,
                'is_locked' => 0 // nanti diisi di bawah
            ];
        }

        // CEK STATUS PEMENANG BERDASARKAN KATEGORI
        $kategori = "all";
        if ($kelompokJabatan == "2") $kategori = "ahli";
        if ($kelompokJabatan == "3,4") $kategori = "terampil";

        foreach ($simpan as &$row) {

            $cekWinner = $this->db->table('employee_of_quarter')
                ->where([
                    'idPegawai' => $row['idPegawai'],
                    'tahun' => $tahun,
                    'triwulan' => $triwulan,
                    'kategori' => $kategori
                ])->get()->getRow();

            $row['is_locked'] = $cekWinner ? 1 : 0;
        }

        // SORT DESC NILAI
        usort($simpan, fn($a, $b) => $b['nilaiTriwulan'] <=> $a['nilaiTriwulan']);

        return $simpan;
    }



    // public function simpanQuarter($idPegawai, $triwulan, $tahun, $idUser, $role)
    // {
    //     $rekap = $this->db->table('rekaptriwulan')
    //         ->join('pegawai', 'pegawai.idPegawai = rekaptriwulan.idPegawai')
    //         ->where([
    //             'rekaptriwulan.idPegawai' => $idPegawai,
    //             'rekaptriwulan.tahun' => $tahun,
    //             'rekaptriwulan.triwulan' => $triwulan
    //         ])->get()->getRow();

    //     if (!$rekap) {
    //         return ['status' => 0, 'pesan' => 'Data rekap triwulan tidak ditemukan'];
    //     }

    //     $cekJenis = $this->db->table('employee_of_quarter')
    //         ->where([
    //             'tahun' => $tahun,
    //             'triwulan' => $triwulan,
    //             'jenisFungsional' => $rekap->jenisFungsional
    //         ])->get()->getRow();

    //     if ($cekJenis) {
    //         return ['status' => 0, 'pesan' => 'Pegawai terbaik jenis fungsional ini sudah Ditetapkan'];
    //     }

    //     // SIMPAN EOQ
    //     $this->db->table('employee_of_quarter')->insert([
    //         'idPegawai' => $idPegawai,
    //         'tahun' => $tahun,
    //         'triwulan' => $triwulan,
    //         'nilai' => $rekap->nilaiTriwulan,
    //         'jenisFungsional' => $rekap->jenisFungsional,
    //         'ditetapkanOleh' => $role
    //     ]);

    //     // LOCK DATA TRI WULAN
    //     $this->db->table('rekaptriwulan')
    //         ->where('idTriwulan', $rekap->idTriwulan)
    //         ->update(['is_locked' => 1]);

    //     return ['status' => 1, 'pesan' => 'Berhasil ditetapkan sebagai Employee of Quarter'];
    // }
    public function simpanQuarter($idPegawai, $triwulan, $tahun, $kategori, $role)
    {
        $rekap = $this->db->table('rekaptriwulan r')
            ->join('pegawai p', 'p.idPegawai = r.idPegawai')
            ->where([
                'r.idPegawai' => $idPegawai,
                'r.tahun' => $tahun,
                'r.triwulan' => $triwulan
            ])->get()->getRow();

        if (!$rekap) {
            return [
                'status' => 0,
                'pesan'  => 'Data rekap triwulan tidak ditemukan'
            ];
        }

        // CEK apakah kategori ini sudah ada pemenang
        $cekKategori = $this->db->table('employee_of_quarter')
            ->where([
                'tahun' => $tahun,
                'triwulan' => $triwulan,
                'kategori' => $kategori
            ])->get()->getRow();

        if ($cekKategori) {
            return [
                'status' => 0,
                'pesan'  => 'Kategori ini sudah memiliki pemenang'
            ];
        }

        // SIMPAN EOQ
        $this->db->table('employee_of_quarter')->insert([
            'idPegawai' => $idPegawai,
            'tahun' => $tahun,
            'triwulan' => $triwulan,
            'nilai' => $rekap->nilaiTriwulan,
            'jenisFungsional' => $rekap->jenisFungsional,
            'kategori' => $kategori,
            'ditetapkanOleh' => $role
        ]);

        return [
            'status' => 1,
            'pesan'  => 'Berhasil ditetapkan sebagai Employee of Quarter'
        ];
    }

    public function batalQuarter($idPegawai, $triwulan, $tahun, $kategori)
    {
        $cek = $this->db->table('employee_of_quarter')
            ->where([
                'idPegawai' => $idPegawai,
                'tahun'     => $tahun,
                'triwulan'  => $triwulan,
                'kategori'  => $kategori
            ])
            ->get()
            ->getRow();

        if (!$cek) {
            return [
                'status' => 0,
                'pesan'  => 'Data penetapan tidak ditemukan'
            ];
        }

        $this->db->table('employee_of_quarter')
            ->where('idQuarter', $cek->idQuarter)
            ->delete();

        return [
            'status' => 1,
            'pesan'  => 'Penetapan Employee of Quarter berhasil dibatalkan'
        ];
    }
}
