<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\IndikatorPenilaianModel;

class IndikatorPenilaianController extends BaseController
{
    protected $indikatorPenilaianModel;
    function __construct()
    {
        $this->indikatorPenilaianModel = new IndikatorPenilaianModel();
    }
    public function index()
    {
        $data = [
            'title' => 'Indikator Penilaian',
            'dataIndikator' => $this->indikatorPenilaianModel->getIndikatorPenilaian()
        ];
        return view('admin/indikatorPenilaian', $data);
    }

    function ubahStatus()
    {
        $id = $this->request->getPost('id');
        $status = $this->request->getPost('status');

        $this->indikatorPenilaianModel->ubahStatus($id, $status);

        return $this->response->setJSON([
            'success' => true,
            'status' => $status
        ]);
    }

    function tambahDataIndikator()
    {
        $kodeIndikator = $this->request->getPost('kodeIndikator');
        $namaIndikator = $this->request->getPost('namaIndikator');
        $status = $this->request->getPost('status');

        $data = [
            'kodeIndikator' => $kodeIndikator,
            'namaIndikator' => $namaIndikator,
            'status' => $status
        ];

        $tambah = $this->indikatorPenilaianModel->tambahData($data);
        if ($tambah) {
            $hasil = [
                'status' => '1',
                'pesan' => 'Berhasil Menambah Data Baru !!',
                'data' => $tambah
            ];
        } else {
            $hasil = [
                'status' => '0',
                'pesan' => 'Gagal Untuk Menambah Data Baru !!',
                'data' => $tambah
            ];
        }
        return $this->response->setJSON($hasil);
    }

    function hapusDataIndikator()
    {
        $idKategori = $this->request->getPost('idKategori');

        $hapusDataIndikator = $this->indikatorPenilaianModel->hapusIndikator($idKategori);

        if ($hapusDataIndikator) {
            $hasil = [
                'status' => '1',
                'pesan' => 'Data Berhasil Dihapus!!',
                'data' => $hapusDataIndikator
            ];
        } else {
            $hasil = [
                'status' => '0',
                'pesan' => 'Gagal Untuk Menghapus Data',
                'data' => $hapusDataIndikator
            ];
        }
        return $this->response->setJSON($hasil);
    }

    function getDataIndikator()
    {
        $idKategori = $this->request->getPost('idKategori2');

        $dataIndikator = $this->indikatorPenilaianModel->getIndikatorById($idKategori);

        if ($dataIndikator) {
            $hasil = [
                'status' => '1',
                'pesan' => 'Data ditemukan',
                'data' => $dataIndikator
            ];
        } else {
            $hasil = [
                'status' => '0',
                'pesan' => 'Data tidak ditemukan',
                'data' => $dataIndikator
            ];
        }
        return $this->response->setJSON($hasil);
    }

    function updateDataIndikator()
    {
        $idKategori = $this->request->getPost('idKategori2');
        $kodeIndikator = $this->request->getPost('kodeIndikator2');
        $namaIndikator = $this->request->getPost('namaIndikator2');
        $status = $this->request->getPost('status2');

        // Prepare data array
        $data = [
            'kodeIndikator' => $kodeIndikator,
            'namaIndikator' => $namaIndikator,
            'status' => $status
        ];

        $update = $this->indikatorPenilaianModel->updateIndikator($idKategori, $data);

        if ($update) {
            $hasil = [
                'status' => '1',
                'pesan' => 'Berhasil Mengupdate Data !!',
                'data' => $update
            ];
        } else {
            $hasil = [
                'status' => '0',
                'pesan' => 'Gagal Untuk Mengupdate Data !!',
                'data' => $update
            ];
        }
        return $this->response->setJSON($hasil);
    }
}
