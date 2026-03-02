<?php

namespace App\Controllers;

use App\Models\OutputKegiatanNilaiModel;
use App\Models\KedisiplinanNilaiModel;

class OutPutKegiatanNilaiController extends BaseController
{
    protected $outputKegiatanNilaiModel;
    protected $kedisiplinanNilaiModel;

    public function __construct()
    {
        $this->outputKegiatanNilaiModel = new OutputKegiatanNilaiModel();
        $this->kedisiplinanNilaiModel = new KedisiplinanNilaiModel();
    }

    // public function index()
    // {
    //     // $data = [
    //     //     'title' => 'Data Nilai Kedisiplinan ',
    //     //     // 'data' => $this->kedisiplinanNilaiModel->getDataKedisiplinanNilai(),
    //     // ];
    //     return view('admin/outputkegiatan');
    // }
    protected $idKategori = 4;

    public function index()
    {
        $data = [
            'title' => 'Penilaian Output Kegiatan',
            'idKategori' => $this->idKategori,
            'subkategori' => $this->outputKegiatanNilaiModel->getSubKategoriOutputKegiatan(),
        ];
        return view('admin/outputkegiatan', $data);
    }

    function getPeriode()
    {
        $tahun = $this->kedisiplinanNilaiModel->getTahunPenilaian();
        $bulan = $this->kedisiplinanNilaiModel->getBulanPenilaian();

        return $this->response->setJSON([
            'tahun' => $tahun,
            'bulan' => $bulan
        ]);
    }

    function filterDataOutputKegiatan()
    {
        $bulan = $this->request->getPost('bulan');
        $tahun = $this->request->getPost('tahun');

        $data = $this->outputKegiatanNilaiModel->getDataByPeriode($bulan, $tahun, $this->idKategori);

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

    function simpanPenilaianOutputKegiatan()
    {
        $idPegawai = $this->request->getPost('idPegawai');
        $bulan = $this->request->getPost('bulan_penilaian');
        $tahun = $this->request->getPost('tahun_penilaian');
        $nilai = $this->request->getPost('nilai');

        // $kualitas = (float)$this->request->getPost('kualitas');
        // $ketepatanWaktu = (float)$this->request->getPost('ketepatanWaktu');
        // $kuantitas = (float)$this->request->getPost('kuantitas');

        $data = [
            'idPegawai' => $idPegawai,
            'bulan' => $bulan,
            'tahun' => $tahun,
            'nilai' => $nilai
            // 'kls' => $kualitas,
            // 'ktw' => $ketepatanWaktu,
            // 'ktn' => $kuantitas
        ];

        $insert = $this->outputKegiatanNilaiModel->simpanPenilaianOutputKegiatan($data);

        if ($insert) {
            $hasil = [
                'status' => '1',
                'pesan' => 'Data penilaian output kegiatan berhasil disimpan',
                'data' => $insert
            ];
        } else {
            $hasil = [
                'status' => '0',
                'pesan' => 'Data penilaian output kegiatan gagal disimpan',
                'data' => $insert
            ];
        }
        return $this->response->setJSON($hasil);
    }
}
