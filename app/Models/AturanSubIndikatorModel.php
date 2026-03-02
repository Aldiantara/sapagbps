<?php

namespace App\Models;

use CodeIgniter\Model;

class AturanSubIndikatorModel extends Model
{
    function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    public function getDataAturan()
    {
        $getData = $this->db->query("SELECT a.*, b.idSubKategori, b.namaSubKategori FROM aturan_penilaian a, subkategori b WHERE a.idSubKategori = b.idSubKategori ")->getResultArray();
        return $getData;
    }

    public function getDataSubIndikator()
    {
        $query = $this->db->query("SELECT * FROM subkategori")->getResultArray();
        return $query;
    }

    public function tambahDataAturan($data)
    {

        $subIndikator = $data['subIndikator'];
        $aturanPenilaian = $data['aturanPenilaian'];
        $nilai = $data['nilai'];
        $keterangan = $data['keterangan'];

        $insert = $this->db->query("INSERT INTO aturan_penilaian(idSubKategori, aturan, nilai, keterangan)VALUES('$subIndikator','$aturanPenilaian','$nilai','$keterangan')");

        return $insert;
    }

    public function hapusData($idAturan)
    {
        $delete = $this->db->query("DELETE FROM aturan_penilaian WHERE idAturan = '$idAturan' ");
        return $delete;
    }

    public function editDataAturan($idAturan)
    {
        $edit = $this->db->query("SELECT * FROM aturan_penilaian WHERE idAturan = '$idAturan' ")->getRowArray();

        return $edit;
    }

    public function updateDataAturan($data)
    {
        $idAturan = $data['idAturan'];
        $subIndikator = $data['subIndikator'];
        $aturanPenilaian = $data['aturanPenilaian'];
        $nilai = $data['nilai'];
        $keterangan = $data['keterangan'];

        $update = $this->db->query("UPDATE aturan_penilaian SET idSubKategori = '$subIndikator', aturan = '$aturanPenilaian', nilai = '$nilai', keterangan = '$keterangan' WHERE idAturan = '$idAturan' ");

        return $update;
    }
}
