<?php

namespace App\Models;

use CodeIgniter\Database\ConnectionInterface;
use CodeIgniter\Model;

class SubIndikatorModel extends Model
{
    function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    public function getDataSubIndikator()
    {
        $query = $this->db->query("SELECT a.*, b.namaKategori, b.idKategori FROM subkategori a, kategoripenilaian b WHERE a.idKategori = b.idKategori")->getResultArray();
        return $query;
    }

    public function ubahStatus($id, $status)
    {
        $query = $this->db->query("UPDATE subkategori SET status = '$status' WHERE idSubKategori ='$id' ");

        return $query;
    }

    public function getDataKategori()
    {
        $query = $this->db->query("SELECT * FROM kategoripenilaian")->getResultArray();
        return $query;
    }

    public function tambahDataSubIndikator($data)
    {
        $indikator = $data['indikator'];
        $kodeSubIndikator = $data['kode_sub_indikator'];
        $namaSubIndikator = $data['nama_sub_indikator'];
        $status = $data['status'];

        $query = $this->db->query("INSERT INTO subkategori (idKategori, kode, namaSubKategori, status) VALUES ('$indikator', '$kodeSubIndikator', '$namaSubIndikator', '$status')");

        return $query;
    }

    public function hapusDataSubIndikator($idSubKategori)
    {
        $delete = $this->db->query("DELETE FROM subkategori WHERE idSubKategori = '$idSubKategori' ");

        return $delete;
    }

    public function getDataSubIndikatorById($idSubKategori)
    {
        $getData = $this->db->query("SELECT * FROM subkategori WHERE idSubKategori = '$idSubKategori' ")->getRowArray();

        return $getData;
    }

    public function updateDataSubIndikator($idSubKategori, $data)
    {
        $indikator = $data['indikator'];
        $kodeSubIndikator = $data['kodeSubIndikator'];
        $namaSubIndikator = $data['namaSubIndikator'];
        $status = $data['status'];

        $update = $this->db->query("UPDATE subkategori SET idKategori = '$indikator', kode = '$kodeSubIndikator', namaSubKategori = '$namaSubIndikator', status = '$status' WHERE idSubKategori = '$idSubKategori' ");

        return $update;
    }
}
