<?php

namespace App\Models;

use CodeIgniter\Database\ConnectionInterface;
use CodeIgniter\Model;
use CodeIgniter\Validation\ValidationInterface;

class PegawaiModel extends Model
{
    function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    public function ubahStatus($id, $status)
    {
        $query = $this->db->query("UPDATE pegawai SET status = '$status' WHERE idPegawai ='$id' ");

        return $query;
    }

    public function getDataPegawai()
    {
        // $select = $this->db->query("SELECT * FROM pegawai")->getResultArray();
        $select = $this->db->query("SELECT a.*, b.idJabatan, b.namaJabatan  FROM pegawai a, jabatan b WHERE a.idJabatan = b.idJabatan ")->getResultArray();

        return $select;
    }

    public function getNamaJabatan()
    {
        $getData = $this->db->query("SELECT * FROM jabatan WHERE status = '1' ")->getResultArray();

        return $getData;
    }

    public function isertDataPegawai($data)
    {
        $nip = $data['nip'];
        $namaPegawai = $data['namaPegawai'];
        $sampul = $data['sampul'];
        $Jabatan = $data['Jabatan'];
        $golongan = $data['golongan'];
        $fungsional = $data['fungsional'];
        $status = $data['status'];

        $insert = $this->db->query("INSERT INTO pegawai (idJabatan, nip, namaPegawai, sampul, golongan, jenisFungsional, status) VALUES('$Jabatan','$nip', '$namaPegawai', '$sampul', '$golongan', '$fungsional', '$status')");

        return $insert;
    }

    public function deleteDataPegawai($idPegawai)
    {
        $delete = $this->db->query("DELETE FROM pegawai WHERE idPegawai = '$idPegawai' ");

        return $delete;
    }

    public function ambilDataPegawai($idPegawai)
    {
        $select = $this->db->query("SELECT * FROM pegawai WHERE idPegawai = '$idPegawai' ")->getRowArray();

        return $select;
    }

    public function updatePegawai($data)
    {
        $idPegawai = $data['idPegawai'];
        $nip = $data['nip'];
        $namaPegawai = $data['namaPegawai'];
        $sampul = $data['sampul'];
        $Jabatan = $data['Jabatan'];
        $golongan = $data['golongan'];
        $fungsional = $data['fungsional'];
        $status = $data['status'];


        if ($sampul != null) {
            $update = $this->db->query("UPDATE pegawai SET idJabatan = '$Jabatan', nip = '$nip', namaPegawai = '$namaPegawai', sampul = '$sampul', golongan = '$golongan', jenisFungsional = '$fungsional', status = '$status' WHERE idPegawai = '$idPegawai' ");
        } else {
            $update = $this->db->query("UPDATE pegawai SET idJabatan = '$Jabatan', nip = '$nip', namaPegawai = '$namaPegawai', golongan = '$golongan', jenisFungsional = '$fungsional', status = '$status' WHERE idPegawai = '$idPegawai' ");
        }

        return $update;
    }
}
