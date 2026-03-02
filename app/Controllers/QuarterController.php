<?php

namespace App\Controllers;

use App\Controllers\BaseController;

use App\Models\QuarterModel;

class QuarterController extends BaseController
{
    protected $quarterModel;

    function __construct()
    {
        $this->quarterModel = new QuarterModel;
    }

    function index()
    {
        return view('admin/employeeOfTheQuarter');
    }

    function getDataQuarter()
    {
        $triwulan = $this->quarterModel->getTriwulan();
        if ($triwulan) {
            $tahun = $this->quarterModel->getTahun();
            if ($tahun) {
                $hasil = [
                    'status' => '1',
                    'pesan' => 'berhasil mendapat data triwulan dan tahun!!',
                    'data' => [
                        'triwulan' => $triwulan,
                        'tahun' => $tahun
                    ]
                ];
            } else {
                $hasil = [
                    'status' => '0',
                    'pesan' => 'gagal mendapat data tahun!!',
                    'data' => $tahun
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

    function getEmployeOfQuarter()
    {
        $triwulan = $this->request->getPost('triwulan');
        $tahun = $this->request->getPost('tahun');
        if (empty($triwulan) || empty($tahun)) {
            return $this->response->setJSON([
                'status' => 0,
                'pesan'  => 'Triwulan dan tahun wajib diisi',
                'data'   => []
            ]);
        }

        $result = $this->quarterModel->getEmployeQuarter($triwulan, $tahun);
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
