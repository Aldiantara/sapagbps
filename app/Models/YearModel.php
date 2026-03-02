<?php

namespace App\Models;

use CodeIgniter\Model;

class YearModel extends Model
{
    function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    public function getTahun()
    {
        $tahun = $this->db->query("SELECT DISTINCT tahun FROM employee_of_year ORDER BY tahun DESC")->getResultArray();

        return $tahun;
    }

    public function getEmployeYear($tahun)
    {
        $sql = $this->db->query("
            SELECT 
                a.*, 
                b.sampul, 
                b.nip, 
                b.namaPegawai, 
                c.namaJabatan, 
                b.jenisFungsional 
            FROM employee_of_year  a
            join pegawai b ON a.idPegawai = b.idPegawai
            join jabatan c ON b.idJabatan = c.idJabatan
            where a.tahun = ?
        ", [$tahun])->getResultArray();
        return $sql;
    }
}
