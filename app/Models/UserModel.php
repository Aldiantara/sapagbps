<?php

namespace App\Models;

use CodeIgniter\Database\ConnectionInterface;
use CodeIgniter\Model;
use CodeIgniter\Validation\ValidationInterface;

class UserModel extends Model
{
    function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    function ubahPassword($userId, $newPassword)
    {
        $query = $this->db->query("UPDATE users SET password = '$newPassword' WHERE idUser = '$userId' ");
        return $query;
    }
}
