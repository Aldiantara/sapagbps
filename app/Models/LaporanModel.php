<?php

namespace App\Models;

use CodeIgniter\Model;

class LaporanModel extends Model
{
    function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    public function getLaporan($jenis, $tahun, $triwulan = null, $bulan = null)
    {
        $map = [

            'penilaian' => function () use ($tahun, $bulan) {
                $kategori = $this->db->table('kategoripenilaian k')
                    ->select('k.idKategori, k.namaKategori')
                    ->get()->getResult();

                foreach ($kategori as $k) {
                    $k->indikator = $this->db->table('subkategori s')
                        ->select('s.idSubKategori, s.namaSubKategori')
                        ->where('s.idKategori', $k->idKategori)
                        ->get()->getResult();
                }
                $rows = $this->db->table('pegawai p')
                    ->select('
                        a.nilaiInput,
                        r.nilaiRekap,
                        p.idPegawai, 
                        p.namaPegawai, 
                        p.nip,
                        s.idSubKategori,
                        kp.idKategori
                    ')
                    ->join(
                        'nilaipenilaian a',
                        'a.idPegawai = p.idPegawai 
                        AND a.tahun = ' . $this->db->escape($tahun) . ' 
                        AND a.bulan = ' . $this->db->escape($bulan),
                        'left'
                    )
                    ->join('subkategori s', 's.idSubKategori = a.idSubKategori', 'left')
                    ->join('kategoripenilaian kp', 'kp.idKategori = s.idKategori', 'left')
                    ->join(
                        'rekapkategoripenilaian r',
                        'r.idKategori = kp.idKategori 
                        AND r.idPegawai = p.idPegawai 
                        AND r.tahun = ' . $this->db->escape($tahun) . ' 
                        AND r.bulan = ' . $this->db->escape($bulan),
                        'left'
                    )
                    ->orderBy('p.namaPegawai', 'ASC')
                    ->get()
                    ->getResult();


                $final = [];

                foreach ($rows as $r) {

                    $id = $r->idPegawai;

                    if (!isset($final[$id])) {
                        $final[$id] = [
                            'idPegawai' => $r->idPegawai,
                            'nama'      => $r->namaPegawai,
                            'nip'       => $r->nip
                        ];
                    }

                    // nilai per subkategori
                    $final[$id]['sub_' . $r->idSubKategori] = $r->nilaiInput ?? 0;

                    // nilai rekap per kategori
                    $final[$id]['rekap_' . $r->idKategori] = $r->nilaiRekap ?? 0;
                }


                return [
                    'header' => $kategori,
                    'data'   => array_values($final)
                ];
            },


            'rekap_bulanan' => function () use ($tahun, $bulan) {
                return $this->db->table('rekapbulan rb')
                    ->select('rb.nilaiBulan,
                        p.namaPegawai,
                        p.nip,
                        a.nilaiRekap,
                        b.namaKategori
                    ')
                    ->join('pegawai p', 'p.idPegawai = rb.idPegawai', 'left')
                    ->join(
                        'rekapkategoripenilaian a',
                        'a.idPegawai = p.idPegawai 
                        AND a.bulan = rb.bulan 
                        AND a.tahun = rb.tahun'
                    )
                    ->join('kategoripenilaian b', 'b.idKategori = a.idKategori', 'left')
                    ->where('rb.tahun', $tahun)
                    ->where('rb.bulan', $bulan)
                    ->orderBy('p.namaPegawai', 'ASC')
                    ->get()
                    ->getResult();
            },

            'rekap_triwulan' => function () use ($tahun, $triwulan) {
                return $this->db->table('rekaptriwulan rt')
                    ->join('pegawai p', 'p.idPegawai = rt.idPegawai')
                    ->where('rt.tahun', $tahun)
                    ->where('rt.triwulan', $triwulan)
                    ->get()->getResult();
            },

            'rekap_tahunan' => function () use ($tahun) {
                return $this->db->table('rekaptahunan rth')
                    ->join('pegawai p', 'p.idPegawai = rth.idPegawai')
                    ->where('rth.tahun', $tahun)
                    ->get()->getResult();
            },

            'eoq' => function () use ($tahun, $triwulan) {
                return $this->db->table('employee_of_quarter eq')
                    ->join('pegawai p', 'p.idPegawai = eq.idPegawai')
                    ->where('eq.tahun', $tahun)
                    ->where('eq.triwulan', $triwulan)
                    ->get()->getResult();
            },

            'eoy' => function () use ($tahun) {
                return $this->db->table('employee_of_year ey')
                    ->join('pegawai p', 'p.idPegawai = ey.idPegawai')
                    ->where('ey.tahun', $tahun)
                    ->get()->getResult();
            }

        ];
        return isset($map[$jenis]) ? $map[$jenis]() : [];
    }
}
