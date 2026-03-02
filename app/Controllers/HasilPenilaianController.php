<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\HasilPenilaianModel;
use App\Models\RekapBulananModel;
use \DateTime;

use function PHPUnit\Framework\returnSelf;

class HasilPenilaianController extends BaseController
{
    protected $hasilPenilaianModel;
    protected $rekapBulanModel;

    public function __construct()
    {
        $this->hasilPenilaianModel = new HasilPenilaianModel();
        $this->rekapBulanModel = new RekapBulananModel();
    }

    public function index()
    {
        $idUser = session()->get('idUser');
        $data = [
            'title' => 'Rekapan Bulanan',
            'data' => $this->hasilPenilaianModel->getDataPegawaiByIdUser($idUser)
        ];

        return view('admin/hasilPenilaian', $data);
    }

    public function getHasilPenilaianPegawai()
    {
        $tanggal = new DateTime('first day of last month');

        $bulan = $tanggal->format('n');
        $tahun = $tanggal->format('Y');
        $userId = session()->get('idUser');
        if (!$userId) {
            $hasil  = [
                'status' => '0',
                'pesan' => 'Session idUser tidak ditemukan',
                'data' => null
            ];
        } else {
            $getkategori = $this->hasilPenilaianModel->getKategoriPenilaian();
            if ($getkategori) {
                $getSubKategori = $this->hasilPenilaianModel->getSubKategori();
                if ($getSubKategori) {
                    $getPegawaiById = $this->hasilPenilaianModel->getPegawaiById($userId);
                    if ($getPegawaiById) {
                        $idPegawai = $getPegawaiById['idPegawai'];
                        $hasilPenilaian = $this->hasilPenilaianModel->getNilaiPegawai($idPegawai, $bulan, $tahun);
                        if ($hasilPenilaian) {

                            $kategori = [];

                            foreach ($getkategori as $k) {
                                $kategori[$k['idKategori']] = [
                                    'idKategori'   => $k['idKategori'],
                                    'namaKategori' => $k['namaKategori'],
                                    'indikator'    => []
                                ];
                            }
                            foreach ($getSubKategori as $s) {
                                if (isset($kategori[$s['idKategori']])) {
                                    $kategori[$s['idKategori']]['indikator'][] = [
                                        'idSubKategori'   => $s['idSubKategori'],
                                        'namaSubKategori' => $s['namaSubKategori']
                                    ];
                                }
                            }

                            $header = array_values($kategori);

                            $final = [];
                            foreach ($hasilPenilaian as $r) {
                                $id = $r['idPegawai'];
                                if (!isset($final[$id])) {
                                    $final[$id] = [
                                        'idPegawai' => $r['idPegawai'],
                                        'nama'      => $r['namaPegawai'],
                                        'nip'       => $r['nip']
                                    ];
                                }
                                // nilai per subkategori
                                $final[$id]['sub_' . $r['idSubKategori']] = $r['nilaiInput'] ?? 0;
                                // nilai rekap per kategori
                                $final[$id]['rekap_' . $r['idKategori']] = $r['nilaiRekap'] ?? 0;
                            }
                            $hasil  = [
                                'status' => '1',
                                'pesan' => 'Berhasil mendapatkan data penilaian berdasarkan id Pegawai',
                                'bulan' => $bulan,
                                'tahun' => $tahun,
                                'data' => array_values($final),
                                'header' => $header
                            ];
                        } else {
                            $hasil = [
                                'status' => '0',
                                'pesan' => 'Gagal mendapatkan data penilaian berdasarkan id Pegawai',
                                'data' => null
                            ];
                        }
                    } else {
                        $hasil = [
                            'status' => '0',
                            'pesan' => 'Gagal mendapatkan data pegawai berdasarkan id User',
                            'data' => null
                        ];
                    }
                } else {
                    $hasil = [
                        'status' => '0',
                        'pesan' => 'Gagal mendapatkan data sub kategori penilaian',
                        'data' => null
                    ];
                }
            } else {
                $hasil = [
                    'status' => '0',
                    'pesan' => 'Gagal mendapatkan data kategori penilaian',
                    'data' => null
                ];
            }
        }
        return $this->response->setJSON($hasil);
    }

    // public function getHasilPenilaianTriwulan()
    // {
    //     $tanggal = new DateTime('first day of last month');

    //     $bulan = $tanggal->format('n');
    //     $tahun = $tanggal->format('Y');
    //     $userId = session()->get('idUser');
    //     if (!$userId) {
    //         $hasil  = [
    //             'status' => '0',
    //             'pesan' => 'Session idUser tidak ditemukan',
    //             'data' => null
    //         ];
    //     } else {
    //         $getPegawaiById = $this->hasilPenilaianModel->getPegawaiById($userId);
    //         if ($getPegawaiById) {
    //             $idPegawai = $getPegawaiById['idPegawai'];
    //             $hasilPenilaian = $this->hasilPenilaianModel->getHasilPenilaianTriwulan($idPegawai, $bulan, $tahun);
    //             if ($hasilPenilaian) {
    //                 $hasil  = [
    //                     'status' => '1',
    //                     'pesan' => 'Berhasil mendapatkan data penilaian berdasarkan id Pegawai',
    //                     'bulan' => $bulan,
    //                     'tahun' => $tahun,
    //                     'data' => $hasilPenilaian
    //                 ];
    //             } else {
    //                 $hasil = [
    //                     'status' => '0',
    //                     'pesan' => 'Gagal mendapatkan data penilaian berdasarkan id Pegawai',
    //                     'data' => null
    //                 ];
    //             }
    //         } else {
    //             $hasil = [
    //                 'status' => '0',
    //                 'pesan' => 'Gagal mendapatkan data pegawai berdasarkan id User',
    //                 'data' => null
    //             ];
    //         }
    //     }
    //     return json_encode($hasil);
    // }
}
