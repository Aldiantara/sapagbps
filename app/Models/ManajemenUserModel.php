<?php

namespace App\Models;

use CodeIgniter\Model;

class ManajemenUserModel extends Model
{
    function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    public function getUserData()
    {
        $query = $this->db->query("SELECT a.*, b.nip, b.namaPegawai, c.namaJabatan FROM users a, pegawai b, jabatan c WHERE a.idPegawai = b.idPegawai AND b.idJabatan = c.idJabatan")->getResultArray();

        return $query;
    }
    public function ubahStatus($id, $status)
    {
        $query = $this->db->query("UPDATE users SET status = ? WHERE idUser = ?", [$status, $id]);

        return $query;
    }
    public function getPegawaiByNip()
    {
        $query = $this->db->query("SELECT a.*, b.namaJabatan FROM pegawai a, jabatan b WHERE a.idJabatan = b.idJabatan AND a.status = '1'")->getResultArray();

        return $query;
    }

    public function getDatabyUsername($username)
    {
        $query = $this->db->query("SELECT * FROM users WHERE username = ?", [$username])->getRow();

        return $query;
    }

    public function isertUserBaru($data)
    {
        $idPegawai = $data['idPegawai'];
        $username = $data['username'];
        $password = $data['password'];
        $role = $data['role'];
        $status = $data['status'];

        $query = $this->db->query("INSERT INTO users (idPegawai, username, password, role, status) VALUES (?, ?, ?, ?, ?)", [$idPegawai, $username, $password, $role, $status]);

        return $query;
    }

    public function hapusUserById($id)
    {
        $query = $this->db->query("DELETE FROM users WHERE idUser = ?", [$id]);

        return $query;
    }

    public function getDataById($idUser)
    {
        $select = $this->db->query("SELECT a.*, b.nip, b.namaPegawai, c.namaJabatan FROM users a, pegawai b, jabatan c WHERE a.idPegawai = b.idPegawai AND b.idJabatan = c.idJabatan AND a.idUser = '$idUser' ")->getRowArray();

        return $select;
    }

    function updateDataUser($idUser2, $data)
    {
        $builder = $this->db->table('users');

        $updateData = [
            'username' => $data['username2'],
            'role'     => $data['role2'],
            'status'   => $data['status2']
        ];

        // Kalau password diisi dan tidak kosong
        if (!empty($data['password2'])) {
            $updateData['password'] = $data['password2'];
        }

        return $builder->where('idUser', $idUser2)
            ->update($updateData);
    }

    // function updateDataUser($idUser2, $data)
    // {
    //     $username2 = $data['username2'];
    //     $role2 = $data['role2'];
    //     $status2 = $data['status2'];
    //     $password2 = $data['password2'];

    //     if ($password2 != null) {
    //         $update = $this->db->query("UPDATE users SET username = '$username2', role = '$role2', status = '$status2', password = '$password2' WHERE idUser = '$idUser2' ");
    //     } else {
    //         $update = $this->db->query("UPDATE users SET username = '$username2', role = '$role2', status = '$status2' WHERE idUser = '$idUser2' ");
    //     }
    //     return $update;
    // }
}
