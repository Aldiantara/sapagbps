<?php

namespace App\Controllers;

use App\Controllers\BaseController;

use App\Models\RekapBulananModel;

class RekapBulananController extends BaseController
{

    protected $rekapBulanModel;
    function __construct()
    {
        $this->rekapBulanModel = new RekapBulananModel();
    }

    function index()
    {
        $data = [
            'title' => 'Rekapan Bulanan',
            'data' => $this->rekapBulanModel->getKategori()
        ];
        return view('admin/rekapBulanan', $data);
    }

    function getPeriode()
    {
        $tahun = $this->rekapBulanModel->getTahunPenilaian();
        $bulan = $this->rekapBulanModel->getBulanPenilaian();

        return $this->response->setJSON([
            'tahun' => $tahun,
            'bulan' => $bulan
        ]);
    }

    function getDataPenilaian()
    {
        $bulan = $this->request->getPost('bulan');
        $tahun = $this->request->getPost('tahun');

        $data = [
            'bulan' => $bulan,
            'tahun' => $tahun
        ];

        // 🔹 DATA REKAP BULANAN
        $getData = $this->rekapBulanModel->getPenilaianBulanan($data);

        // 🔹 AMBIL KATEGORI LANGSUNG DARI MASTER
        $kategori = $this->rekapBulanModel->getKategori();
        // contoh return: [{idKategori, namaKategori}]

        return $this->response->setJSON([
            'status'   => $getData ? 1 : 0,
            'pesan'    => $getData ? 'Berhasil' : 'Gagal',
            'kategori' => $kategori,
            'data'     => $getData
        ]);
    }
}
