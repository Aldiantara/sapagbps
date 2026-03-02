<?php

namespace App\Controllers;

use App\Controllers\BaseController;

use App\Models\YearModel;

class YearController extends BaseController
{
    protected $yearModel;

    function __construct()
    {
        $this->yearModel = new YearModel;
    }

    function index()
    {
        return view('admin/EmployeeOfTheYear');
    }

    function getPeriode()
    {
        $tahun = $this->yearModel->getTahun();
        if ($tahun) {
            $hasil = [
                'status' => '1',
                'pesan' => 'berhasil mendapat data tahunan!!',
                'data' => $tahun,
                'data' => $tahun

            ];
        } else {
            $hasil = [
                'status' => '0',
                'pesan' => 'gagal mendapat data tahunan!!',
                'data' => $tahun
            ];
        }
        return $this->response->setJSON($hasil);
    }

    function getEmployeOfYear()
    {
        $tahun = $this->request->getPost('tahun');

        if (empty($tahun)) {
            return $this->response->setJSON([
                'status' => 0,
                'pesan'  => 'Tahun wajib diisi',
                'data'   => []
            ]);
        }

        $result = $this->yearModel->getEmployeYear($tahun);
        if ($result) {
            $hasil = [
                'status' => '1',
                'pesan' => 'Berhasil mendapatkan data',
                'data' => $result
            ];
        } else {
            $hasil = [
                'status' => '0',
                'pesan' => 'gagal mendapatkan data',
                'data' => $result
            ];
        }
        return $this->response->setJSON($hasil);
    }
}
