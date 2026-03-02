<?php

use App\Controllers\DataPegawai;
use CodeIgniter\Router\RouteCollection;

// namespace Config;

/**
 * @var RouteCollection $routes
 */


$routes->get('/', 'LoginController::index');


$routes->group('Login', function ($routes) {
    $routes->get('/', 'LoginController::index');
    $routes->match(['get', 'post'], 'login', 'LoginController::Login');
});

$routes->get('logout', 'LoginController::logout', ['filter' => 'auth']);

$routes->group('dashboard', ['filter' => 'auth'], function ($routes) { //semua role
    $routes->get('/', 'Home::index');
    $routes->match(['get', 'post'], 'getperiode', 'Home::getPeriode');
    $routes->match(['get', 'post'], 'getdataemploye', 'Home::getDataEmploye');
    $routes->match(['get', 'post'], 'getpegawai', 'Home::getPegawai');
    $routes->match(['get', 'post'], 'getpegawaibystatus', 'Home::getPegawaiByStatus');
    $routes->match(['get', 'post'], 'getprogrespenilaian', 'Home::getProgresPenilaian');
});
$routes->group('hasilPenilaian', ['filter' => 'auth'], function ($routes) { //semua role
    $routes->get('/', 'HasilPenilaianController::index');
    $routes->match(['get', 'post'], 'gethasilpenilaianpegawai', 'HasilPenilaianController::getHasilPenilaianPegawai');
});

//Route Halaman menu pegawai.
$routes->group('datapegawai', ['filter' => ['auth', 'role:admin']], function ($routes) {  // role admin
    $routes->get('/', 'DataPegawai::index');
    $routes->match(['get', 'post'], 'ubahstatus', 'DataPegawai::ubahStatus');
    $routes->match(['get', 'post'], 'getdataJabatan', 'DataPegawai::getDataJabatan');
    $routes->match(['get', 'post'], 'tambahdataPegawai', 'DataPegawai::tambahDataPegawai');
    $routes->match(['get', 'post'], 'hapusdatapegawai', 'DataPegawai::hapusDataPegawai');
    $routes->match(['get', 'post'], 'getdatapegawai', 'DataPegawai::getDataPegawai');
    $routes->match(['get', 'post'], 'updatedataPegawai', 'DataPegawai::updateDataPegawai');
});

//Route halaman menu Jabatan
$routes->group('jabatan', ['filter' => ['auth', 'role:admin']], function ($routes) { //role admin
    $routes->get('/', 'JabatanController::index');
    $routes->match(['get', 'post'], 'ubahStatus', 'JabatanController::ubahStatus');
    $routes->match(['get', 'post'], 'tambahJabatan', 'JabatanController::tambahJabatan');
    $routes->match(['get', 'post'], 'hapusDataJabatan', 'JabatanController::hapusDataJabatan');
    $routes->match(['get', 'post'], 'editData', 'JabatanController::editData');
    $routes->match(['get', 'post'], 'updatedata', 'JabatanController::updateData');
});

//Route halaman menu indikator penilaian
$routes->group('indikatorpenilaian', ['filter' => ['auth', 'role:admin']], function ($routes) {  //role admin
    $routes->get('/', 'IndikatorPenilaianController::index');
    $routes->match(['get', 'post'], 'ubahstatus', 'IndikatorPenilaianController::ubahStatus');
    $routes->match(['get', 'post'], 'tambahdataindikator', 'IndikatorPenilaianController::tambahDataIndikator');
    $routes->match(['get', 'post'], 'hapusdataindikator', 'IndikatorPenilaianController::hapusDataIndikator');
    $routes->match(['get', 'post'], 'getdataindikator', 'IndikatorPenilaianController::getDataIndikator');
    $routes->match(['get', 'post'], 'updatedataindikator', 'IndikatorPenilaianController::updateDataIndikator');
});

