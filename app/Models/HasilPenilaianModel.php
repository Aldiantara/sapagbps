<?php

namespace App\Models;

use CodeIgniter\Database\ConnectionInterface;
use CodeIgniter\Model;

class HasilPenilaianModel extends Model
{
    function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    public function getPegawaiById($userId)
    {
        $query = $this->db->query("
            SELECT 
                a.idPegawai 
            FROM pegawai a 
            JOIN users b ON a.idPegawai = b.idPegawai 
            WHERE b.idUser = ? ", [$userId])
            ->getRowArray();

        return $query;
    }
    public function getDataPegawaiByIdUser($idUser)
    {
        $query = $this->db->query("
            SELECT 
                a.idPegawai, 
                a.namaPegawai, 
                a.nip, 
                c.namaJabatan
            FROM pegawai a 
            JOIN users b ON a.idPegawai = b.idPegawai 
            JOIN jabatan c ON a.idJabatan = c.idJabatan
            WHERE b.idUser = ? ", [$idUser])
            ->getRowArray();

        return $query;
    }

    public function getKategoriPenilaian()
    {
        $query = $this->db->query("SELECT idKategori, namaKategori FROM kategoripenilaian")
            ->getResultArray();
        return $query;
    }

    public function getSubKategori()
    {
        $query = $this->db->query("
        SELECT 
            a.idSubKategori, 
            a.namaSubKategori, 
            a.idKategori 
        FROM subkategori a, kategoripenilaian b
        WHERE a.idKategori = b.idKategori
        ")->getResultArray();

        return $query;
    }

    public function getNilaiPegawai($idPegawai, $bulan, $tahun)
    {
        $getPenilaian = $this->db->query("
            SELECT 
                a.idPegawai, 
                a.namaPegawai, 
                a.nip,
                b.nilaiInput,
                c.idSubKategori,
                c.namaSubKategori,
                d.idKategori,
                d.namaKategori,
                e.nilaiRekap
                
            FROM pegawai a
            LEFT JOIN nilaipenilaian b 
                ON a.idPegawai = b.idPegawai
                AND b.bulan = ?
                AND b.tahun = ? 
            LEFT JOIN subkategori c ON b.idSubKategori = c.idSubKategori
            LEFT JOIN kategoripenilaian d ON c.idKategori = d.idKategori
            LEFT JOIN rekapkategoripenilaian e 
                ON e.idKategori = d.idKategori
                AND e.idPegawai = a.idPegawai
                AND e.bulan = ? 
                AND e.tahun = ?
            WHERE a.idPegawai = ? 
            ORDER BY a.idPegawai ASC
        ", [
            $bulan,
            $tahun,
            $bulan,
            $tahun,
            $idPegawai,
        ])->getResultArray();

        return $getPenilaian;
    }
}
