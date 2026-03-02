<?= $this->extend('admin/tamplate'); ?>
<?= $this->section('content'); ?>
<div class="row" style="background-color: #f1f5f9;">
    <!-- filter bulan dan tahun penilaian kedisiplinan -->
    <div class="col-md-12" id="filter-bulan-tahun-rekapan" style="background-color: #f1f5f9; border-radius:5px">
        <div class="card" style="margin-top: 20px;">
            <div class="card-body">
                <div class="row align-items-end g-2">
                    <div class="col-md-3">
                        <label class="form-label fw-semibold text-dark">Tahun</label>
                        <select id="tahun" name="tahun" class="form-control fw-semibold"></select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Jenis Laporan</label>
                        <select id="jenisLaporan" name="jenisLaporan" class="form-control">
                            <option value="" selected>-- Pilih Laporan --</option>
                            <option value="penilaian">Laporan Penilaian CKP</option>
                            <option value="rekap_bulanan">Rekap Bulanan</option>
                            <option value="rekap_triwulan">Rekap Triwulan</option>
                            <option value="rekap_tahunan">Rekap Tahunan</option>
                            <option value="eoq">Employee Of Quarter</option>
                            <option value="eoy">Employee Of Year</option>
                        </select>
                    </div>
                    <div class="col-md-3 d-none" id="wrapBulan">
                        <label class="form-label fw-semibold">Bulan</label>
                        <select id="bulan" name="bulan" class="form-control">
                            <option value="" selected>-Pilih Bulan-</option>
                            <option value="1">Januari</option>
                            <option value="2">Februari</option>
                            <option value="3">Maret</option>
                            <option value="4">April</option>
                            <option value="5">Mei</option>
                            <option value="6">Juni</option>
                            <option value="7">Juli</option>
                            <option value="8">Agustus</option>
                            <option value="9">September</option>
                            <option value="10">Oktober</option>
                            <option value="11">November</option>
                            <option value="12">Desember</option>
                        </select>
                    </div>
                    <div class="col-md-3 d-none" id="wrapTriwulan">
                        <label class="form-label fw-semibold">Triwulan</label>
                        <select id="triwulan" name="triwulan" class="form-control">
                            <option value="" selected>-Pilih Triwulan-</option>
                            <option value="1">Triwulan I</option>
                            <option value="2">Triwulan II</option>
                            <option value="3">Triwulan III</option>
                            <option value="4">Triwulan IV</option>
                        </select>
                    </div>
                </div>
                <br>
                <div class="row align-items-end g-2">
                    <div class="col-6 col-md-4 d-flex align-items-end mt-2 mt-md-0">
                        <button type="button" class="btn btn-primary w-100 fw-semibold d-flex align-items-center justify-content-center h-100 py-2"
                            onclick="preview()">
                            <i class="ti ti-search me-1"></i> Preview
                        </button>
                    </div>
                    <div class="col-6 col-md-4 d-flex align-items-end gap-2 mt-2 mt-md-0">
                        <button type="button" id="downloadPenilaianPDF" class="btn btn-primary btn-sm d-flex align-items-center justify-content-center py-2"
                            onclick="downloadPenilaianPDF()" title="Download PDF">
                            <i class="ti ti-printer me-1"></i> PDF
                        </button>
                        <button type="button"
                            id="btnDownloadPDF"
                            class="btn btn-secondary btn-sm d-none d-flex align-items-center justify-content-center py-2"
                            title="Download PDF (Landscape)">
                            <i class="ti ti-printer me-1"></i> PDF
                        </button>
                        <button type="button"
                            id="downloadEoqEoy"
                            onclick="downloadEoqEoy()"
                            class="btn btn-secondary btn-sm d-none d-flex align-items-center justify-content-center py-2"
                            title="Download PDF">
                            <i class="ti ti-printer me-1"></i> PDF
                        </button>
                    </div>

                </div>
            </div>
        </div>
    </div>
    <!-- end filter bulan dan tahun penilaian kedisiplinan -->
    <div id="hasilPreview"></div>
</div>
<!-- css -->
<style>
    .btn-action {
        height: 39px;
        width: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
    }

    .btn-print i {
        font-size: 18px;
    }

    /* #hasilPreview table {
        width: 100%;
        table-layout: auto;
        word-break: break-word;
        font-size: 12px;
    }

    #hasilPreview th,
    #hasilPreview td {
        padding: 4px 6px;
        text-align: center;
    } */
