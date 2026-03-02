<?php

namespace App\Controllers;

use App\Controllers\BaseController;

use App\Models\ManajemenUserModel;

class ManajemenUserController extends BaseController
{

    protected $manajemenUserModel;

    function __construct()
    {
        $this->manajemenUserModel = new ManajemenUserModel();
    }
    public function index()
    {
        $data = [
            'title' => 'Manajemen User',
            'user' => $this->manajemenUserModel->getUserData()
        ];

        return view('admin/manajemenUser', $data);
    }

    function ubahStatus()
    {
        $id = $this->request->getPost('id');
        $status = $this->request->getPost('status');

        $this->manajemenUserModel->ubahStatus($id, $status);

        return $this->response->setJSON([
            'success' => true,
            'status' => $status
        ]);
    }

    function getPegawai()
    {
        if (!$this->request->isAJAX()) {
            return redirect()->back();
        }

        $pegawai = $this->manajemenUserModel->getPegawaiByNip();
        return $this->response->setJSON($pegawai);
    }

    function tambahUser()
    {
        $nipPegawai = $this->request->getPost('nipPegawai');
        $username = $this->request->getPost('username');
        $password = password_hash($this->request->getPost('password'), PASSWORD_BCRYPT);
        $role = $this->request->getPost('role');
        $status = $this->request->getPost('status');

        $data = [
            'idPegawai' => $nipPegawai,
            'username' => $username,
            'password' => $password,
            'role' => $role,
            'status' => $status
        ];
        $dataUser = $this->manajemenUserModel->getDatabyUsername($username); // cek apakah username sudah terdaftar    

        if (!empty($dataUser)) {
            $hasil = [
                'status' => '0',
                'pesan' => 'Username sudah terdaftar, silahkan gunakan username lain',
                'data' => $dataUser
            ];
        } else {
            $insert =  $this->manajemenUserModel->isertUserBaru($data);
            if ($insert) {
                $hasil = [
                    'status' => '1',
                    'pesan' => 'Berhasil menambahkan user baru',
                    'data' => $insert
                ];
            } else {
                $hasil = [
                    'status' => '0',
                    'pesan' => 'Gagal menambahkan user baru',
                    'data' => $insert
                ];
            }
        }
        return $this->response->setJSON($hasil);
    }

    function hapusDataUser()
    {
        $id = $this->request->getPost('idUser');

        $query = $this->manajemenUserModel->hapusUserById($id);

        if ($query) {
            $hasil = [
                'status' => '1',
                'pesan' => 'Berhasil menghapus data user',
                'data' => $query
            ];
        } else {
            $hasil = [
                'status' => '0',
                'pesan' => 'Gagal menghapus data user',
                'data' => $query
            ];
        }

        return $this->response->setJSON($hasil);
    }

    function editDataUser()
    {
        $idUser = $this->request->getPost('idUser');

        $getData = $this->manajemenUserModel->getDataById($idUser);

        if ($getData) {
            $hasil = [
                'status' => '1',
                'pesan' => 'berhasil mendapatkan data!',
                'data' => $getData
            ];
        } else {
            $hasil = [
                'status' => '0',
                'pesan' => 'gagal mendapatkan data',

            ];
        }
        return $this->response->setJSON($hasil);
    }

    function updateUserData()
    {
        $idUser2   = $this->request->getPost('idUser2');
        $passwordInput = $this->request->getPost('password2');
        $data = [
            'username2' => $this->request->getPost('username2'),
            'role2'     => $this->request->getPost('role2'),
            'status2'   => $this->request->getPost('status2'),
            'password2' => !empty($passwordInput) ? password_hash($passwordInput, PASSWORD_BCRYPT) : null
        ];

        $updateData = $this->manajemenUserModel->updateDataUser($idUser2, $data);

        if ($updateData) {
            $hasil = [
                'status' => '1',
                'pesan' => 'Data berhasil di update!',
                'data' => $updateData
            ];
        } else {
            $hasil = [
                'status' => '0',
                'pesan' => 'Gagal melakukan Update Data',
            ];
        }
        return $this->response->setJSON($hasil);
    }
}