//Route halaman menu sub indikator penilaian
$routes->group('subindikator', ['filter' => ['auth', 'role:admin']], function ($routers) { // role admin
    $routers->get('/', 'SubIndikatorController::index');
    $routers->match(['get', 'post'], 'ubahstatus', 'SubIndikatorController::ubahStatus');
    $routers->match(['get', 'post'], 'getdataKategori', 'SubIndikatorController::getDataKategori');
    $routers->match(['get', 'post'], 'tambahdatasubIndikator', 'SubIndikatorController::tambahDataSubIndikator');
    $routers->match(['get', 'post'], 'hapusdatasubindikator', 'SubIndikatorController::hapusDataSubIndikator');
    $routers->match(['get', 'post'], 'getdatasubindikator', 'SubIndikatorController::getDataSubIndikator');
    $routers->match(['get', 'post'], 'updatedatasubindikator', 'SubIndikatorController::updateDataSubIndikator');
});

//Route halaman menu Aturan SubIndikator
$routes->group('aturansubindikator', ['filter' => ['auth', 'role:admin']], function ($routers) { //role admin
    $routers->get('/', 'AturanSubIndikatorController::index');
    $routers->match(['get', 'post'], 'getdatasubindikator', 'AturanSubIndikatorController::getDataSubIndikator');
    $routers->match(['get', 'post'], 'simpanaturan', 'AturanSubIndikatorController::simpanAturan');
    $routers->match(['get', 'post'], 'hapusdataaturan', 'AturanSubIndikatorController::hapusDataAturan');
    $routers->match(['get', 'post'], 'editdataaturan', 'AturanSubIndikatorController::editDataAturan');
    $routers->match(['get', 'post'], 'updatedataaturan', 'AturanSubIndikatorController::updateDataAturan');
});

//Route halaman menu Manajemen User
$routes->group('manajemenuser', ['filter' => ['auth', 'role:admin']], function ($routers) {  //role admin
    $routers->get('/', 'ManajemenUserController::index');
    $routers->match(['get', 'post'], 'ubahstatus', 'ManajemenUserController::ubahStatus');
    $routers->match(['get', 'post'], 'getpegawai', 'ManajemenUserController::getPegawai');
    $routers->match(['get', 'post'], 'tambahuser', 'ManajemenUserController::tambahUser');
    $routers->match(['get', 'post'], 'hapusdatauser', 'ManajemenUserController::hapusDataUser');
    $routers->match(['get', 'post'], 'editdataUser', 'ManajemenUserController::editDataUser');
    $routers->match(['get', 'post'], 'updateuserdata', 'ManajemenUserController::updateUserData');
});

// route halaman menu penilaian kedisiplinan
$routes->group('kedisiplinannilai', ['filter' => ['auth', 'role:admin, pimpinan']], function ($routers) {  //role admin
    $routers->get('/', 'KedisiplinanNilaiController::index');
    $routers->match(['get', 'post'], 'getpegawaibyid', 'KedisiplinanNilaiController::getPegawaiById');
    $routers->match(['get', 'post'], 'getperiode', 'KedisiplinanNilaiController::getPeriode');
    $routers->match(['get', 'post'], 'filterdatapenilaian', 'KedisiplinanNilaiController::filterDataPenilaian');
    $routers->match(['get', 'post'], 'simpanpenilaian', 'KedisiplinanNilaiController::simpanPenilaian');
});


// route halaman menu penilaian output kegiatan
$routes->group('outputkegiatan', ['filter' => ['auth', 'role:admin,pimpinan']], function ($routers) {  //role admin dan pimpinan
    $routers->get('/', 'OutPutKegiatanNilaiController::index');
    $routers->match(['get', 'post'], 'getperiode', 'OutPutKegiatanNilaiController::getPeriode');
    $routers->match(['get', 'post'], 'filterdataoutputkegiatan', 'OutPutKegiatanNilaiController::filterDataOutputKegiatan');
    $routers->match(['get', 'post'], 'getpegawaibyid', 'OutPutKegiatanNilaiController::getPegawaiById');
    $routers->match(['get', 'post'], 'simpanpenilaianoutputkegiatan', 'OutPutKegiatanNilaiController::simpanPenilaianOutputKegiatan');
});

