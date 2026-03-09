<?= $this->extend('admin/tamplate'); ?>
<?= $this->section('content'); ?>
<div class="row" style="background-color: #f1f5f9;">
    <!-- filter bulan dan tahun penilaian kedisiplinan -->
    <div class="col-md-12" id="filter-bulan-tahun-rekapan" style="background-color: #f1f5f9; border-radius:5px">
        <div class="card" style="margin-top: 20px;">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold text-dark">Triwulan</label>
                        <select id="triwulan" name="triwulan" class="form-control fw-semibold"></select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold text-dark">Tahun</label>
                        <select id="tahun" name="tahun" class="form-control fw-semibold"></select>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- end filter bulan dan tahun penilaian kedisiplinan -->

    <!-- Employee of the Quarter -->
    <div class="col-12">
        <h3 style=" font-family: Oswald; text-align:center; font-weight: 600; letter-spacing: 1px; font-size: 20px;  background-color: #3b82f6; color: #ffffffff; padding: 6px 12px; border-radius: 5px; margin: 4px auto; width: fit-content;">
            Employee of the Quarter
        </h3>
        <br>
        <div class="employee-wrapper">
            <div class="employee-grid">
                <div class="pc-component">
                    <div class="card mb-3" style="border: 3px solid #d4af37;">
                        <h5 style="font-family: Oswald; font-weight:600; background: #3b82f6; color:#fff; padding:3px 6px; border-radius:8px; text-align:center">
                            Terbaik Triwulan
                        </h5>
                        <div id="allPegawai"></div>
                    </div>
                </div>
                <div class="pc-component">
                    <div class="card mb-3" style="border: 3px solid #d4af37;">
                        <h5 style="font-family: Oswald; font-weight:600; background: #3b82f6; color:#fff; padding:3px 6px; border-radius:8px; text-align:center">
                            Ahli Pertama
                        </h5>
                        <div id="ahliPertama"></div>
                    </div>
                </div>
                <div class="pc-component" style="align-items: center;">
                    <div class="card mb-3" style="border: 3px solid #d4af37;">
                        <h5 style="font-family: Oswald; font-weight:600; background: #3b82f6; color:#fff; padding:3px 6px; border-radius:8px; text-align:center">
                            Terampil / PPPK
                        </h5>
                        <div id="terampil"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- tutup Employee of the Quarter -->
    <hr>
    <!-- Employee of the Year -->
    <div class="col-12 mt-4">
        <!-- <h3 style=" font-family: Oswald; text-align:center; font-weight: 500; letter-spacing: 1px; font-size: 18px; background-color: #0c0c0cff; color: #ffffffff; padding: 12px 18px; border-radius: 5px; margin-bottom: 3px; margin-top: 3px;">
            Employee of the Year
        </h3> -->
        <h3 style=" font-family: Oswald; text-align:center; font-weight: 600; letter-spacing: 1px; font-size: 20px;  background-color: #3b82f6; color: #ffffffff; padding: 6px 12px; border-radius: 5px; margin: 4px auto; width: fit-content;">
            Employee of the Year
        </h3>
        <br>
        <div class="employee-wrapper employee-year-wrapper">
            <div class="employee-grid employee-year-grid">
                <div class="pc-component">
                    <div class="card mb-3" style="border: 3px solid #d4af37;">
                        <div id="employeYear"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- tutup Employee of the Year -->
    <hr>
    <!-- card -->
    <div class="row g-3 justify-content-center">
        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
            <div class="card card-pegawai">
                <div class="card-header-custom">
                    <h5>Jumlah Pegawai</h5>
                </div>
                <div class="card-body py-2">
                    <div id="chartJumlahPegawai"></div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
            <div class="card card-pegawai">
                <div class="card-header-custom">
                    <h5>Pegawai Aktif & Non Aktif</h5>
                </div>
                <div class="card-body py-2">
                    <div id="chartAktif-nonAktif"></div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
            <div class="card card-pegawai">
                <div class="card-header-custom">
                    <h5>Progres Penilaian</h5>
                </div>
                <div class="card-body">
                    <div id="chartProgres"></div>
                </div>
            </div>
        </div>
    </div>
    <!-- card -->
