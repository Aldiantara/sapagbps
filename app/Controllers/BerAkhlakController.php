<?php

namespace App\Controllers;

use App\Models\BerAkhlakNilaiModel;
use App\Models\KedisiplinanNilaiModel;

class BerAkhlakController extends BaseController
{
    protected $berAkhlakNilaiModel;
    protected $kedisiplinanNilaiModel;

    public function __construct()
    {
        $this->berAkhlakNilaiModel  = new BerAkhlakNilaiModel();
        $this->kedisiplinanNilaiModel = new KedisiplinanNilaiModel();
    }

    protected $idKategori = 1; // id Kategori Berakhlak
    public function index()
    {
        $data = [
            'title' => 'Data Nilai Kedisiplinan ',
            'idKategori' => $this->idKategori,
            'subkategori' => $this->berAkhlakNilaiModel->getSubKategoriBerAkhalak($this->idKategori),
        ];
        return view('admin/berakhlak', $data);
    }

    public function getPeriode()
    {
        $tahun = $this->kedisiplinanNilaiModel->getTahunPenilaian();
        $bulan = $this->kedisiplinanNilaiModel->getBulanPenilaian();

        return $this->response->setJSON([
            'tahun' => $tahun,
            'bulan' => $bulan
        ]);
    }

    function filterDataBerAkhlak()
    {
        $bulan = $this->request->getPost('bulan');
        $tahun = $this->request->getPost('tahun');

        $data = $this->berAkhlakNilaiModel->getDataByPeriode($bulan, $tahun, $this->idKategori);

        if ($data) {
            $hasil = [
                'status' => '1',
                'pesan' => 'Data ditemukan',
                'data' => $data
            ];
        } else {
            $hasil = [
                'status' => '0',
                'pesan' => 'Data tidak ditemukan',
                'data' => []
            ];
        }

        return $this->response->setJSON($hasil);
    }

    function getPegawaiById()
    {
        $idPegawai = $this->request->getPost('idPegawai');
        $dataPegawai = $this->kedisiplinanNilaiModel->getDataPegawaiById($idPegawai);
        if ($dataPegawai) {
            $hasil = [
                'status' => '1',
                'pesan' => 'Data Pegawai ditemukan',
                'data' => $dataPegawai
            ];
        } else {
            $hasil = [
                'status' => '0',
                'pesan' => 'Data Pegawai tidak ditemukan',
                'data' => null
            ];
        }
        return $this->response->setJSON($hasil);
    }

    function simpanPenilaian()
    {
        $idPegawai = $this->request->getPost('idPegawai');
        $bulan = $this->request->getPost('bulan_penilaian_berakhalak');
        $tahun = $this->request->getPost('tahun_penilaian_berakhalak');
        $nilai = $this->request->getPost('nilai');


        $data = [
            'idPegawai' => $idPegawai,
            'bulan' => $bulan,
            'tahun' => $tahun,
            'nilai' => $nilai
        ];

        $insert = $this->berAkhlakNilaiModel->simpanPenilaianBerakhlak($data, $this->idKategori);

        if ($insert) {
            $hasil = [
                'status' => '1',
                'pesan' => 'Data penilaian BerAkhlak berhasil disimpan',
                'data' => $insert
            ];
        } else {
            $hasil = [
                'status' => '0',
                'pesan' => 'Data penilaian BerAkhlak gagal disimpan',
                'data' => $insert
            ];
        }
        return $this->response->setJSON($hasil);
    }
}