</style>
<!-- css -->

<!-- js -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.6.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.28/jspdf.plugin.autotable.min.js"></script>

<script type="text/javaScript">
    $(document).ready(function() {
        loadPeriode();
    });

    function loadPeriode() {
        $.ajax({
            url: "<?= base_url('laporan/getperiode') ?>",
            type: "POST",
            dataType: "JSON",
            success: function(res) {

                if (res.status != '1') {
                    Swal.fire('Oops', res.pesan, 'warning');
                    return;
                }

                const tahunSekarang = new Date().getFullYear();

                // TAHUN
                let optTahun = '<option value="">-- Pilih Tahun --</option>';
                let tahunAda = false;

                res.data.forEach(t => {
                    if (t.tahun == tahunSekarang) tahunAda = true;

                    optTahun += `
                        <option value="${t.tahun}" ${t.tahun == tahunSekarang ? 'selected' : ''}>
                            Tahun ${t.tahun}
                        </option>
                    `;
                });

                if (!tahunAda) {
                    optTahun += `<option value="${tahunSekarang}" selected> ${tahunSekarang}</option>`;
                }

                $('#tahun').html(optTahun);

                // loadDataYear();
            }
        });
    }

    $('#jenisLaporan').on('change', function () {

        const jenis = $(this).val();

        // reset semua
        $('#wrapTriwulan').addClass('d-none');
        $('#wrapBulan').addClass('d-none');

        $('#triwulan').val('');
        $('#bulan').val('');

        if (jenis === 'penilaian' || jenis === 'rekap_bulanan') {
            $('#wrapBulan').removeClass('d-none');
        } 
        else if (jenis === 'rekap_triwulan' || jenis === 'eoq') {
            $('#wrapTriwulan').removeClass('d-none');
        }
    });

    // function preview(){
    //     let tahun = $('#tahun').val();
    //     let jenis  = $('#jenisLaporan').val();
    //     let triwulan = $('#triwulan').val();
    //     let bulan = $('#bulan').val();

    //     if (!tahun || !jenis) {
    //         Swal.fire('Oops', 'Tahun dan jenis laporan wajib dipilih!', 'warning');
    //         return false;
    //     }

    //     if ((jenis === 'penilaian' || jenis === 'rekap_bulanan') && !bulan) {
    //         Swal.fire('Oops', 'Silahkan pilih bulan dulu !', 'warning');
    //         return false;
    //     }

    //     if ((jenis === 'rekap_triwulan' || jenis === 'eoq') && !triwulan) {
    //         Swal.fire('Oops', 'Silahkan Pilih triwulan dulu!', 'warning');
    //         return false;
    //     }

    //     $.ajax({
    //         url: "<?= base_url('laporan/preview') ?>",
    //         type: "POST",
    //         dataType: "JSON",
    //         data: {
    //             tahun : tahun,
    //             jenis : jenis,
    //             triwulan : triwulan,
    //             bulan : bulan
    //         },
    //         success:function(data){
    //             // console.log(data.data); debug data

    //             if (data.status == '1') {
    //                 let html = '';

    //                 if (jenis == 'penilaian') {
    //                     html = renderPenilaian(data.data);
    //                 }
    //                 else if(jenis == 'rekap_bulanan'){
    //                     html = renderRekapBulanan(data.data);
    //                 }
    //                 else if(jenis == 'rekap_triwulan'){
    //                     html = renderRekapTriwulan(data.data);
    //                 }
    //                 else if(jenis == 'rekap_tahunan'){
    //                     html = renderRekapTahunan(data.data);
    //                 }
    //                 else if(jenis == 'eoq'){
    //                     html = renderRekapeoq(data.data);
    //                 }
    //                 else if(jenis == 'eoy'){
    //                     html = renderRekapeoy(data.data);
    //                 }

    //                 $('#hasilPreview').html(html);
                    
    //             }else{
    //                 $('#hasilPreview').html(`
    //                     <div class="alert alert-warning">
    //                         ${data.pesan}
    //                     </div>
    //                 `);
    //             }
    //         },
    //         error: function() {
    //             Swal.fire({
    //                 title: "Error",
    //                 text: "Terjadi kesalahan pada server",
    //                 icon: "error",
    //                 confirmButtonText: "Ok"
    //             });
    //         }
    //     });
    // }
    // Download PDF landscape, multi-page otomatis

    let lastPreviewData = null;
    $('#btnDownloadPDF').addClass('d-none');

    function preview() {
        // reset dulu sebelum request baru
        lastPreviewData = null;
        $('#btnDownloadPDF').addClass('d-none');
        $('#downloadEoqEoy').addClass('d-none');

        let tahun = $('#tahun').val();
        let jenis = $('#jenisLaporan').val();
        let triwulan = $('#triwulan').val();
        let bulan = $('#bulan').val();

        if (!tahun || !jenis) {
            Swal.fire('Oops', 'Tahun dan jenis laporan wajib dipilih!', 'warning');
            return false;
        }
        if ((jenis === 'penilaian' || jenis === 'rekap_bulanan') && !bulan) {
            Swal.fire('Oops', 'Silahkan pilih bulan dulu!', 'warning');
            return false;
        }
        if ((jenis === 'rekap_triwulan' || jenis === 'eoq') && !triwulan) {
            Swal.fire('Oops', 'Silahkan Pilih triwulan dulu!', 'warning');
            return false;
        }

        $.ajax({
            url: "<?= base_url('laporan/preview') ?>",
            type: "POST",
            dataType: "JSON",
            data: { tahun, jenis, triwulan, bulan },
            success: function(data) {

                if (data.status == '1') {

                    lastPreviewData = data.data; // simpan data untuk PDF

                    let html = '';

                    if (jenis === 'penilaian') {
                        html = renderPenilaian(data.data);
                    } else if (jenis === 'rekap_bulanan') {
                        html = renderRekapBulanan(data.data);
                    } else if (jenis === 'rekap_triwulan') {
                        html = renderRekapTriwulan(data.data);
                    } else if (jenis === 'rekap_tahunan') {
                        html = renderRekapTahunan(data.data);
                    } else if (jenis === 'eoq') {
                        html = renderRekapeoq(data.data);
                    } else if (jenis === 'eoy') {
                        html = renderRekapeoy(data.data);
                    }

                    $('#hasilPreview').html(html);

                    if (jenis === 'penilaian') {
                        $('#downloadPenilaianPDF').addClass('d-none');
                        $('#btnDownloadPDF').removeClass('d-none');
                        $('#downloadEoqEoy').addClass('d-none');
                    }
                    else if (jenis === 'eoq' || jenis === 'eoy') {
                        $('#downloadPenilaianPDF').addClass('d-none');
                        $('#btnDownloadPDF').addClass('d-none');
                        $('#downloadEoqEoy').removeClass('d-none');
                    }
                    else {
                        $('#downloadPenilaianPDF').removeClass('d-none');
                        $('#btnDownloadPDF').addClass('d-none');
                        $('#downloadEoqEoy').addClass('d-none');
                    }

                } else {
                    $('#hasilPreview').html(`<div class="alert alert-warning">${data.pesan}</div>`);
                    
                     // sembunyikan tombol kalau gagal
                    $('#downloadPenilaianPDF').addClass('d-none');
                    $('#downloadEoqEoy').addClass('d-none');
                }
            },
            error: function() {
                Swal.fire('Error', 'Terjadi kesalahan pada server', 'error');
            }
        });
    }

    function renderPenilaian(res){
        // console.log(res);
        const header = res.header;
        const data   = res.data;

        let totalKolom = 3;

        // Hitung total kolom dinamis
        header.forEach(k => {
            totalKolom += k.indikator.length + 1; 
        });

        const bulanAngka = parseInt($('#bulan').val());
        const tahun = $('#tahun').val();

        const namaBulan = [
            "",
            "Januari",
            "Februari",
            "Maret",
            "April",
            "Mai",
            "Juni",
            "Juli",
            "Augustus",
            "September",
            "Oktober",
            "November",
            "December"
        ];
        let html = `
            <div class="table-responsive">
            <table class="table table-bordered table-striped text-center">
            <thead>
                <tr>
                    <th colspan="${totalKolom}">
                        Laporan Penilaian Kinerja Pegawai BPS Kabupaten Kolaka Timur Bulan ${namaBulan[bulanAngka]} Tahun ${tahun}
                    </th>
                </tr>

                <tr>
                    <th rowspan="2">No</th> 
                    <th rowspan="2">Nama</th>
                    <th rowspan="2">NIP</th>
        `;

        // Header kategori
        header.forEach(k => {
            html += `<th colspan="${k.indikator.length + 1}">
                        ${k.namaKategori}
                    </th>`;
        });

        html += `</tr><tr>`;

        // Header subkategori + kolom rekap
        header.forEach(k => {

            k.indikator.forEach(i => {
                html += `<th>${i.namaSubKategori}</th>`;
            });

            html += `<th>Nilai ${k.namaKategori}</th>`;
        });

        html += `</tr></thead><tbody>`;

        if (data.length === 0) {

            html += `
                <tr>
                    <td colspan="${totalKolom}">
                        Tidak ada data
                    </td>
                </tr>
            `;

        } else {

            data.forEach((row, index) => {

                html += `
                    <tr>
                        <td>${index + 1}</td>
                        <td>${row.nama}</td>
                        <td>${row.nip}</td>
                `;

                header.forEach(k => {

                    // nilai per subkategori
                    k.indikator.forEach(i => {
                        let nilaiInput = row['sub_' + i.idSubKategori] ?? 0;
                        html += `<td>${Math.floor(nilaiInput)}</td>`;
                    });

                    // nilai rekap per kategori
                    let nilaiRekap = row['rekap_' + k.idKategori] ?? 0;

                    html += `
                        <td class="fw-bold bg-light">
                            ${Math.floor(nilaiRekap)}
                        </td>
                    `;
                });

                html += `</tr>`;
            });
        }

        html += `
            </tbody>
            </table>
            </div>
        `;

        return html;
    }
    function renderRekapBulanan(res) {

        const bulanAngka = parseInt($('#bulan').val());
        const tahun = $('#tahun').val();

        const namaBulan = [
            "",
            "Januari","Februari","Maret","April","Mei","Juni",
            "Juli","Agustus","September","Oktober","November","Desember"
        ];

        if (!res || res.length === 0) {
            return `
            <div class="table-responsive">
                <table class="table table-bordered text-center">
                    <tr>
                        <td>Tidak ada data</td>
                    </tr>
                </table>
            </div>`;
        }
        const kategoriSet = new Set();
        res.forEach(r => kategoriSet.add(r.namaKategori));
        const kategoriList = Array.from(kategoriSet);

        const grouped = {};

        res.forEach(r => {
            if (!grouped[r.nip]) {
                grouped[r.nip] = {
                    nip: r.nip,
                    namaPegawai: r.namaPegawai,
                    nilaiBulan: r.nilaiBulan,
                    kategori: {}
                };
            }
            grouped[r.nip].kategori[r.namaKategori] = r.nilaiRekap;
        });

        let html = `
        <div class="table-responsive">
        <table class="table table-bordered table-striped text-center">
        <thead>
            <tr>
                <th colspan="${4 + kategoriList.length}">
                    Laporan Bulanan Kinerja Pegawai BPS Kabupaten Kolaka Timur bulan ${namaBulan[bulanAngka]} Tahun ${tahun}
                </th>
            </tr>
            <tr>
                <th>No</th>
                <th>NIP</th>
                <th>Nama Pegawai</th>
        `;

        // Header kategori dinamis
        kategoriList.forEach(k => {
            html += `<th>${k}</th>`;
        });

        html += `<th>Nilai Prestasi Kinerja Bulanan</th></tr></thead><tbody>`;

        // Isi tabel
        Object.values(grouped).forEach((pegawai, index) => {

            html += `
            <tr>
                <td>${index + 1}</td>
                <td>${pegawai.nip ?? '-'}</td>
                <td>${pegawai.namaPegawai ?? '-'}</td>
            `;

            kategoriList.forEach(k => {
                const nilai = pegawai.kategori[k];
                html += `<td>${
                    nilai !== undefined 
                        ? Math.floor(Number(nilai)) 
                        : '0'
                }</td>`;
            });

            html += `
                <td class="fw-bold">${Math.floor(pegawai.nilaiBulan ?? 0)}</td>
            </tr>
            `;
        });

        html += `</tbody></table></div>`;

        return html;
    }

    function renderRekapTriwulan(res){

        const triwulanAnka = parseInt($('#triwulan').val());
        const tahun = $('#tahun').val();

        const jenisMap = {
            0: 'Petugas',
            1: 'Ahli Muda',
            2: 'Ahli Pertama',
            3: 'Trampil',
            4: 'PPPK'
        };
        const triwulan = [
            "",
            "Triwulan I",
            "Triwulan II",
            "Triwulan III",
            "Triwulan VI",
        ];
        let html = `
            <div class="table-responsive">
            <table class="table table-bordered table-striped text-center">
            <thead>
                <tr>
                    <th colspan="6">
                        Laporan Triwulan Kinerja Pegawai ${triwulan[triwulanAnka]} Tahun ${tahun}
                    </th>
                </tr>
                <tr>
                    <th>No</th>
                    <th>NIP</th>
                    <th>Nama</th>
                    <th>Kelompok Jabatan</th>
                    <th>Nilai Prestasi Triwulan</th>
                </tr>
            </thead>
            <tbody>
            `;

            if (!res || res.length === 0) {

                html += `
                    <tr>
                        <td colspan="6">Tidak ada data</td>
                    </tr>
                `;

            } else {

                res.forEach((row, index) => {

                    html += `
                        <tr>
                            <td>${index + 1}</td>
                            <td>${row.nip ?? '-'}</td>
                            <td>${row.namaPegawai ?? '-'}</td>
                            <td>${jenisMap[row.jenisFungsional] ?? '-'}</td>
                            <td class="fw-bold">${Math.floor(row.nilaiTriwulan) ?? '-'}</td>
                        </tr>
                    `;
                });
            }

            html += `
                </tbody>
                </table>
                </div>
            `;

        return html;
    }
    function renderRekapTahunan(res){

        const tahun = $('#tahun').val();

        let html = `
            <div class="table-responsive">
            <table class="table table-bordered table-striped text-center">
            <thead>
                <tr>
                    <th colspan="6">
                        Laporan Tahunan Kinerja Pegawai Tahun ${tahun}
                    </th>
                </tr>
                <tr>
                    <th>No</th>
                    <th>NIP</th>
                    <th>Nama</th>
                    <th>Nilai Pretasi Kinerja Tahunan</th>
                </tr>
            </thead>
            <tbody>
            `;

            if (!res || res.length === 0) {

                html += `
                    <tr>
                        <td colspan="6">Tidak ada data</td>
                    </tr>
                `;

            } else {

                res.forEach((row, index) => {

                    html += `
                        <tr>
                            <td>${index + 1}</td>
                            <td>${row.nip ?? '-'}</td>
                            <td>${row.namaPegawai ?? '-'}</td>
                            <td class="fw-bold">${Math.floor(row.nilaiTahunan) ?? '-'}</td>
                        </tr>
                    `;
                });
            }

            html += `
                </tbody>
                </table>
                </div>
            `;

        return html;
    }
    function renderRekapeoq(data){
        if (!data || data.length === 0) {
            return `
                <div class="alert alert-warning text-center">
                    Tidak ada data Employee Off The Quarter
                </div>
            `;
        }

        const kelompok = {
            "all":[],
            "ahli": [],
            "terampil": [],
        };

        data.forEach(row => {
            if(kelompok[row.kategori]){
                kelompok[row.kategori].push(row);
            }
        });

        let html = `
            <div class="container">
                <h3 class="text-center mb-4">
                    Employee Of The Quarter <br>
                    Triwulan ${$('#triwulan').val()} Tahun ${$('#tahun').val()}
                </h3>
                <div class="row">
        `;

        Object.keys(kelompok).forEach(jenis => {

            if(kelompok[jenis].length === 0) return;

            kelompok[jenis].sort((a,b) => (b.totalNilai ?? 0) - (a.totalNilai ?? 0));

            const juara = kelompok[jenis][0];

            let foto = juara.sampul 
                ? `<?= base_url('gambar/') ?>${juara.sampul}`
                : `<?= base_url('uploads/default.png') ?>`;

            const labelJenis = {
                "all": 'Pegawai',
                "ahli": 'Ahli Pertama',
                "terampil": 'Trampil / PPPK',
            };

            const namaJenis = labelJenis[jenis] || "-";

            let badgeText = `
                ${namaJenis} Terbaik  
                Triwulan ${$('#triwulan').val()} 
                Tahun ${$('#tahun').val()}
            `;
            html += `
                <div class="col-md-6 mb-4">
                    <div class="card shadow-lg border-0">
                        
                        <div class="card-header bg-primary text-white fw-bold fs-4">
                            ${namaJenis}
                        </div>

                        <div class="card-body">
                            <div class="d-flex align-items-center">

                                <!-- FOTO KOTAK KIRI -->
                                <div style="width:130px;">
                                    <img src="${foto}" 
                                        width="120"
                                        height="150"
                                        style="object-fit:cover;border-radius:8px;">
                                </div>

                                <!-- INFO KANAN -->
                                <div class="ms-4">
                                    <h4 class="fw-bold mb-1">
                                        ${juara.namaPegawai}
                                    </h4>
                                    <p class="mb-1 mt-2">NIP : ${juara.nip}</p>
                                    <h5 class="text-success mt-2">
                                        Nilai Prestasi Kinerja Triwulan : ${Math.floor(juara.nilai) ?? 0}
                                    </h6>

                                    <span class="badge bg-warning text-dark mt-2">
                                        ${badgeText}
                                    </span>

                                </div>

                            </div>
                        </div>

                    </div>
                </div>
            `;
        });

        html += `
                </div>
            </div>
        `;

        return html;
    }
    function renderRekapeoy(data) {
        if (!data || data.length === 0) {
            return `
                <div class="alert alert-warning text-center">
                    Tidak ada data Employee Of The Year
                </div>
            `;
        }

        // ambil item pertama dari array
        const pegawai = data[0];

        // fallback foto aman
        const foto = pegawai.sampul
            ? `<?= base_url('gambar/') ?>${pegawai.sampul}`
            : `<?= base_url('assets/images/user/avatar-1.jpg') ?>`;

        return `
            <div class="container">
                <h2 class="text-center mb-5 fw-bold text-primary">
                    Employee Of The Year <br>
                    Tahun ${$('#tahun').val()}
                </h2>

                <div class="row justify-content-center">
                    <div class="col-12 col-md-6 mb-4">
                        <div class="card shadow-lg border-0 h-100">
                            
                            <div class="card-header bg-primary text-white fw-bold fs-3 text-center text-uppercase">
                                Employee Of The Year
                            </div>
                            <div class="card-body d-flex flex-column flex-md-row align-items-center justify-content-center">

                                <!-- FOTO KIRI -->
                                <div style="flex-shrink:0; width:150px;">
                                    <img src="${foto}" 
                                        width="140" height="180"
                                        style="object-fit:cover;border-radius:10px;"
                                        onerror="this.src='<?= base_url('assets/images/user/avatar-1.jpg') ?>'">
                                </div>

                                <!-- INFO KANAN -->
                                <div class="ms-4 flex-grow-1 mt-3 mt-md-0 text-center text-md-start">
                                    <h4 class="fw-bold mb-2">${pegawai.namaPegawai}</h4>
                                    <p class="mb-1">NIP: ${pegawai.nip}</p>
                                    <h5 class="text-success mt-2">
                                        Nilai Prestasi Kinerja Tahunan: ${Math.floor(pegawai.nilai) ?? 0}
                                    </h5>
                                    <span class="badge bg-warning text-dark mt-2">
                                        Pegawai Terbaik Tahun ${$('#tahun').val()}
                                    </span>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        `;
    }

    function downloadPenilaianPDF() {
        const { jsPDF } = window.jspdf;

        const preview = document.getElementById('hasilPreview');
        if (!preview.innerHTML) {
            Swal.fire('Oops', 'Silahkan preview laporan dulu!', 'warning');
            return;
        }

        const table = preview.querySelector('table');
        if (!table) {
            Swal.fire('Oops', 'Tidak ada tabel untuk di-download!', 'warning');
            return;
        }

        const doc = new jsPDF('p', 'pt', 'a4'); // landscape

        // Ambil header
        const headers = [];
        const firstRow = table.querySelectorAll('thead tr:nth-child(2) th'); // sub header
        firstRow.forEach(th => headers.push(th.innerText));

        // Ambil data body
        const body = [];
        table.querySelectorAll('tbody tr').forEach(tr => {
            const row = [];
            tr.querySelectorAll('td').forEach(td => row.push(td.innerText));
            body.push(row);
        });

        // Judul
        const namaBulan = ["","Januari","Februari","Maret","April","Mei","Juni","Juli","Agustus","September","Oktober","November","Desember"];
        const namaTriwulan = ["","I","II","III","IV"];

        const bulanAngka = parseInt($('#bulan').val());
        const triwulanAngka = parseInt($('#triwulan').val());
        const tahun = $('#tahun').val();

        let judulPeriode = '';

        if (triwulanAngka) {
            judulPeriode = `Triwulan ${namaTriwulan[triwulanAngka]} Tahun ${tahun}`;
        } 
        else if (bulanAngka) {
            judulPeriode = `Bulan ${namaBulan[bulanAngka]} Tahun ${tahun}`;
        } 
        else {
            judulPeriode = `Tahun ${tahun}`;
        }
        doc.setFontSize(14);
        doc.text(`Laporan Penilaian Kinerja Pegawai Pada ${judulPeriode}`, doc.internal.pageSize.getWidth()/2, 30, {align: 'center'});

        // AutoTable
        doc.autoTable({
            startY: 50,
            head: [headers],
            body: body,
            styles: { 
                fontSize: 8,
                lineWidth: 0.1, 
                halign: 'center',
                lineColor: [0, 0, 0]
             },
            headStyles: { fillColor: [0, 123, 255], 
                textColor: 255,
                fontStyle: 'bold',
                halign: 'center',
                lineWidth: 0.2,
                lineColor: [0, 0, 0]
            },
            theme: 'grid',
            margin: { left: 20, right: 20 },
            tableWidth: 'auto',
            showHead: 'everyPage'
        });

        doc.save(`Laporan_Penilaian_${tahun}.pdf`);
    }
    // Download PDF landscape, multi-page otomatis
    $('#btnDownloadPDF').on('click', function() {
        if (!lastPreviewData) {
            Swal.fire('Oops', 'Silahkan preview laporan dulu!', 'warning');
            return;
        }

        if ($('#jenisLaporan').val() === 'penilaian') {
            downloadPDFLandscapeAutoScale(lastPreviewData);
        } else {
            Swal.fire('Info', 'Download PDF LandScape hanya untuk laporan Penilaian CKP', 'info');
        }
    });
    async function downloadPDFLandscapeAutoScale(data) {
        const { jsPDF } = window.jspdf;
        const doc = new jsPDF('l', 'pt', 'a4'); // landscape
            doc.setFontSize(12);

        const bulanAngka = parseInt($('#bulan').val());
        const tahun = $('#tahun').val();
        const namaBulan = ["","Januari","Februari","Maret","April","Mei","Juni","Juli","Agustus","September","Oktober","November","Desember"];
            doc.text(`Laporan Penilaian Kinerja Pegawai BPS Kabupaten Kolaka Timur Bulan ${namaBulan[bulanAngka]} Tahun ${tahun}`, doc.internal.pageSize.getWidth()/2, 30, { align: 'center' });

        if (!data || !Array.isArray(data.header) || !Array.isArray(data.data)) {
            Swal.fire('Oops', 'Data laporan belum tersedia atau format salah!', 'warning');
            return;
        }

        let headerTop = [
            { content: "No", rowSpan: 2 },
            { content: "Nama", rowSpan: 2 },
            { content: "NIP", rowSpan: 2 }
        ];

        let headerBottom = [];

        data.header.forEach(k => {
            let jumlahIndikator = k.indikator.length + 1;
            headerTop.push({
                content: k.namaKategori,
                colSpan: jumlahIndikator,
                styles: { halign: 'center' }
            });

            k.indikator.forEach(i => {
                headerBottom.push(i.namaSubKategori);
            });

            headerBottom.push("Nilai");
        });


        // Body autoTable
        let body = data.data.map((row, idx) => {
            let rowData = [idx + 1, row.nama || '', row.nip || ''];
            data.header.forEach(k => {
                if (k.indikator && Array.isArray(k.indikator)) {
                    k.indikator.forEach(i => {
                        rowData.push(Math.floor(row['sub_' + i.idSubKategori] ?? 0));
                    });
                }
                rowData.push(Math.floor(row['rekap_' + k.idKategori] ?? 0));
            });
            return rowData;
        });

        doc.autoTable({
            startY: 70,
            head: [headerTop, headerBottom],
            body: body,
            theme: 'grid',
            styles: { 
                fontSize: 7,
                lineWidth: 0.1, 
                halign: 'center',
                lineColor: [0, 0, 0] },
            headStyles:{ 
                fillColor: [0, 123, 255], 
                textColor: 255,
                fontStyle: 'bold',
                halign: 'center',
                lineWidth: 0.2,
                lineColor: [0, 0, 0]
            },
            margin: { left: 10, right: 10 },
            tableWidth: 'auto',
            showHead: 'everyPage'
        });
        doc.save(`Laporan_Penilaian_${namaBulan[bulanAngka]}_${tahun}.pdf`);
    }


    //download Eoq dan Eoy
    $(document).ready(function () {
        $('#downloadEoqEoy').on('click', function() {
            // console.log("Jenis:", jenisLaporan);

            if (!lastPreviewData) {
                Swal.fire('Oops', 'Silahkan preview laporan dulu!', 'warning');
                return;
            }

            let jenis = ($('#jenisLaporan').val() || '').toLowerCase().trim();

            if (jenis === 'eoq' || jenis === 'eoy') {
                downloadEoqEoy(lastPreviewData);
            } else {
                Swal.fire('Info', 'Download PDF hanya untuk EOQ / EOY', 'info');
            }
        });
    });

    async function downloadEoqEoy() {

        const preview = document.getElementById('hasilPreview');

        if (!preview || preview.innerHTML.trim() === '') {
            Swal.fire('Oops', 'Silahkan preview laporan dulu!', 'warning');
            return;
        }

        const { jsPDF } = window.jspdf;

        // Capture jadi canvas dulu
        const canvas = await html2canvas(preview, {
            scale: 2,
            useCORS: true
        });

        const imgData = canvas.toDataURL('image/png');

        const pdf = new jsPDF('p', 'pt', 'a4');

        const pageWidth = pdf.internal.pageSize.getWidth();
        const imgWidth = pageWidth - 40;
        const imgHeight = canvas.height * imgWidth / canvas.width;

        pdf.addImage(imgData, 'PNG', 20, 20, imgWidth, imgHeight);

        // 🔥 Ambil jenis yang BENAR
        const jenis = ($('#jenisLaporan').val() || '').toLowerCase().trim();
        const tahun = $('#tahun').val();
        const triwulan = $('#triwulan').val();

        let namaFile = 'Laporan.pdf';

        if (jenis === 'eoq') {
            namaFile = `Employee_Of_The_Quarter_Triwulan_${triwulan}_${tahun}.pdf`;
        } 
        else if (jenis === 'eoy') {
            namaFile = `Employee_Of_The_Year_${tahun}.pdf`;
        }

        pdf.save(namaFile);
    }




    // async function downloadPDFLandscapeAutoScale(data) {
    //     const { jsPDF } = window.jspdf;
    //     const doc = new jsPDF('l', 'pt', 'a4'); // landscape
    //     doc.setFontSize(12);

    //     const bulanAngka = parseInt($('#bulan').val());
    //     const tahun = $('#tahun').val();
    //     const namaBulan = ["","Januari","Februari","Maret","April","Mai","Juni","Juli","Augustus","September","Oktober","November","December"];
    //     doc.text(`Laporan Penilaian Kinerja Pegawai Bulan ${namaBulan[bulanAngka]} Tahun ${tahun}`, doc.internal.pageSize.getWidth()/2, 30, { align: 'center' });

    //     // Header autoTable
    //     // let header = ["No", "Nama", "NIP"];
    //     // data.header.forEach(k => {
    //     //     k.indikator.forEach(i => header.push(i.namaSubKategori));
    //     //     header.push(`Nilai ${k.namaKategori}`);
    //     // });
    //     const header = ["No", "Nama", "NIP"];
    //     if (data && Array.isArray(data.header)) {
    //         data.header.forEach(k => {
    //             if (k.indikator && Array.isArray(k.indikator)) {
    //                 k.indikator.forEach(i => header.push(i.namaSubKategori));
    //             }
    //             header.push(`Nilai ${k.namaKategori || ''}`);
    //         });
    //     }


    //     // Body autoTable
    //     let body = data.data.map((row, idx) => {
    //         let rowData = [idx + 1, row.nama, row.nip];
    //         data.header.forEach(k => {
    //             k.indikator.forEach(i => {
    //                 rowData.push(Math.floor(row['sub_' + i.idSubKategori] ?? 0));
    //             });
    //             rowData.push(Math.floor(row['rekap_' + k.idKategori] ?? 0));
    //         });
    //         return rowData;
    //     });

    //   doc.autoTable({
    //     startY: 80, // geser lebih bawah supaya header judul dan tabel nggak nempel
    //     head: [header],
    //     body: body,
    //     theme: 'grid',
    //     styles: { fontSize: 6 },
    //     headStyles: { fillColor: [0, 123, 255], textColor: 255 },
    //     margin: { left: 10, right: 10 },
    //     tableWidth: 'auto',
    //     showHead: 'everyPage'
    // });
    //     doc.save(`Laporan_Penilaian_${namaBulan[bulanAngka]}_${tahun}.pdf`);
    // }
</script>
<?= $this->endSection(); ?>