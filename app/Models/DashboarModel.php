<?php

namespace App\Models;

use CodeIgniter\Model;

class DashboarModel extends Model
{
    function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    public function getJumlahPegawai()
    {
        $getJumlah = $this->db->query("SELECT COUNT(*) as jumlah FROM pegawai")->getRow()->jumlah;
        return $getJumlah;
    }

    public function getJumlahPegawaiByStatus()
    {
        $getPegawaiByStatus = $this->db->query("SELECT 
            SUM(status = 1) AS jumlah_aktif,
            SUM(status = 0) AS jumlah_nonaktif
            FROM pegawai;")->getRow();
        return $getPegawaiByStatus;
    }

    public function getProgresByPenilaian($bulan, $tahun)
    {
        $getProgresByPenilaian = $this->db->query("SELECT 
            COUNT(DISTINCT CASE WHEN pn.idPegawai IS NOT NULL THEN pg.idPegawai END) AS sudah_dinilai,
            COUNT(DISTINCT CASE WHEN pn.idPegawai IS NULL THEN pg.idPegawai END) AS belum_dinilai
            FROM pegawai pg
            LEFT JOIN nilaipenilaian pn 
                ON pg.idPegawai = pn.idPegawai 
                AND pn.bulan = ? 
                AND pn.tahun = ?
        ", [$bulan, $tahun]);

        return $getProgresByPenilaian->getRow();
    }
}
