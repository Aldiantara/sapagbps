<?php

namespace App\Controllers;

use App\Models\AturanSubIndikatorModel;

class AturanSubIndikatorController extends BaseController
{
    protected $aturanSubIndikatorModel;

    public function __construct()
    {
        $this->aturanSubIndikatorModel = new AturanSubIndikatorModel();
    }

    public function index()
    {
        $dataAturan = [
            'title' => 'Data Aturan Penilaian',
            'dataAturan' => $this->aturanSubIndikatorModel->getDataAturan()
        ];
        return view('admin/aturanSubindikator', $dataAturan);
    }

    function getDataSubIndikator()
    {
        $subKategori = $this->aturanSubIndikatorModel->getDataSubIndikator();
        if ($subKategori) {
            $hasil = [
                'status' => '1',
                'pesan' => 'Berhasil Mendapatkan  Data sub kategori !!',
                'data' => $subKategori
            ];
        } else {
            $hasil = [
                'status' => '0',
                'pesan' => 'Gagal Mendapatkan data sub kategori',
                'data' => $subKategori
            ];
        }
        return $this->response->setJSON($hasil);
    }

    function simpanAturan()
    {
        $idAturan = $this->request->getPost('idAturan');
        $subIndikator = $this->request->getPost('subIndikator');
        $aturanPenilaian = $this->request->getPost('aturanPenilaian');
        $nilai = $this->request->getPost('nilai');
        $keterangan = $this->request->getPost('keterangan');

        $data = [
            'idAturan' => $idAturan,
            'subIndikator' => $subIndikator,
            'aturanPenilaian' => $aturanPenilaian,
            'nilai' => $nilai,
            'keterangan' => $keterangan
        ];

        $tambah = $this->aturanSubIndikatorModel->tambahDataAturan($data);

        if ($tambah) {
            $hasil = [
                'status' => '1',
                'pesan' => 'Berhasil Menambah data aturan baru !!',
                'data' => $tambah
            ];
        } else {
            $hasil = [
                'status' => '0',
                'pesan' => 'Gagal Menambah Data Baru',
                'data' => $data
            ];
        }
        return $this->response->setJSON($hasil);
    }

    function hapusDataAturan()
    {
        $idAturan =  $this->request->getPost('idAturan');

        $hapus = $this->aturanSubIndikatorModel->hapusData($idAturan);

        if ($hapus) {
            $hasil = [
                'status' => '1',
                'pesan' => 'Data berhasil dihapus!!',
                'data' => $hapus
            ];
        } else {
            $hasil = [
                'status' => '0',
                'pesan' => 'Gagl untuk menghapus data!!',
                'data' => $hapus
            ];
        }
        return $this->response->setJSON($hasil);
    }

    function editDataAturan()
    {
        $idAturan =  $this->request->getPost('idAturan');

        $dataAturan = $this->aturanSubIndikatorModel->editDataAturan($idAturan);

        if ($dataAturan) {
            $hasil = [
                'status' => '1',
                'pesan' => 'Berhasil Mendapatkan Data aturan !!',
                'data' => $dataAturan
            ];
        } else {
            $hasil = [
                'status' => '0',
                'pesan' => 'Gagal Mendapatkan data aturan',
                'data' => $dataAturan
            ];
        }
        return $this->response->setJSON($hasil);
    }

    function updateDataAturan()
    {
        $idAturan = $this->request->getPost('idAturan2');
        $subIndikator = $this->request->getPost('subIndikator2');
        $aturanPenilaian = $this->request->getPost('aturanPenilaian2');
        $nilai = $this->request->getPost('nilai2');
        $keterangan = $this->request->getPost('keterangan2');

        $data = [
            'idAturan' => $idAturan,
            'subIndikator' => $subIndikator,
            'aturanPenilaian' => $aturanPenilaian,
            'nilai' => $nilai,
            'keterangan' => $keterangan
        ];

        // Update query here (not implemented in the model yet)
        // Assuming there's a method updateDataAturan in the model
        $update = $this->aturanSubIndikatorModel->updateDataAturan($data);

        if ($update) {
            $hasil = [
                'status' => '1',
                'pesan' => 'Berhasil Mengupdate data aturan !!',
                'data' => $update
            ];
        } else {
            $hasil = [
                'status' => '0',
                'pesan' => 'Gagal Mengupdate Data',
                'data' => $data
            ];
        }
        return $this->response->setJSON($hasil);
    }
}
