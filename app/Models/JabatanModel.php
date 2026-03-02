<?php

namespace App\Models;

use CodeIgniter\Model;

class JabatanModel extends Model
{
    function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    //fungsi query ambil data jabatan

    public function getDataJabatan()
    {
        $data = $this->db->query("SELECT * FROM jabatan");

        return $data->getResultArray();
    }

    public function ubahStatus($id, $status)
    {
        $query = $this->db->query("UPDATE jabatan SET status = '$status' WHERE idJabatan ='$id' ");

        return $query;
    }

    public function tambahJabatan($tambah)
    {
        $namaJabatan = $tambah['namaJabatan'];
        $status = $tambah['status'];

        $tambah = $this->db->query("INSERT INTO jabatan (namaJabatan, status) VALUES('$namaJabatan','$status')");
        return $tambah;
    }

    public function hapusData($idJabatan)
    {
        $hapus = $this->db->query("DELETE FROM jabatan WHERE idJabatan = '$idJabatan' ");

        return $hapus;
    }

    public function editDataJabatan($idJabatan)
    {
        $getData = $this->db->query("SELECT * FROM jabatan WHERE idJabatan = '$idJabatan'")->getRowArray();

        return $getData;
    }

    public function updateDataJabatan($idJabatan, $data)
    {
        $namaJabatan = $data['namaJabatan'];
        $status = $data['status'];

        $update = $this->db->query("UPDATE jabatan SET namaJabatan = '$namaJabatan', status = '$status' WHERE idJabatan = '$idJabatan'");
        return $update;
    }
}
