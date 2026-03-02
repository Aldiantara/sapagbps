<?php

namespace App\Models;

use CodeIgniter\Model;

class QuarterModel extends Model
{
    function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    public function getTriwulan()
    {
        $triwulan = $this->db->query("SELECT DISTINCT triwulan FROM employee_of_quarter ORDER BY triwulan DESC")->getResultArray();

        return $triwulan;
    }
    public function getTahun()
    {
        $tahun = $this->db->query("SELECT DISTINCT tahun FROM employee_of_quarter ORDER BY tahun DESC")->getResultArray();

        return $tahun;
    }

    public function getEmployeQuarter($triwulan, $tahun)
    {
        $sql = $this->db->query("
            SELECT 
                a.*, 
                b.sampul, 
                b.nip, 
                b.namaPegawai, 
                c.namaJabatan, 
                b.jenisFungsional 
                FROM employee_of_quarter a
                join pegawai b ON a.idPegawai = b.idPegawai
                join jabatan c ON b.idJabatan = c.idJabatan
                WHERE a.jenisFungsional = b.jenisFungsional 
                    AND a.triwulan = ?
                    AND a.tahun = ?
        ", [$triwulan, $tahun])->getResultArray();

        return $sql;
    }
}
