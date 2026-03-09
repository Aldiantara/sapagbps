<?= $this->extend('admin/tamplate'); ?>
<?= $this->section('content'); ?>
<div class="row" style="background-color: #f1f5f9;">
    <!-- filter bulan dan tahun penilaian kedisiplinan -->
    <h3 style="
            font-family: Oswald;
            text-align:center;
            font-weight: 600;
            letter-spacing: 1px;
            font-size: 28px;
            background-color: #0c0c0cff;
            color: #ffffffff;
            padding: 12px 18px;
            border-radius: 5px;
            margin-bottom: 3px;
            margin-top: 10px;
        ">
        Employee of the Quarter
    </h3>
    <div class="col-md-12" id="filter-bulan-tahun-rekapan" style="background-color: #020202ff; border-radius:5px">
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
                    <div class="col-md-4 d-flex align-items-end">
                        <button class="btn btn-primary w-100 fw-semibold mb-1" onclick="loadDataQuarter()">
                            <i class="ti ti-search"></i> Tampilkan
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- end filter bulan dan tahun penilaian kedisiplinan -->

    <div class="col-xl-12" style="padding-top: 20px;">
        <h5 style="
            font-family: Oswald;
            font-weight: 600;
            letter-spacing: 1px;
            font-size: 20px;
            background: #3b82f6;
            color: #fff;
            padding: 8px 14px;
            border-radius: 6px;
            display: inline-block;
        ">
            All Pegawai
        </h5>
        <div id="all-pegawai"></div>
    </div>
    <div class="col-xl-12" style="padding-top: 20px;">
        <h5 style="
            font-family: Oswald;
            font-weight: 600;
            letter-spacing: 1px;
            font-size: 20px;
            background: #3b82f6;
            color: #fff;
            padding: 8px 14px;
            border-radius: 6px;
            display: inline-block;
        ">
            Ahli Pertama
        </h5>
        <div id="ahli-pertama"></div>
    </div>
    <div class="col-xl-12">
        <h5 style="
                font-family: Oswald;
                font-weight: 600;
                letter-spacing: 1px;
                font-size: 20px;
                background: #3b82f6;
                color: #fff;
                padding: 8px 14px;
                border-radius: 6px;
                display: inline-block;
            ">
            Terampil / PPPK
        </h5>
        <div id="terampil"></div>
    </div>
</div>
<style>
    .quarter-title {
        font-family: Oswald;
        text-align: center;
        font-weight: 700;
        letter-spacing: 1px;
        font-size: 30px;
        background: linear-gradient(90deg, #0f172a, #1e293b);
        color: white;
        padding: 14px;
        border-radius: 8px;
    }

    .employee-card {
        border: none;
        border-radius: 14px;
        overflow: hidden;
        transition: all .3s ease;
        box-shadow: 0 4px 18px rgba(0, 0, 0, 0.08);
    }

    .employee-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
    }

    .employee-photo {
        width: 160px;
        height: 200px;
        object-fit: cover;
        border-radius: 10px;
        border: 3px solid #d4af37;
    }

    .employee-info .row {
        margin-bottom: 4px;
    }

    .badge-kategori {
        background: #3b82f6;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 12px;
        color: white;
    }

    .nilai-box {
        font-size: 20px;
        font-weight: 700;
        color: #16a34a;
    }

    .section-title {
        font-family: Oswald;
        font-weight: 600;
        letter-spacing: 1px;
        font-size: 20px;
        background: #2563eb;
        color: white;
        padding: 8px 16px;
        border-radius: 6px;
        display: inline-block;
    }
