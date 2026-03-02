<?php

namespace App\Models;

use CodeIgniter\Model;

class RekapTahunanModel extends Model
{
    function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    public function getTahunRekap()
    {
        $getTahun = $this->db->query("SELECT DISTINCT tahun FROM rekapbulan ORDER BY tahun DESC")->getResultArray();

        return $getTahun;
    }

    // public function getRekapTahunan($tahun)
    // {
    //     $rows = $this->db->query("
    //     SELECT 
    //         rb.idPegawai,
    //         p.namaPegawai,
    //         SUM(rb.nilaiBulan) AS totalNilai,
    //         rt.idRekapTahunan,
    //         rt.nilaiTahunan AS nilai_locked,
    //         rt.is_locked
    //     FROM rekapbulan rb
    //     JOIN pegawai p ON p.idPegawai = rb.idPegawai
    //     LEFT JOIN rekaptahunan rt 
    //         ON rt.idPegawai = rb.idPegawai
    //         AND rt.tahun = rb.tahun

    //     WHERE rb.tahun = ?
    //     AND NOT EXISTS (
    //         SELECT 1
    //         FROM nilaipenilaian np
    //         WHERE np.idPegawai = rb.idPegawai
    //         AND np.idSubKategori = 2
    //         AND np.nilaiInput >= 1
    //         AND np.tahun = rb.tahun
    //     )

    //     GROUP BY rb.idPegawai
    //     ORDER BY totalNilai DESC
    // ", [$tahun])->getResultArray();

    //     $hasil = [];

    //     foreach ($rows as $r) {

    //         // JIKA SUDAH DITETAPKAN → NILAI TIDAK BERUBAH
    //         if ($r['is_locked'] == 1) {
    //             $nilaiTahunan = $r['nilai_locked'];
    //         } else {
    //             $nilaiTahunan = round($r['totalNilai'] / 12, 0);

    //             if ($r['idRekapTahunan']) {
    //                 $this->db->table('rekaptahunan')
    //                     ->where('idRekapTahunan', $r['idRekapTahunan'])
    //                     ->update([
    //                         'nilaiTahunan' => $nilaiTahunan
    //                     ]);
    //             } else {
    //                 $this->db->table('rekaptahunan')->insert([
    //                     'idPegawai'    => $r['idPegawai'],
    //                     'tahun'        => $tahun,
    //                     'nilaiTahunan' => $nilaiTahunan,
    //                     'is_locked'    => 0
    //                 ]);
    //             }
    //         }

    //         $hasil[] = [
    //             'idPegawai'    => $r['idPegawai'],
    //             'namaPegawai'  => $r['namaPegawai'],
    //             'nilaiTahunan' => $nilaiTahunan,
    //             'is_locked'    => $r['is_locked'] ?? 0
    //         ];
    //     }

    //     return $hasil;
    // }

