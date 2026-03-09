<?php

namespace App\Controllers;

use App\Models\KedisiplinanNilaiModel;
use LDAP\Result;

class KedisiplinanNilaiController extends BaseController
{
    protected $kedisiplinanNilaiModel;

    public function __construct()
    {
        $this->kedisiplinanNilaiModel = new KedisiplinanNilaiModel();
    }

    // public function index()
    // {
    //     return view('admin/kedisiplinan', [
    //         'title' => 'Data Nilai Kedisiplinan'
    //     ]);
    // }
    protected $idKategori = 2;

    public function index()
    {
        $data = [
            'title' => 'Penilaian Kedisiplinan Pegawai',
            'idKategori' => $this->idKategori,
            'subkategori' => $this->kedisiplinanNilaiModel->getSubKategoriKedisiplinan($this->idKategori),

        ];
        return view('admin/kedisiplinan', $data);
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

    public function filterDataPenilaian()
    {
        $bulan = $this->request->getPost('bulan');
        $tahun = $this->request->getPost('tahun');

        $data = $this->kedisiplinanNilaiModel
            ->getDataByPeriode($bulan, $tahun, $this->idKategori);

        $subkategori = $this->kedisiplinanNilaiModel
            ->getSubKategori($this->idKategori);

        return $this->response->setJSON([
            'status'      => true,
            'data'        => $data,
            'subkategori' => $subkategori
        ]);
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
        $post = $this->request->getPost();
        // dd($post);

        if (
            empty($post['idPegawai']) ||
            empty($post['bulan_penilaian']) ||
            empty($post['tahun_penilaian'])
        ) {
            return $this->response->setJSON([
                'status' => 0,
                'pesan'  => 'Data utama tidak lengkap'
            ]);
        }

        $data = [
            'idPegawai' => (int)$post['idPegawai'],
            'bulan'     => (int)$post['bulan_penilaian'],
            'tahun'     => (int)$post['tahun_penilaian']
        ];

        // AMBIL SEMUA SUBKATEGORI DINAMIS
        $kategori = $this->kedisiplinanNilaiModel->getKategoriKedisiplinan();
        $subs     = $this->kedisiplinanNilaiModel->getSubKategori($kategori['idKategori']);

        foreach ($subs as $sub) {
            $kode = strtoupper($sub['kode']); // KJK, TMGO, dll
            $data[strtolower($kode)] = isset($post[$kode])
                ? (float)$post[$kode]
                : 0;
        }

        // Simpan data menggunakan model
        $result = $this->kedisiplinanNilaiModel->simpanPenilaian($data);

        if ($result) {
            $hasil = [
                'status' => '1',
                'pesan' => 'Data penilaian kedisiplinan berhasil disimpan.',
                'data' => $result
            ];
        } else {
            $hasil = [
                'status' => '0',
                'pesan' => 'Data penilaian kedisiplinan Gagal disimpan.',
                'data' => $result
            ];
        }

        return $this->response->setJSON($hasil);
    }
}
