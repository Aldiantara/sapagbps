<?php

namespace App\Controllers;

use App\Controllers\BaseController;

use App\Models\RekapTahunanModel;
use App\Models\RekapTriwulanModel;

class RekapTahunanController extends BaseController
{
    protected $rekapTahunanModel;
    protected $rekapTriwulanModel;

    function __construct()
    {
        $this->rekapTahunanModel = new RekapTahunanModel();
        $this->rekapTriwulanModel = new RekapTriwulanModel();
    }

    function index()
    {
        return view('admin/rekapTahunan');
    }

    function getPeriode()
    {
        $tahun = $this->rekapTriwulanModel->getTahunRekap();

        if ($tahun) {
            $hasil = [
                'status' => '1',
                'pesan' => 'berhasil mendapatkan  data tahunan',
                'data' => $tahun
            ];
        } else {
            $hasil = [
                'status' => '0',
                'pesan' => 'gagal mendapatkan data',
                'data' => $tahun
            ];
        }
        return $this->response->setJSON($hasil);
    }

    function getRekapBulanan()
    {
        $tahun = $this->request->getPost('tahun');

        $getData = $this->rekapTahunanModel->getRekapTahunan($tahun);

        if ($getData) {
            $hasil = [
                'status' => '1',
                'pesan' => 'berhasil mendapatkan data bulanan',
                'data' => $getData
            ];
        } else {
            $hasil = [
                'status' => '0',
                'pesan' => 'gagal medapatkan data bulanan',
                'data' => $getData
            ];
        }
        return $this->response->setJSON($hasil);
    }

    function tetapkanQuaeter()
    {
        $idPegawai = $this->request->getPost('idPegawai');
        $tahun     = $this->request->getPost('tahun');

        if (!$idPegawai || !$tahun) {
            return $this->response->setJSON([
                'status' => 0,
                'pesan'  => 'Data tidak lengkap'
            ]);
        }
        $idUser = session()->get('idUser');
        $role   = session()->get('role');

        if (!in_array($role, ['admin', 'pimpinan'])) {
            return $this->response->setJSON([
                'status' => 0,
                'pesan'  => 'Anda tidak punya hak menetapkan EOQ'
            ]);
        }

        $hasil = $this->rekapTahunanModel
            ->simpanQuarter($idPegawai, $tahun, $idUser, $role);

        return $this->response->setJSON($hasil);
    }

    function batalQuarter()
    {
        $idPegawai = $this->request->getPost('idPegawai');
        $tahun = $this->request->getPost('tahun');

        $hasil = $this->rekapTahunanModel
            ->batalQuarter($idPegawai, $tahun);

        return $this->response->setJSON($hasil);
    }
}
