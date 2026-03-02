<?php

namespace App\Models;

use CodeIgniter\Model;

class OutputKegiatanNilaiModel extends Model
{
    function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    public function getDataByPeriode($bulan, $tahun, $idKategori)
    {
        $query = $this->db->query("
            SELECT 
                p.idPegawai,
                p.namaPegawai,
                sk.idSubKategori,
                sk.namaSubKategori,
                np.nilaiInput,
                rk.nilaiRekap
            FROM pegawai p
            LEFT JOIN nilaipenilaian np 
                ON np.idPegawai = p.idPegawai
                AND np.bulan = ?
                AND np.tahun = ?
            LEFT JOIN subkategori sk 
                ON sk.idSubKategori = np.idSubKategori
                AND sk.idKategori = ?
            LEFT JOIN rekapkategoripenilaian rk
                ON rk.idPegawai = p.idPegawai
                AND rk.idKategori = ?
                AND rk.bulan = ?
                AND rk.tahun = ?
            WHERE p.status = 1
            ORDER BY p.namaPegawai ASC
        ", [$bulan, $tahun, $idKategori, $idKategori, $bulan, $tahun]);

        return $query->getResultArray();
    }

    public function getSubKategoriOutputKegiatan()
    {
        // ambil kategori "Output Kegiatan"
        $kategori = $this->db->table('kategoripenilaian')
            ->where('namaKategori', 'Output Kegiatan')
            ->where('status', 1)
            ->get()
            ->getRowArray();

        if (!$kategori) {
            return [];
        }

        // ambil subkategori berdasarkan idKategori
        return $this->db->table('subkategori')
            ->where('idKategori', $kategori['idKategori'])
            ->where('status', 1)
            ->get()
            ->getResultArray();
    }

    function simpanPenilaianOutputKegiatan(array $data)
    {
        $db = $this->db;
        $db->transStart();

        // AMBIL ID KATEGORI
        $kategori = $db->table('kategoripenilaian')
            ->where('namaKategori', 'Output Kegiatan')
            ->where('status', 1)
            ->get()
            ->getRowArray();

        if (!$kategori) {
            throw new \RuntimeException('Kategori tidak ditemukan');
        }

        $total = 0;
        $jumlah = 0;

        // LOOP NILAI PER SUBKATEGORI
        foreach ($data['nilai'] as $idSubKategori => $nilai) {

            // cek apakah sudah ada
            $cek = $db->table('nilaipenilaian')
                ->where([
                    'idPegawai'     => $data['idPegawai'],
                    'idSubKategori' => $idSubKategori,
                    'bulan'         => $data['bulan'],
                    'tahun'         => $data['tahun'],
                ])
                ->get()
                ->getRowArray();

            if ($cek) {
                // UPDATE
                $db->table('nilaipenilaian')
                    ->where('idNilai', $cek['idNilai'])
                    ->update([
                        'nilaiInput' => $nilai
                    ]);
            } else {
                // INSERT
                $db->table('nilaipenilaian')->insert([
                    'idPegawai'     => $data['idPegawai'],
                    'idSubKategori' => $idSubKategori,
                    'bulan'         => $data['bulan'],
                    'tahun'         => $data['tahun'],
                    'nilaiInput'    => $nilai
                ]);
            }

            $total += $nilai;
            $jumlah++;
        }

        // HITUNG RATA-RATA
        $rata2 = $jumlah ? $total / $jumlah : 0;

        // CEK REKAP
        $cekRekap = $db->table('rekapkategoripenilaian')
            ->where([
                'idPegawai'  => $data['idPegawai'],
                'idKategori' => $kategori['idKategori'],
                'bulan'      => $data['bulan'],
                'tahun'      => $data['tahun'],
            ])
            ->get()
            ->getRowArray();

        if ($cekRekap) {
            $db->table('rekapkategoripenilaian')
                ->where('idRekap', $cekRekap['idRekap'])
                ->update([
                    'nilaiRekap' => $rata2
                ]);
        } else {
            $db->table('rekapkategoripenilaian')->insert([
                'idPegawai'  => $data['idPegawai'],
                'idKategori' => $kategori['idKategori'],
                'bulan'      => $data['bulan'],
                'tahun'      => $data['tahun'],
                'nilaiRekap' => $rata2
            ]);
        }

        $db->transComplete();
        return $db->transStatus();
    }
}
