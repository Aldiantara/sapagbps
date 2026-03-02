<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\SubIndikatorModel;


class SubIndikatorController extends BaseController
{
    protected $subIndikatorModel;
    function __construct()
    {
        $this->subIndikatorModel = new SubIndikatorModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Sub Indikator Penilaian',
            'subIndikator' => $this->subIndikatorModel->getDataSubIndikator()
        ];
        return view('admin/subindikator', $data);
    }

    function ubahStatus()
    {
        $id = $this->request->getPost('id');
        $status = $this->request->getPost('status');

        $this->subIndikatorModel->ubahStatus($id, $status);

        return $this->response->setJSON([
            'success' => true,
            'status' => $status
        ]);
    }

    function getDataKategori()
    {
        $kategori = $this->subIndikatorModel->getDataKategori();

        if ($kategori) {
            $hasil = [
                'status' => '1',
                'pesan' => 'Berhasil Mendapatkan  Data kategori !!',
                'data' => $kategori
            ];
        } else {
            $hasil = [
                'status' => '0',
                'pesan' => 'Gagal Mendapatkan data kategori',
                'data' => $kategori
            ];
        }
        return $this->response->setJSON($hasil);
    }

    function tambahDataSubIndikator()
    {
        $indikator = $this->request->getPost('indikator');
        $kodeSubIndikator = $this->request->getPost('kodeSubIndikator');
        $namaSubIndikator = $this->request->getPost('namaSubIndikator');
        $status = $this->request->getPost('status');

        $data = [
            'indikator' => $indikator,
            'kode_sub_indikator' => $kodeSubIndikator,
            'nama_sub_indikator' => $namaSubIndikator,
            'status' => $status
        ];
        $tambahData = $this->subIndikatorModel->tambahDataSubIndikator($data);
        if ($tambahData) {
            $hasil = [
                'status' => '1',
                'pesan' => 'Berhasil Menambahkan Data Sub Indikator !!',
                'data' => $tambahData
            ];
        } else {
            $hasil = [
                'status' => '0',
                'pesan' => 'Gagal Menambahkan Data Sub Indikator !!',
            ];
        }
        return $this->response->setJSON($hasil);
    }

    function hapusDataSubIndikator()
    {
        $idSubKategori = $this->request->getPost('idSubKategori');

        $hapusData = $this->subIndikatorModel->hapusDataSubIndikator($idSubKategori);

        if ($hapusData) {
            $hasil = [
                'status' => '1',
                'pesan' => 'Berhasil Menghapus Data Sub Indikator !!',
                'data' => $hapusData
            ];
        } else {
            $hasil = [
                'status' => '0',
                'pesan' => 'Gagal Menghapus Data Sub Indikator !!',
                'data' => $hapusData
            ];
        }
        return $this->response->setJSON($hasil);
    }

    function getDataSubIndikator()
    {
        $idSubKategori = $this->request->getPost('idSubKategori');

        $data = $this->subIndikatorModel->getDataSubIndikatorById($idSubKategori);
        if ($data) {
            $hasil = [
                'status' => '1',
                'pesan' => 'Berhasil Mendapatkan Data Sub Indikator !!',
                'data' => $data
            ];
        } else {
            $hasil = [
                'status' => '0',
                'pesan' => 'Gagal Mendapatkan Data Sub Indikator !!',
                'data' => null
            ];
        }
        return $this->response->setJSON($hasil);
    }

    function updateDataSubIndikator()
    {
        $idSubKategori = $this->request->getPost('idSubKategori2');
        $indikator = $this->request->getPost('indikator2');
        $kodeSubIndikator = $this->request->getPost('kodeSubIndikator2');
        $namaSubIndikator = $this->request->getPost('namaSubIndikator2');
        $status = $this->request->getPost('status2');

        $data = [
            'indikator' => $indikator,
            'kodeSubIndikator' => $kodeSubIndikator,
            'namaSubIndikator' => $namaSubIndikator,
            'status' => $status
        ];

        $updateData = $this->subIndikatorModel->updateDataSubIndikator($idSubKategori, $data);

        if ($updateData) {
            $hasil = [
                'status' => '1',
                'pesan' => 'Berhasil Mengupdate Data Sub Indikator !!',
                'data' => $updateData
            ];
        } else {
            $hasil = [
                'status' => '0',
                'pesan' => 'Gagal Mengupdate Data Sub Indikator !!',
                'data' => $updateData
            ];
        }
        return $this->response->setJSON($hasil);
    }
}
