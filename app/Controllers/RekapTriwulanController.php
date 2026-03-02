<?php

namespace App\Controllers;

use App\Controllers\BaseController;

use App\Models\RekapTriwulanModel;

class RekapTriwulanController extends BaseController
{
    protected $rekapTriwulanModel;

    function __construct()
    {
        $this->rekapTriwulanModel = new RekapTriwulanModel();
    }

    function index()
    {
        return view('admin/rekapTriwulan');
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

    public function getRekapTriwulan()
    {
        $triwulan = $this->request->getPost('triwulan');
        $tahun    = $this->request->getPost('tahun');
        $kelompokJabatan = $this->request->getPost('kelompokJabatan');

        if (empty($triwulan) || empty($tahun)) {
            return $this->response->setJSON([
                'status' => 0,
                'pesan'  => 'Triwulan, tahun, wajib diisi',
                'data'   => []
            ]);
        }

        $data = $this->rekapTriwulanModel->getRekapTriwulan($triwulan, $tahun, $kelompokJabatan);

        return $this->response->setJSON([
            'status' => !empty($data) ? 1 : 0,
            'pesan'  => !empty($data)
                ? 'Berhasil mendapatkan data'
                : 'Data rekap triwulan tidak ditemukan',
            'data'   => $data ?? []
        ]);
    }

    // public function tetapkanQuaeter()
    // {
    //     $idPegawai = $this->request->getPost('idPegawai');
    //     $triwulan  = $this->request->getPost('triwulan');
    //     $tahun     = $this->request->getPost('tahun');

    //     if (!$idPegawai || !$triwulan || !$tahun) {
    //         return $this->response->setJSON([
    //             'status' => 0,
    //             'pesan'  => 'Data tidak lengkap'
    //         ]);
    //     }

    //     $idUser = session()->get('idUser');
    //     $role   = session()->get('role');

    //     if (!in_array($role, ['admin', 'pimpinan'])) {
    //         return $this->response->setJSON([
    //             'status' => 0,
    //             'pesan'  => 'Anda tidak punya hak menetapkan EOQ'
    //         ]);
    //     }

    //     $hasil = $this->rekapTriwulanModel
    //         ->simpanQuarter($idPegawai, $triwulan, $tahun, $idUser, $role);

    //     return $this->response->setJSON($hasil);
    // }
    public function tetapkanQuaeter()
    {
        $idPegawai = $this->request->getPost('idPegawai');
        $triwulan  = $this->request->getPost('triwulan');
        $tahun     = $this->request->getPost('tahun');
        $kategori  = $this->request->getPost('kategori'); // 🔥 TAMBAH INI

        if (!$idPegawai || !$triwulan || !$tahun || !$kategori) {
            return $this->response->setJSON([
                'status' => 0,
                'pesan'  => 'Data tidak lengkap'
            ]);
        }

        $role = session()->get('role');

        if (!in_array($role, ['admin', 'pimpinan'])) {
            return $this->response->setJSON([
                'status' => 0,
                'pesan'  => 'Anda tidak punya hak menetapkan EOQ'
            ]);
        }

        $hasil = $this->rekapTriwulanModel
            ->simpanQuarter($idPegawai, $triwulan, $tahun, $kategori, $role);

        return $this->response->setJSON($hasil);
    }

    public function batalQuarter()
    {
        $idPegawai = $this->request->getPost('idPegawai');
        $triwulan  = $this->request->getPost('triwulan');
        $tahun     = $this->request->getPost('tahun');
        $kategori  = $this->request->getPost('kategori');

        if (!$idPegawai || !$triwulan || !$tahun || !$kategori) {
            return $this->response->setJSON([
                'status' => 0,
                'pesan'  => 'Data tidak lengkap'
            ]);
        }

        $hasil = $this->rekapTriwulanModel
            ->batalQuarter($idPegawai, $triwulan, $tahun, $kategori);

        return $this->response->setJSON($hasil);
    }
}
