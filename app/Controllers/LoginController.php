<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\LoginModel;

class LoginController extends BaseController
{
    protected $loginModel;

    function __construct()
    {
        $this->loginModel = new LoginModel;
    }
    function index()
    {
        return view('admin/login');
    }

    function Login()
    {
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        if ($username === '' || $password === '') {
            return $this->response->setJSON([
                'status' => '0',
                'pesan' => 'Username dan password wajib diisi'
            ]);
        }

        $users = $this->loginModel->getUser($username);
        if (!empty($users)) {
            //verifikasi password
            if (password_verify($password, $users->password)) {
                $sesionLogin = [
                    'idUser' => $users->idUser,
                    'namaPegawai' => $users->namaPegawai,
                    'sampul' => $users->sampul,
                    'username' => $users->username,
                    'role' => $users->role,
                    'isLoggedIn' => true

                ];
                session()->set($sesionLogin);
                $redirect = [
                    'admin'     => base_url('dashboard'),
                    'pegawai'   => base_url('dashboard'),
                    'pimpinan'  => base_url('dashboard'),
                ];

                $hasil = [
                    'status' => '1',
                    'pesan' => 'Login Berhasil',
                    'redirect' => $redirect[$users->role] ?? base_url('login'),
                    'data' => $sesionLogin
                ];
            } else {
                $hasil = [
                    'status' => '0',
                    'pesan' => 'password yang anda masukan salah'
                ];
            }
        } else {
            $hasil = [
                'status' => '0',
                'pesan' => 'Username anda tidak cocok!',
            ];
        }
        return $this->response->setJSON($hasil);
    }

    public function logout()
    {
        // hancurin semua session
        session()->destroy();

        // redirect ke login
        return redirect()->to('/')->with('success', 'Berhasil logout');
    }
}
