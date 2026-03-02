<?php

namespace App\Controllers;

use App\Controllers\BaseController;

use App\Models\PegawaiModel;

class DataPegawai extends BaseController
{
    protected $pegawaiModel;

    function __construct()
    {
        $this->pegawaiModel = new PegawaiModel();
    }

    public function index()
    {
        $pegawai = [
            'title' => 'Data Pegawai',
            'pegawai' => $this->pegawaiModel->getDataPegawai()
        ];
        return view('admin/pegawai', $pegawai);
    }

    function ubahStatus()
    {
        $id = $this->request->getPost('id');
        $status = $this->request->getPost('status');

        $this->pegawaiModel->ubahStatus($id, $status);

        return $this->response->setJSON([
            'success' => true,
            'status' => $status
        ]);
    }

    public function getDataJabatan()
    {
        $getJabatan = $this->pegawaiModel->getNamaJabatan();

        if ($getJabatan) {
            $hasil = [
                'status' => '1',
                'pesan' => 'Berhasil Mendapatkan  Data jabatan !!',
                'data' => $getJabatan
            ];
        } else {
            $hasil = [
                'status' => '0',
                'pesan' => 'Gagal Mendapatkan data jabatan',
                'data' => $getJabatan
            ];
        }
        return $this->response->setJSON($hasil);
    }

    public function tambahDataPegawai()
    {
        $gambar = $this->request->getFile('sampul');
        if ($gambar && $gambar->isValid()) {
            $sampul = $gambar->getRandomName();
            $gambar->move('gambar', $sampul);
        } else {
            $sampul = null;
        }

        $nip = $this->request->getPost('nip');
        $namaPegawai = $this->request->getPost('namaPegawai');
        $Jabatan = $this->request->getPost('Jabatan');
        $golongan = $this->request->getPost('golongan');
        $fungsional = $this->request->getPost('fungsional');
        $status = $this->request->getPost('status');

        $data = [
            'nip' => $nip,
            'namaPegawai' => $namaPegawai,
            'sampul' => $sampul,
            'Jabatan' => $Jabatan,
            'golongan' => $golongan,
            'fungsional' => $fungsional,
            'status' => $status
        ];

        $insert = $this->pegawaiModel->isertDataPegawai($data);

        if ($insert) {
            $hasil = [
                'status' => '1',
                'pesan' => 'Berhasil Tambah Data Pegawai !!',
                'data' => $insert
            ];
        } else {
            $hasil = [
                'status' => '0',
                'pesan' => 'Gagal Menambah data Pegawai !!',
                'data' => $insert
            ];
        }
        return $this->response->setJSON($hasil);
    }

    function hapusDataPegawai()
    {
        $idPegawai = $this->request->getPost('idPegawai');

        $getData = $this->pegawaiModel->ambilDataPegawai($idPegawai);
        if ($getData) {
            if (!empty($getData['sampul'])) {
                $filename = basename($getData['sampul']);
                $path = FCPATH . 'gambar/' . $filename;

                if (file_exists($path)) {
                    unlink($path);
                }
            }
            $deleteData = $this->pegawaiModel->deleteDataPegawai($idPegawai);

            if ($deleteData) {
                $hasil = [
                    'status' => '1',
                    'pesan' => 'Data Telah Berhasil Dihapus',
                    'data' => $deleteData
                ];
            } else {
                $hasil = [
                    'status' => '0',
                    'pesan' => 'Gagal Untuk Menghapus Data',
                    'data' => $deleteData
                ];
            }
        } else {
            $hasil = [
                'status' => '0',
                'pesan' => 'Data Pegawai Tidak Ditemukan'
            ];
        }
        return $this->response->setJSON($hasil);
    }

    function getDataPegawai()
    {
        $idPegawai = $this->request->getPost('idPegawai2');

        $getData = $this->pegawaiModel->ambilDataPegawai($idPegawai);

        if ($getData) {
            $hasil = [
                'status' => '1',
                'pesan' => 'Berhasil mendapatkan data pegawai !!',
                'data' => $getData
            ];
        } else {
            $hasil = [
                'status' => '0',
                'pesan' => 'Gagal mendapatkan data pegawai',
                'data' => $getData
            ];
        }
        return $this->response->setJSON($hasil);
    }

    function updateDataPegawai()
    {
        // $idPegawai = $this->request->getPost('idPegawai');

        $idPegawai = $this->request->getPost('idPegawai2');
        // var_dump($idPegawai);
        // die;
        // var_dump($idPegawai);
        // die;
        $nip = $this->request->getPost('nip2');
        $namaPegawai = $this->request->getPost('namaPegawai2');
        $Jabatan = $this->request->getPost('Jabatan2');
        $golongan = $this->request->getPost('golongan2');
        $fungsional = $this->request->getPost('fungsional2');
        $status = $this->request->getPost('status2');

        // Cek apakah ada file gambar yang diunggah
        $gambar = $this->request->getFile('sampul2');
        if ($gambar && $gambar->isValid() && !$gambar->hasMoved()) {
            $namaBaru = $gambar->getRandomName();
            $gambar->move('gambar', $namaBaru);
            $sampul = $namaBaru;
        } else {
            $sampul = $this->request->getPost('sampul_lama');
        }

        $data = [
            'idPegawai' => $idPegawai,
            'nip' => $nip,
            'namaPegawai' => $namaPegawai,
            'sampul' => $sampul,
            'Jabatan' => $Jabatan,
            'golongan' => $golongan,
            'fungsional' => $fungsional,
            'status' => $status
        ];

        $update = $this->pegawaiModel->updatePegawai($data);

        if ($update) {
            $hasil = [
                'status' => '1',
                'pesan' => 'Berhasil Update Data Pegawai !!',
                'data' => $update
            ];
        } else {
            $hasil = [
                'status' => '0',
                'pesan' => 'Gagal Update data Pegawai !!',
                'data' => $update
            ];
        }
        return $this->response->setJSON($hasil);
    }
}
