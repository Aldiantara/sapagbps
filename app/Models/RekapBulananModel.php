<?php

namespace App\Models;

use CodeIgniter\Database\ConnectionInterface;
use CodeIgniter\Model;

class RekapBulananModel extends Model
{
    function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    public function getKategori()
    {
        $getKategori = $this->db->query("SELECT * FROM kategoripenilaian")->getResultArray();
        return $getKategori;
    }

    public function getTahunPenilaian()
    {
        $getTahun =  $this->db->query("SELECT DISTINCT tahun FROM rekapkategoripenilaian ORDER BY tahun DESC")->getResultArray();

        return $getTahun;
    }
    public function getBulanPenilaian()
    {
        $getBulan =  $this->db->query("SELECT DISTINCT bulan FROM rekapkategoripenilaian ORDER BY bulan ASC")->getResultArray();

        return $getBulan;
    }

    public function getPenilaianBulanan($data)
    {
        $bulan = $data['bulan'];
        $tahun = $data['tahun'];
        $db = $this->db;

        $totalKategori = $db->table('kategoripenilaian')
            ->countAllResults();

        $rows = $db->query("
            SELECT 
                a.idPegawai,
                p.namaPegawai,
                kp.namaKategori,
                a.nilaiRekap
            FROM rekapkategoripenilaian a
            JOIN pegawai p ON a.idPegawai = p.idPegawai
            JOIN kategoripenilaian kp ON kp.idKategori = a.idKategori
            WHERE a.bulan = ?
            AND a.tahun = ?
        ", [$bulan, $tahun])->getResultArray();

        $dataPegawai = [];

        foreach ($rows as $r) {

            $id = $r['idPegawai'];

            if (!isset($dataPegawai[$id])) {
                $dataPegawai[$id] = [
                    'idPegawai'   => $id,
                    'namaPegawai' => $r['namaPegawai'],
                    'total'       => 0,
                    'kategori'    => []
                ];
            }

            $dataPegawai[$id]['total'] += (float)$r['nilaiRekap'];
            $dataPegawai[$id]['kategori'][$r['namaKategori']] = (float)$r['nilaiRekap'];
        }

        foreach ($dataPegawai as &$p) {

            $nilaiBulan = floor($p['total'] / max($totalKategori, 1));
            $p['nilaiBulan'] = $nilaiBulan;

            // UPSERT (lebih clean & cepat)
            $db->table('rekapbulan')->upsert([
                'idPegawai'  => $p['idPegawai'],
                'bulan'      => $bulan,
                'tahun'      => $tahun,
                'nilaiBulan' => $nilaiBulan
            ]);
        }

        usort($dataPegawai, fn($a, $b) => $b['nilaiBulan'] <=> $a['nilaiBulan']);

        return array_values($dataPegawai);
    }
}
