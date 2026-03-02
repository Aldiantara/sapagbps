<?php

namespace App\Controllers;

use Config\Database;

use App\Controllers\BaseController;

use App\Models\QuarterModel;
use App\Models\YearModel;
use App\Models\DashboarModel;
use \DateTime;


class Home extends BaseController
{
    protected $quarterModel;
    protected $yearModel;
    protected $dashboardModel;

    function __construct()
    {
        $this->quarterModel = new QuarterModel;
        $this->yearModel = new YearModel;
        $this->dashboardModel = new DashboarModel;
    }
    public function index()
    {
        return view('admin/dashboard');
    }

    function getPeriode()
    {
        $triwulan = $this->quarterModel->getTriwulan();
        if ($triwulan) {
            $tahunyear = $this->yearModel->getTahun();
            if ($tahunyear) {
                $hasil = [
                    'status' => '1',
                    'pesan' => 'berhasil mendapat data triwulan dan tahun!!',
                    'data' => [
                        'triwulan' => $triwulan,
                        'tahun' => $tahunyear
                    ]
                ];
            } else {
                $hasil = [
                    'status' => '0',
                    'pesan' => 'gagal mendapat data tahun!!!',
                    'data' => $tahunyear
                ];
            }
        } else {
            $hasil = [
                'status' => '0',
                'pesan' => 'gagal mendapat data triwulan!!',
                'data' => $triwulan
            ];
        }
        return $this->response->setJSON($hasil);
    }

    function getDataEmploye()
    {
        $triwulan = $this->request->getPost('triwulan');
        $tahun    = $this->request->getPost('tahun');

        if (empty($tahun)) {
            return $this->response->setJSON([
                'status' => 0,
                'pesan'  => 'Tahun wajib diisi',
                'data'   => []
            ]);
        }

        // 🔹 Ambil Quarter (boleh kosong)
        $quarter = [];
        if (!empty($triwulan)) {
            $quarter = $this->quarterModel->getEmployeQuarter($triwulan, $tahun);
        }

        // 🔹 Ambil Year (SELALU ambil, tidak peduli quarter ada atau tidak)
        $year = $this->yearModel->getEmployeYear($tahun);

        return $this->response->setJSON([
            'status' => 1,
            'pesan'  => 'Berhasil mendapatkan data',
            'data'   => [
                'quarter' => $quarter ?? [],
                'year'    => $year ?? []
            ]
        ]);
    }


    function getPegawai()
    {
        $jumlah = $this->dashboardModel->getJumlahPegawai();

        if ($jumlah) {
            $hasil = [
                'status' => '1',
                'pesan' => 'Berhasil mendapatkan data jumlah pegawai',
                'data' => ['jumlah' => $jumlah]
            ];
        } else {
            $hasil = [
                'status' => '0',
                'pesan' => 'Gagal mendapatkan data jumlah pegawai',
                'data' => $jumlah
            ];
        }
        return $this->response->setJSON($hasil);
    }

    function getPegawaiByStatus()
    {
        $total = $this->dashboardModel->getJumlahPegawaiByStatus();

        if ($total) {
            $hasil = [
                'status' => '1',
                'pesan' => 'Berhasil mendapatkan data total pegawai aktif/non aktif',
                'data' => ['total' => $total]
            ];
        } else {
            $hasil = [
                'status' => '0',
                'pesan' => 'Gagal mendapatkan data total pegawai aktif/non aktif',
                'data' => $total
            ];
        }
        return $this->response->setJSON($hasil);
    }

    function getProgresPenilaian()
    {
        $tanggal = new DateTime('first day of last month');

        $bulan = $tanggal->format('n');
        $tahun = $tanggal->format('Y');

        $progres = $this->dashboardModel->getProgresByPenilaian($bulan, $tahun);

        if ($progres) {
            $hasil = [
                'status' => '1',
                'pesan' => 'Berhasil mendapatkan data progres  penilaian pegawai',
                'data' => [
                    'bulan'   => $bulan,
                    'tahun'   => $tahun,
                    'progres' => $progres
                ]
            ];
        } else {
            $hasil = [
                'status' => '0',
                'pesan' => 'Gagal mendapatkan data progres penilaian pegawai',
                'data' => $progres
            ];
        }
        return $this->response->setJSON($hasil);
    }
}
