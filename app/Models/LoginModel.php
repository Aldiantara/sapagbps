<?php

namespace App\Models;

use CodeIgniter\Model;

class LoginModel extends Model
{
    function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    function getUser($username)
    {
        $sql = "
            SELECT a.idUser, a.username, a.password, a.role, b.*
            FROM users a
            JOIN pegawai b ON a.idPegawai = b.idPegawai
            WHERE a.username = ?
            LIMIT 1
        ";

        return $this->db->query($sql, [$username])->getRow();
    }
}
