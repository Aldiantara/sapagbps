<?php

namespace App\Controllers;

use App\Models\JabatanModel;

class JabatanController extends BaseController
{
    protected $jabatanModel;

    public function __construct()
    {
        $this->jabatanModel = new JabatanModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Data Jabatan',
            'data' => $this->jabatanModel->getDataJabatan(),
        ];
        return view('admin/jabatan', $data);
    }

    public function ubahStatus()
    {
        $id = $this->request->getPost('id');
        $status = $this->request->getPost('status');

        $this->jabatanModel->ubahStatus($id, $status);

        return $this->response->setJSON([
            'success' => true,
            'status' => $status
        ]);
    }

    //tambah data jabatan
    public function tambahJabatan()
    {
        $namaJabatan = $this->request->getPost('namaJabatan');
        $status = $this->request->getPost('status');

        $data = [
            'namaJabatan' => $namaJabatan,
            'status'    => $status
        ];
        $tambah = $this->jabatanModel->tambahJabatan($data);
        if ($tambah) {
            $hasil = [
                'status' => '1',
                'pesan' => 'Data Jabatan Berhasil Ditambah',
                'data' => $tambah
            ];
        } else {
            $hasil = [
                'status' => '0',
                'pesan' => 'Gagal Tambah Data Jabatan!!',
                'data' => $tambah
            ];
        }
        echo json_encode($hasil);
    }
    //tutup fungsi tambah data jabatan

    //fungsi hapus data jabatan
    public function hapusDataJabatan()
    {
        $idJabatan = $this->request->getPost('idJabatan');

        $delete = $this->jabatanModel->hapusData($idJabatan);

        if ($delete) {
            $hasil = [
                'status' => '1',
                'pesan' => 'Data jabatan berhasil dihapus !!',
                'data' => $delete
            ];
        } else {
            $hasil = [
                'status' => '0',
                'pesan' => 'Gagal untuk menghapus data ini !!',
                'data' => $delete
            ];
        }
        echo json_encode($hasil);
    }

    // fungsi edit jabatan
    public function editData()
    {
        $idJabatan = $this->request->getPost('idJabatan');

        $editData = $this->jabatanModel->editDataJabatan($idJabatan);

        if ($editData) {
            $hasil = [
                'status' => true,
                'pesan' => 'Data Jabatan Ditampilkan!!',
                'data'  => $editData
            ];
        } else {
            $hasil = [
                'status' => false,
                'pesan' => 'Data Jabatan Gagal Tampil!!',
                'data' => $editData
            ];
        }
        return $this->response->setJSON($hasil);
    }

    // fungsi update jabatan 
    public function updateData()
    {
        $idJabatan = $this->request->getPost('idJabatan');
        $namaJabatan = $this->request->getPost('namaJabatan');
        $status = $this->request->getPost('status');

        $data = [
            'namaJabatan' => $namaJabatan,
            'status' => $status
        ];

        $update = $this->jabatanModel->updateDataJabatan($idJabatan, $data);
        if ($update) {
            $hasil = [
                'status' => '1',
                'pesan' => 'Data Berhasil Diubah !!',
                'data' => $update
            ];
        } else {
            $hasil = [
                'status' => '0',
                'pesan' => 'Gagal Untuk Merubah Data !!',
                'data' => $update
            ];
        }

        return $this->response->setJSON($hasil);
    }
}
