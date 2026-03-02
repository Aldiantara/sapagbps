<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\LaporanModel;
use App\Models\KedisiplinanNilaiModel;

class LaporanControler extends BaseController
{
    protected $laporanModel;
    protected $kedisiplinanNilaiModel;
    function __construct()
    {
        $this->laporanModel = new LaporanModel;
        $this->kedisiplinanNilaiModel = new KedisiplinanNilaiModel;
    }

    function index()
    {
        return view('admin/laporan');
    }

    function getPeriode()
    {
        $tahunyear = $this->kedisiplinanNilaiModel->getTahunPenilaian();

        if ($tahunyear) {
            $hasil = [
                'status' => '1',
                'pesan' => 'berhasil mendapat data triwulan dan tahun!!',
                'data' => $tahunyear
            ];
        } else {
            $hasil = [
                'status' => '0',
                'pesan' => 'gagal mendapat data tahun!!!',
                'data' => $tahunyear
            ];
        }
        return $this->response->setJSON($hasil);
    }

    public function Preview()
    {
        $jenis     = $this->request->getPost('jenis');
        $tahun     = $this->request->getPost('tahun');
        $triwulan  = $this->request->getPost('triwulan');
        $bulan     = $this->request->getPost('bulan');


        if (!$jenis || !$tahun) {
            return $this->response->setJSON([
                'status' => '0',
                'pesan'  => 'Data tidak lengkap'
            ]);
        }

        $data = $this->laporanModel->getLaporan($jenis, $tahun, $triwulan, $bulan);

        if ($jenis === 'penilaian') {

            return $this->response->setJSON([
                'status' => '1',
                'pesan'  => 'Berhasil mendapatkan data!',
                'data'   => $data
            ]);
        }

        if (!empty($data)) {
            return $this->response->setJSON([
                'status' => 1,
                'pesan'  => 'Berhasil mendapatkan data!',
                'data'   => $data
            ]);
        }

        return $this->response->setJSON([
            'status' => 0,
            'pesan'  => 'Data tidak ditemukan'
        ]);
    }

    // public function cetak()
    // {
    //     $jenis     = $this->request->getPost('jenis');
    //     $tahun     = $this->request->getPost('tahun');
    //     $triwulan  = $this->request->getPost('triwulan');
    //     $bulan     = $this->request->getPost('bulan');

    //     $data = $this->laporanModel
    //         ->getLaporan($jenis, $tahun, $triwulan, $bulan);

    //     $html = view('laporan/pdf', [
    //         'jenis'     => $jenis,
    //         'tahun'     => $tahun,
    //         'triwulan'  => $triwulan,
    //         'data'      => $data
    //     ]);

    //     $dompdf = new Dompdf();
    //     $dompdf->loadHtml($html);
    //     $dompdf->setPaper('A4', 'portrait');
    //     $dompdf->render();
    //     $dompdf->stream("Laporan_$jenis.pdf", ["Attachment" => false]);
    // }
}