// route halaman menu penilaian BerAkhlak
$routes->group('berakhlak', ['filter' => ['auth', 'role:admin, pimpinan']], function ($routers) { //role  pimpinan
    $routers->get('/', 'BerAkhlakController::index');
    $routers->match(['get', 'post'], 'getperiode', 'BerAkhlakController::getPeriode');
    $routers->match(['get', 'post'], 'filterdataberakhlak', 'BerAkhlakController::filterDataBerAkhlak');
    $routers->match(['get', 'post'], 'getpegawaibyid', 'BerAkhlakController::getPegawaiById');
    $routers->match(['get', 'post'], 'simpanPenilaian', 'BerAkhlakController::simpanPenilaian');
});

$routes->group('rekapbulanan', ['filter' => ['auth', 'role:admin,pimpinan']], function ($routers) { // role admin
    $routers->get('/', 'RekapBulananController::index');
    $routers->match(['get', 'post'], 'getperiode', 'RekapBulananController::getPeriode');
    $routers->match(['get', 'post'], 'getdatapenilaian', 'RekapBulananController::getDataPenilaian');
});

$routes->group('rekaptriwulan', ['filter' => ['auth', 'role:pimpinan']], function ($routers) { //role pimpinan
    $routers->get('/', 'RekapTriwulanController::index');
    $routers->match(['get', 'post'], 'getperiode', 'RekapTriwulanController::getPeriode');
    $routers->match(['get', 'post'], 'getrekaptriwulan', 'RekapTriwulanController::getRekapTriwulan');
    $routers->match(['get', 'post'], 'tetapkanquaeter', 'RekapTriwulanController::tetapkanQuaeter');
    $routers->match(['get', 'post'], 'batalquarter', 'RekapTriwulanController::batalQuarter');
});

$routes->group('rekaptahunan', ['filter' => ['auth', 'role:pimpinan']], function ($routers) { //role pimpinan
    $routers->get('/', 'RekapTahunanController::index');
    $routers->match(['get', 'post'], 'getperiode', 'RekapTahunanController::getPeriode');
    $routers->match(['get', 'post'], 'getrekapbulanan', 'RekapTahunanController::getRekapBulanan');
    $routers->match(['get', 'post'], 'tetapkanquaeter', 'RekapTahunanController::tetapkanQuaeter');
    $routers->match(['get', 'post'], 'batalquarter', 'RekapTahunanController::batalQuarter');
});

$routes->group('employeeOfTheQuarter', ['filter' => 'auth'], function ($routers) { //semua role
    $routers->get('/', 'QuarterController::index');
    $routers->match(['get', 'post'], 'getdataquarter', 'QuarterController::getDataQuarter');
    $routers->match(['get', 'post'], 'getemployeofquarter', 'QuarterController::getEmployeOfQuarter');
});
$routes->group('EmployeeOfTheYear', ['filter' => 'auth'], function ($routers) { //semua role
    $routers->get('/', 'YearController::index');
    $routers->match(['get', 'post'], 'getperiode', 'YearController::getPeriode');
    $routers->match(['get', 'post'], 'getemployeofyear', 'YearController::getEmployeOfYear');
});

$routes->group('laporan', ['filter' => ['auth', 'role:admin,pimpinan']], function ($routers) { // role admin
    $routers->get('/', 'LaporanControler::index');
    $routers->match(['get', 'post'], 'preview', 'LaporanControler::Preview');
    $routers->match(['get', 'post'], 'getperiode', 'LaporanControler::getPeriode');
    // $routers->match(['get', 'post'], 'getdatapenilaian', 'RekapBulananController::getDataPenilaian');
});

$routes->group('ubahPassword', ['filter' => ['auth']], function ($routers) { // semua role 
    $routers->match(['get', 'post'], 'update', 'UbahPasswordController::updatePassword');
});
