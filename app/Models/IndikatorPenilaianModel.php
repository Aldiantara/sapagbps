<?php

namespace App\Models;

use CodeIgniter\Database\ConnectionInterface;
use CodeIgniter\Model;

class IndikatorPenilaianModel extends Model
{
    function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    public function getIndikatorPenilaian()
    {
        $select = $this->db->query("SELECT * FROM kategoripenilaian")->getResultArray();

        return $select;
    }

    public function ubahStatus($id, $status)
    {
        $query = $this->db->query("UPDATE kategoripenilaian SET status = '$status' WHERE idKategori ='$id' ");

        return $query;
    }

    public function tambahData($data)
    {
        $kodeIndikator = $data['kodeIndikator'];
        $namaIndikator = $data['namaIndikator'];
        $status = $data['status'];

        $insert = $this->db->query("INSERT INTO kategoripenilaian (kode, namaKategori, status) VALUES ('$kodeIndikator', '$namaIndikator', '$status')");

        return $insert;
    }

    public function hapusIndikator($idKategori)
    {
        $delete = $this->db->query("DELETE FROM kategoripenilaian WHERE idKategori = '$idKategori' ");

        return $delete;
    }

    public function getIndikatorById($idKategori)
    {
        $select = $this->db->query("SELECT * FROM kategoripenilaian WHERE idKategori = '$idKategori' ")->getRowArray();

        return $select;
    }

    function updateIndikator($idKategori, $data)
    {
        $kodeIndikator = $data['kodeIndikator'];
        $namaIndikator = $data['namaIndikator'];
        $status = $data['status'];

        $update = $this->db->query("UPDATE kategoripenilaian SET kode = '$kodeIndikator', namaKategori = '$namaIndikator', status = '$status' WHERE idKategori = '$idKategori' ");

        return $update;
    }
}