</div>

<!-- style css -->
<style>
    /* ===============================
    GLOBAL
=================================*/
    body {
        background: #f1f5f9;
        font-family: 'Inter', sans-serif;
    }

    .section-title {
        font-family: 'Oswald', sans-serif;
        font-weight: 600;
        letter-spacing: 1px;
        font-size: 22px;
        background: linear-gradient(135deg, #2563eb, #1e40af);
        color: #fff;
        padding: 8px 20px;
        border-radius: 50px;
        margin: 20px auto;
        width: fit-content;
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
    }

    /* ===============================
    EMPLOYEE CARD
    =================================*/
    /* ===============================
    EMPLOYEE GRID FIX FULL HEIGHT
    =================================*/
    .employee-grid {
        display: grid;
        gap: 25px;
    }

    @media (min-width: 768px) {
        .employee-grid {
            grid-template-columns: repeat(3, 1fr);
        }
    }

    /* BIKIN SEMUA KOLOM SAMA TINGGI */
    .pc-component {
        display: flex;
    }

    .pc-component .card {
        display: flex;
        flex-direction: column;
        width: 100%;
        border-radius: 18px;
        background: #ffffff;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
        transition: 0.3s ease;
    }

    /* Hover tetap smooth */
    .pc-component .card:hover {
        transform: translateY(-6px);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.12);
    }

    /* FOTO FIX HEIGHT */
    .card-img-top {
        height: 240px;
        object-fit: cover;
        object-position: top;
        background: #f8fafc;
    }

    /* BODY FLEXIBLE */
    .pc-component .card-body {
        flex: 1;
        /* ISI PENUH */
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        padding: 18px;
    }

    /* NAMA */
    .nama-pegawai {
        font-weight: 600;
        font-size: 15px;
        text-align: center;
        background: linear-gradient(135deg, #facc15, #f59e0b);
        color: #78350f;
        padding: 6px;
        border-radius: 20px;
        margin-bottom: 10px;
    }

    /* TEXT FULL TAPI TIDAK KEPOTONG */
    .card-text {
        font-size: 13px;
        text-align: center;
        color: #475569;
        line-height: 1.6;
        word-break: break-word;
    }

    /* ===============================
    EMPLOYEE OF THE YEAR
=================================*/
    .employee-year-grid {
        display: flex;
        justify-content: center;
    }


    .year-image-wrapper {
        position: relative;
        overflow: hidden;
    }

    /* Wrapper gambar (yang ada position:relative itu) */
    .employee-year-grid .card>div:first-child {
        overflow: hidden;
    }

    /* Gambar */
    .employee-year-grid .card-img-top {
        width: 100%;
        height: 260px;
        object-fit: contain;
        display: block;
    }

    /* ===============================
    EMPLOYEE OF THE Quarter
    =================================*/
    /* HILANGKAN SPACE DI CARD QUARTER */
    .pc-component .card {
        padding: 0;
        overflow: hidden;
    }

    /* Header nempel */
    .pc-component .card h5 {
        margin: 0;
        border-radius: 0;
    }

    /* Pastikan img tidak ada gap */
    .card-img-top {
        display: block;
        /* penting biar gak ada inline gap */
        margin: 0;
    }

    /* Pastikan body juga rapi */
    .pc-component .card-body {
        margin: 0;
    }

    /* ===============================
    STAT CARD (CHART)
=================================*/
    .card-pegawai {
        border: none;
        border-radius: 20px;
        overflow: hidden;
        background: #ffffff;
        box-shadow: 0 10px 30px rgba(30, 58, 138, 0.08);
        transition: 0.3s ease;
    }

    .card-pegawai:hover {
        transform: translateY(-4px);
        box-shadow: 0 15px 35px rgba(30, 58, 138, 0.15);
    }

    .card-header-custom {
        background: linear-gradient(135deg, #2563eb, #1e40af);
        padding: 10px;
    }

    .card-header-custom h5 {
        margin: 0;
        font-family: 'Oswald', sans-serif;
        font-size: 14px;
        color: #fff;
        letter-spacing: .5px;
    }

    .card-pegawai .card-body {
        padding: 20px;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    /* ===============================
    MOBILE
=================================*/
    @media (max-width: 576px) {
        .employee-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
        }

        .card-img-top {
            height: 180px;
        }

        .employee-year-grid .card {
            max-width: 220px;
        }

        .section-title {
            font-size: 18px;
        }
    }


    .card-header-custom {
        background: #3b82f6;
        text-align: center;
        padding: 8px 10px;
        border-radius: 5px;
    }

    .card-header-custom h5 {
        margin: 0;
        font-weight: 600;
        font-family: 'Oswald', sans-serif;
        font-size: 14px;
        color: #ffffff;
        letter-spacing: .5px;
    }

    .card-pegawai .card-body {
        padding: 6px 10px;
        border-radius: 12px;
        box-shadow: 0 10px 25px rgba(30, 58, 138, 0.12);
        border: none;
    }

    /* Bikin semua kolom jadi flex */
    .row.g-3>[class*='col-'] {
        display: flex;
    }

    /* Card isi penuh kolom */
    .card-pegawai {
        flex: 1;
        display: flex;
        flex-direction: column;
    }

    /* Body fleksibel */
    .card-pegawai .card-body {
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: center;
    }


    /* HP */
    @media (max-width: 576px) {
        .card-pegawai {
            max-width: 260px;
            margin: auto;
        }

        .card-pegawai .card-body {
            padding: 6px 8px;
            min-height: 120px;
            /* HILANGIN ruang kosong */
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .card-header-custom h5 {
            font-size: 13px;
            line-height: 1;
        }

        #chartJumlahPegawai,
        #chartAktif,
        #chartProgres {
            max-width: 140px;
            margin: auto;
        }

    }
</style>
<!-- style css -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script type="text/javaScript">
    //card jumlah pegawai
    $(document).ready(function () {
        $.ajax({
            url: "<?= base_url('dashboard/getpegawai') ?>",
            type: "POST",
            dataType: "JSON",
            success: function(res) {
                // console.log(res);

                if (res.status != '1') return;

                let total = Number(res.data.jumlah);

                if (isNaN(total)) {
                    console.error('Jumlah pegawai bukan angka');
                    return;
                }

                var options = {
                    chart: {
                        type: 'radialBar',
                        height: 220
                    },
                    series: [100],
                    labels: ['Jmlh Pegawai'],
                    plotOptions: {
                        radialBar: {
                            hollow: {
                                size: '40%'
                            },
                            dataLabels: {
                                name: {
                                    fontSize: '11px',
                                    fontWeight: 600,
                                    color: '#6c757d',
                                    offsetY: -2
                                },
                                value: {
                                    fontSize: '14px',
                                    fontWeight: 700,
                                    color: '#0d6efd',
                                    offsetY: -2,
                                    formatter: function () {
                                        return total + ' Orang';
                                    }
                                }
                            }
                        }
                    }
                };
                var chart = new ApexCharts(
                    document.querySelector("#chartJumlahPegawai"),
                    options
                );

                chart.render();
            },
            error: function(xhr, status, error) {
                console.log('ERROR:', xhr.responseText);
            }
        });
    });
    //card jumlah pegawai

    //card jumlah pegawai aktif/nonaktif
    $(document).ready(function(){
        $.ajax({
            url: "<?= base_url('dashboard/getpegawaibystatus') ?>",
            type: "POST",
            dataType: "JSON",
            success:function(res){
                // console.log(res);
                if (res.status != '1') return;

                let aktif = Number(res.data.total.jumlah_aktif);
                let nonaktif = Number(res.data.total.jumlah_nonaktif);

                if (isNaN(aktif) || isNaN(nonaktif)) {
                console.error('Data pegawai bukan angka');
                return;
                }

                var options = {
                    chart: {
                        type: 'pie',
                        height: 230
                    },
                    series: [aktif, nonaktif],
                    labels: ['Pegawai Aktif', 'Pegawai Non Aktif'],
                    legend: {
                        position: 'bottom'
                    },
                    dataLabels: {
                        name:{
                            fontSize: '11px',
                            fontWeight: 600,
                            color: '#6c757d',
                            offsetY: -2
                        },
                        value: {
                            fontSize: '14px',
                            fontWeight: 700,
                            color: '#0d6efd',
                            offsetY: -2,
                            formatter: function (val, opts) {
                                return opts.w.globals.series[opts.seriesIndex];
                            }
                        }
                    }
                };

                var chart = new ApexCharts(
                    document.querySelector("#chartAktif-nonAktif"),
                    options
                );

                chart.render();
            },
            error: function(xhr, status, error) {
                console.log('ERROR:', xhr.responseText);
            }
        })
    })
    //card jumlah pegawai aktif/nonaktif
    
    //card Progres penilaian
    function progresPenilaian(){

        $.ajax({
            url: "<?= base_url('dashboard/getprogrespenilaian') ?>",
            type: "POST",
            dataType: "JSON",
            success: function(res) {
                // console.log(res);
                if (res.status != '1') return;

                let dinilai = Number(res.data.progres.sudah_dinilai);
                let belumDinilai = Number(res.data.progres.belum_dinilai);

                let bulan = res.data.bulan;
                let tahun = res.data.tahun;

                const namaBulan = [
                    "Januari","Februari","Maret","April","Mei","Juni",
                    "Juli","Agustus","September","Oktober","November","Desember"
                ];

                let labelBulan = namaBulan[bulan - 1] + " " + tahun;

                var options = {
                    chart: {
                        type: 'pie',
                        height: 250
                    },
                    title: {
                        text:labelBulan,
                        align: 'center',
                        style: {
                            fontSize: '14px'
                        }
                    },
                    series: [dinilai, belumDinilai],
                    labels: ['Pegawai Sudah Dinilai ', 'Pegawai Belum Dinilai '],
                    legend: {
                        position: 'bottom'
                    }
                };

                if (window.chartProgres && typeof window.chartProgres.destroy === "function") {
                    window.chartProgres.destroy();
                }

                window.chartProgres = new ApexCharts(
                    document.querySelector("#chartProgres"),
                    options
                );

                window.chartProgres.render();
            },
            error: function(xhr, status, error) {
                console.log('ERROR:', xhr.responseText);
            }
        });

    }
    // function progresPenilaian(){
    //     // let triwulan = $('#triwulan').val();
    //     // let tahun = $('#tahun').val();

    //     if (!triwulan || !tahun) {
    //         Swal.fire('Oops', 'Pilih triwulan dan tahun dulu!', 'warning');
    //         return;
    //     }

    //     $.ajax({
    //         url: "<?= base_url('dashboard/getprogrespenilaian') ?>",
    //         type: "POST",
    //         dataType: "JSON",
    //         success: function(res) {
    //             // console.log(res);
    //             if (res.status != '1') return;

    //             let kategori = [];
    //             let sudah = [];
    //             let belum = [];

    //             res.data.progres.forEach(item => {
    //                 kategori.push(item.kode);
    //                 sudah.push(Number(item.sudah_dinilai));
    //                 belum.push(Number(item.belum_dinilai));
    //             });

    //             if (sudah.some(isNaN) || belum.some(isNaN)) {
    //                 console.error('Data pegawai bukan angka');
    //                 return;
    //             }

    //             var options = {
    //                 chart: {
    //                     type: 'bar',
    //                     height: 195,
    //                     stacked: false,
    //                 },
    //                 plotOptions: {
    //                     bar: {
    //                         horizontal: false,
    //                         position: 'start'
                            
    //                     }
    //                 },
    //                 series: [
    //                     {
    //                         name: 'Sudah Dinilai',
    //                         data: sudah
    //                     },
    //                     {
    //                         name: 'Belum Dinilai',
    //                         data: belum
    //                     }
    //                 ],
    //                 xaxis: {
    //                     categories: kategori
    //                 },
    //                 legend: {
    //                     position: 'bottom'
    //                 },
    //                 dataLabels: {
    //                     enabled: true,
    //                     formatter: function (val, opts) {
    //                         let total = opts.w.globals.stackedSeriesTotals[opts.dataPointIndex];

    //                         if (!total || total === 0) return '0%';

    //                         let persen = Math.round((val / total) * 10);
    //                         return persen + '%';
    //                     }
    //                 }
    //             };  
    //             var chart = new ApexCharts(
    //                 document.querySelector("#chartProgres"),
    //                 options
    //             );
    //             chart.render();
    //         },
    //         error: function(xhr, status, error) {
    //             console.log('ERROR:', xhr.responseText);
    //         }
    //     });

    // }
    //card Progres penilaian

    $(document).ready(function() {
        loadPeriode();
    });

    function getPeriodeAktif() {
        const today = new Date();
        const bulan = today.getMonth() + 1;
        const tahun = today.getFullYear();

        let periode = {
            tahun: tahun,
            triwulan: 1
        };

        if (bulan <= 3) {
            periode.tahun = tahun - 1;
            periode.triwulan = 4;
        } else if (bulan <= 6) {
            periode.triwulan = 1;
        } else if (bulan <= 9) {
            periode.triwulan = 2;
        } else {
            periode.triwulan = 3;
        }

        return periode;
    }
    function renderTriwulan(selectedTriwulan) {
        return `
            <option value="">-- Pilih Triwulan --</option>
            <option value="1" ${selectedTriwulan == 1 ? 'selected' : ''}>Triwulan I (Jan–Mar)</option>
            <option value="2" ${selectedTriwulan == 2 ? 'selected' : ''}>Triwulan II (Apr–Jun)</option>
            <option value="3" ${selectedTriwulan == 3 ? 'selected' : ''}>Triwulan III (Jul–Sep)</option>
            <option value="4" ${selectedTriwulan == 4 ? 'selected' : ''}>Triwulan IV (Okt–Des)</option>
        `;
    }
    function renderTahun(listTahun, selectedTahun) {
        let html = '<option value="">-- Pilih Tahun --</option>';
        let tahunAda = false;

        listTahun.forEach(t => {
            if (parseInt(t.tahun) === selectedTahun) tahunAda = true;

            html += `
                <option value="${t.tahun}" ${parseInt(t.tahun) === selectedTahun ? 'selected' : ''}>
                    ${t.tahun}
                </option>
            `;
        });

        if (!tahunAda) {
            html += `<option value="${selectedTahun}" selected>${selectedTahun}</option>`;
        }

        return html;
    }

    function loadPeriode() {
        $.ajax({
            url: "<?= base_url('dashboard/getperiode') ?>",
            type: "POST",
            dataType: "JSON",
            success: function(res) {

                if (res.status !== '1') {
                    Swal.fire('Oops', res.pesan, 'warning');
                    return;
                }

                const periodeAktif = getPeriodeAktif();

                $('#triwulan').html(
                    renderTriwulan(periodeAktif.triwulan)
                );

                $('#tahun').html(
                    renderTahun(res.data.tahun, periodeAktif.tahun)
                );

                $('#triwulan, #tahun')
                    .off('change')
                    .on('change', function () {
                        loadDataEmploye();
                    });
                loadDataEmploye();
                progresPenilaian();
            }
        });
    }

    function loadDataEmploye() {
        let triwulan = $('#triwulan').val();
        let tahun = $('#tahun').val();

        if (!triwulan || !tahun) {
            Swal.fire('Oops', 'Pilih triwulan dan tahun dulu!', 'warning');
            return;
        }
        $.ajax({
            url: "<?= base_url('dashboard/getdataemploye') ?>",
            type: "POST",
            dataType: "JSON",
            data: {
                triwulan: triwulan,
                tahun: tahun
            },
            success: function(res) {
                // console.log(res.data);

                let allHTML = '';
                let ahliHTML = '';
                let terampilHTML = '';
                let yearHTML = '';

                if (!res.data) {
                    showEmptyQuarter();
                    showEmptyYear();
                    return;
                }

                //cek quarter
                if (!res.data.quarter || res.data.quarter.length === 0) {
                    showEmptyQuarter();
                } else {
                    renderTriwulan(res.data.quarter);
                }

                //cek year
                if (!res.data.year || res.data.year.length === 0) {
                    showEmptyYear();
                } else {
                    renderTahun(res.data.year);
                }

                // ===== QUARTER =====
                if (Array.isArray(res.data.quarter) && res.data.quarter.length > 0) {

                    res.data.quarter.forEach(row => {
                        const card = `
                            <img class="img-fluid card-img-top" src="<?= base_url('gambar/') ?>${row.sampul}" style="border-radius: 12px 12px 0 0;">
                            <div class="card-body">
                                <h5 class="card-title nama-pegawai">${row.namaPegawai}</h5>
                                <p class="card-text text-justify"> Pegawai
                                    ${
                                        row.kategori == 'all' 
                                        ? '' 
                                        : row.kategori == 'ahli' 
                                            ? 'Ahli Pertama' 
                                            : 'Terampil'
                                    }
                                    Terbaik Triwulan ${row.triwulan} Tahun ${row.tahun}
                                </p>
                            </div>
                        `;

                        if (row.kategori == 'all') {
                            allHTML += card;
                        }
                        else if (row.kategori == 'ahli') {
                            ahliHTML += card;
                        }
                        else if (row.kategori == 'terampil') {
                            terampilHTML += card;
                        }
                    });

                    $('#allPegawai').html(allHTML || '<p class="text-muted">Tidak ada data</p>');
                    $('#ahliPertama').html(ahliHTML || '<p class="text-muted">Tidak ada data</p>');
                    $('#terampil').html(terampilHTML || '<p class="text-muted">Tidak ada data</p>');

                } else {
                    showEmptyQuarter();
                }


                // ===== YEAR =====
                if (Array.isArray(res.data.year) && res.data.year.length > 0) {

                    res.data.year.forEach(row => {
                        const card = `
                            <div class="year-image-wrapper">
                                <span style="
                                    position:absolute;
                                    top:10px;
                                    left:10px;
                                    background:#d4af37;
                                    color:#fff;
                                    padding:4px 10px;
                                    font-size:11px;
                                    font-weight:600;
                                    box-shadow:0 3px 6px rgba(0,0,0,0.2);
                                ">
                                    ⭐ BEST
                                </span>
                                <img class="img-fluid card-img-top" src="<?= base_url('gambar/') ?>${row.sampul}">
                            </div>
                            <div class="card-body">
                                <h5 class="card-title nama-pegawai">${row.namaPegawai}</h5>
                                <p class="card-text text-justify">
                                    Pegawai Terbaik Triwulan ${row.triwulan} Tahun ${row.tahun}
                                </p>
                            </div>
                            `;
                        yearHTML += card;
                    });

                    $('#employeYear').html(yearHTML);

                } else {
                    showEmptyYear();
                }
            }
        });
    }
    function showEmptyQuarter() {
        const msg = '<p class="text-muted">Belum ada Employee Of The Quarter periode ini</p>';
        $('#allPegawai').html(msg);
        $('#ahliPertama').html(msg);
        $('#terampil').html(msg);
    }

    function showEmptyYear() {
        const msg = '<p class="text-muted">Belum ada Employee Of The Year periode ini</p>';
        $('#employeYear').html(msg);
    }

</script>
<?= $this->endSection(); ?>