    public function getRekapTahunan($tahun)
    {
        $rows = $this->db->query("
        SELECT 
            rb.idPegawai,
            p.namaPegawai,
            p.jenisFungsional,
            rb.bulan,
            rb.nilaiBulan,
            rt.idRekapTahunan,
            rt.nilaiTahunan AS nilai_locked,
            rt.is_locked
        FROM rekapbulan rb
        JOIN pegawai p ON p.idPegawai = rb.idPegawai
        LEFT JOIN rekaptahunan rt
            ON rt.idPegawai = rb.idPegawai
            AND rt.tahun = rb.tahun
        WHERE rb.tahun = ?
        AND NOT EXISTS (
            SELECT 1
            FROM nilaipenilaian np
            WHERE np.idPegawai = rb.idPegawai
            AND np.idSubKategori = 2
            AND np.nilaiInput >= 1
            AND np.tahun = rb.tahun
        )
        ORDER BY rb.idPegawai, rb.bulan
    ", [$tahun])->getResultArray();

        // OLAH PER PEGAWAI (DINAMIS)
        $result = [];

        foreach ($rows as $r) {
            $id = $r['idPegawai'];

            if (!isset($result[$id])) {
                $result[$id] = [
                    'idPegawai'        => $id,
                    'namaPegawai'      => $r['namaPegawai'],
                    'jenisFungsional'  => $r['jenisFungsional'],
                    'bulan'            => array_fill(1, 12, 0),
                    'total'            => 0,
                    'is_locked'        => $r['is_locked'] ?? 0,
                    'nilai_locked'     => $r['nilai_locked'] ?? null,
                    'idRekapTahunan'   => $r['idRekapTahunan'] ?? null
                ];
            }

            $result[$id]['bulan'][$r['bulan']] = (float)$r['nilaiBulan'];
            $result[$id]['total'] += (float)$r['nilaiBulan'];
        }

        // HITUNG + SIMPAN
        $hasil = [];

        foreach ($result as $r) {

            // JIKA SUDAH DITETAPKAN → AMBIL NILAI LAMA
            if ($r['is_locked'] == 1) {
                $nilaiTahunan = $r['nilai_locked'];
            } else {
                $nilaiTahunan = floor($r['total'] / 12);

                if ($r['idRekapTahunan']) {
                    $this->db->table('rekaptahunan')
                        ->where('idRekapTahunan', $r['idRekapTahunan'])
                        ->update([
                            'nilaiTahunan' => $nilaiTahunan
                        ]);
                } else {
                    $this->db->table('rekaptahunan')->insert([
                        'idPegawai'    => $r['idPegawai'],
                        'tahun'        => $tahun,
                        'nilaiTahunan' => $nilaiTahunan,
                        'is_locked'    => 0
                    ]);
                }
            }

            $hasil[] = [
                'idPegawai'    => $r['idPegawai'],
                'namaPegawai'  => $r['namaPegawai'],
                'jenisFungsional'  => $r['jenisFungsional'],
                'bulan'        => $r['bulan'], // 1–12 DINAMIS
                'nilaiTahunan' => $nilaiTahunan,
                'is_locked'    => $r['is_locked']
            ];
        }

        // SORT NILAI TERBESAR
        usort($hasil, fn($a, $b) => $b['nilaiTahunan'] <=> $a['nilaiTahunan']);

        return $hasil;
    }

    public function simpanQuarter($idPegawai, $tahun, $idUser, $role)
    {
        $rekap = $this->db->table('rekaptahunan')
            ->join('pegawai', 'pegawai.idPegawai = rekaptahunan.idPegawai')
            ->where([
                'rekaptahunan.idPegawai' => $idPegawai,
                'rekaptahunan.tahun' => $tahun,
            ])->get()->getRow();

        if (!$rekap) {
            return ['status' => 0, 'pesan' => 'Data rekap Tahunan tidak ditemukan'];
        }

        $cekJenis = $this->db->table('employee_of_year')
            ->where([
                'tahun' => $tahun,
            ])->get()->getRow();

        if ($cekJenis) {
            return ['status' => 0, 'pesan' => 'Pegawai terbaik Tahun ini sudah Ditetapkan'];
        }

        // SIMPAN EOY
        $this->db->table('employee_of_year')->insert([
            'idPegawai' => $idPegawai,
            'tahun' => $tahun,
            'nilai' => $rekap->nilaiTahunan,
            'ditetapkanOleh' => $role
        ]);

        // LOCK DATA TRI WULAN
        $this->db->table('rekaptahunan')
            ->where('idRekapTahunan', $rekap->idRekapTahunan)
            ->update(['is_locked' => 1]);

        return ['status' => 1, 'pesan' => 'Berhasil ditetapkan sebagai Employee of Year'];
    }

    public function batalQuarter($idPegawai, $tahun)
    {
        $cek = $this->db->table('employee_of_year')
            ->where([
                'idPegawai' => $idPegawai,
                'tahun'     => $tahun
            ])
            ->get()->getRow();

        if (!$cek) {
            return [
                'status' => 0,
                'pesan'  => 'Data penetapan tidak ditemukan'
            ];
        }

        $this->db->table('rekaptahunan')
            ->where([
                'idPegawai' => $idPegawai,
                'tahun'     => $tahun
            ])
            ->update(['is_locked' => 0]);

        $this->db->table('employee_of_year')
            ->where('idEOY ', $cek->idEOY)
            ->delete();

        return [
            'status' => 1,
            'pesan'  => 'Penetapan Employee of the year berhasil dibatalkan'
        ];
    }
}
