<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;

class UbahPasswordController extends BaseController
{
    protected $userModel;
    function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function updatePassword()
    {

        $newPassword = $this->request->getPost('new_password');
        $confirmPassword = $this->request->getPost('confirm_password');

        $userId = session()->get('idUser'); // Ambil ID pengguna dari session
        if (!$userId) {
            $hasil  = [
                'status' => '0',
                'pesan' => 'Session idUser tidak ditemukan',
                'data' => null
            ];
        } else {
            // Validasi input
            if (!$newPassword || !$confirmPassword) {
                $hasil = [
                    'status' => '0',
                    'message' => 'Semua field harus diisi.'
                ];
            } else {
                if ($newPassword !== $confirmPassword) {
                    $hasil = [
                        'status' => '0',
                        'message' => 'Konfirmasi password tidak cocok.'
                    ];
                } else {
                    // Update password baru
                    $hashedNewPassword = password_hash($newPassword, PASSWORD_DEFAULT);
                    $update = $this->userModel->ubahPassword($userId, $hashedNewPassword);
                    if ($update) {
                        $hasil = [
                            'status' => '1',
                            'message' => 'Password anda berhasil diubah'
                        ];
                    } else {
                        $hasil = [
                            'status' => '0',
                            'message' => 'Gagal mengubah password.'
                        ];
                    }
                }
            }
        }
        return $this->response->setJSON($hasil);
    }
}