</style>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script type="text/javaScript">
    $(document).ready(function() {
        loadPeriode();
    });

    function getPeriodeAktifQuarter() {
        const today = new Date();
        const bulan = today.getMonth() + 1;
        const tahun = today.getFullYear();

        let periode = {
            tahun: tahun,
            triwulan: 1
        };

        if (bulan <= 3) {
            // Jan–Mar → tampilkan Q4 tahun sebelumnya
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

    function loadPeriode() {
        $.ajax({
            url: "<?= base_url('employeeOfTheQuarter/getdataquarter') ?>",
            type: "POST",
            dataType: "JSON",
            success: function(res) {

                if (res.status != '1') {
                    Swal.fire('Oops', res.pesan, 'warning');
                    return;
                }

                const periodeAktif = getPeriodeAktifQuarter();

                // TRI WULAN
                let optTriwulan = `
                    <option value="">-- Pilih Triwulan --</option>
                    <option value="1" ${periodeAktif.triwulan == 1 ? 'selected' : ''}>Triwulan I (Jan–Mar)</option>
                    <option value="2" ${periodeAktif.triwulan == 2 ? 'selected' : ''}>Triwulan II (Apr–Jun)</option>
                    <option value="3" ${periodeAktif.triwulan == 3 ? 'selected' : ''}>Triwulan III (Jul–Sep)</option>
                    <option value="4" ${periodeAktif.triwulan == 4 ? 'selected' : ''}>Triwulan IV (Okt–Des)</option>
                `;
                $('#triwulan').html(optTriwulan);

                // TAHUN
                let optTahun = '<option value="">-- Pilih Tahun --</option>';
                let tahunAda = false;

                res.data.tahun.forEach(t => {
                    if (parseInt(t.tahun) === periodeAktif.tahun) tahunAda = true;

                    optTahun += `
                        <option value="${t.tahun}" ${parseInt(t.tahun) === periodeAktif.tahun ? 'selected' : ''}>
                            ${t.tahun}
                        </option>
                    `;
                });

                if (!tahunAda) {
                    optTahun += `<option value="${periodeAktif.tahun}" selected>${periodeAktif.tahun}</option>`;
                }

                $('#tahun').html(optTahun);

                $('#triwulan, #tahun')
                    .off('change')
                    .on('change', function () {
                        loadDataQuarter();
                    });

                loadDataQuarter();
            }
        });
    }

    function loadDataQuarter() {
        let triwulan = $('#triwulan').val();
        let tahun = $('#tahun').val();

        if (!triwulan || !tahun) {
            Swal.fire('Oops', 'Pilih triwulan dan tahun dulu!', 'warning');
            return;
        }
        $.ajax({
            url: "<?= base_url('employeeOfTheQuarter/getemployeofquarter') ?>",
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

                if (!res.data || res.data.length === 0) {
                    $('#all-pegawai').html('<p class="alert alert-warning text-center">Tidak ada data</p>');
                    $('#ahli-pertama').html('<p class="alert alert-warning text-center">Tidak ada data</p>');
                    $('#terampil').html('<p class="alert alert-warning text-center">Tidak ada data</p>');
                    return;
                }
                res.data.forEach(row => {
                    const card = `
                        <div class="card employee-card mb-3">
                            <div class="card-body">
                                <div class="row align-items-center">
                                    <div class="col-md-3 text-center">
                                        <img src="<?= base_url('gambar/') ?>${row.sampul}" class="employee-photo mb-2">
                                        <div class="badge-kategori">
                                            ${
                                            row.kategori == 'all'
                                            ? 'Pegawai Terbaik'
                                            : row.kategori == 'ahli'
                                            ? 'Ahli Pertama'
                                            : 'Terampil / PPPK'
                                            }
                                        </div>
                                    </div>
                                    <div class="col-md-9 employee-info">
                                    <h5 style="font-weight:700">${row.namaPegawai}</h5>
                                        <div class="row">
                                            <div class="col-md-4 fw-bold">NIP</div>
                                            <div class="col-md-8">: ${row.nip}</div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-4 fw-bold">Jabatan</div>
                                            <div class="col-md-8">: ${row.namaJabatan}</div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-4 fw-bold">Nilai Prestasi</div>
                                            <div class="col-md-8 nilai-box">: ${Math.floor(row.nilai)} Poin</div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-4 fw-bold">Ditetapkan Oleh</div>
                                                <div class="col-md-8">:
                                                ${row.ditetapkanOleh == 'pimpinan' ? 'Pimpinan' : 'Admin'}
                                                Kantor BPS Kabupaten Kolaka Timur
                                            </div>
                                        </div>
                                        <small class="text-muted mt-2 d-block">
                                            Employee of The Quarter
                                            Triwulan ${row.triwulan} Tahun ${row.tahun}
                                        </small>
                                    </div>
                                </div>
                            </div>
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
                $('#all-pegawai').html(allHTML || '<p class="text-muted">Tidak ada data</p>');
                $('#ahli-pertama').html(ahliHTML || '<p class="text-muted">Tidak ada data</p>');
                $('#terampil').html(terampilHTML || '<p class="text-muted">Tidak ada data</p>');
            }
        });
    }
</script>

<?= $this->endSection(); ?>