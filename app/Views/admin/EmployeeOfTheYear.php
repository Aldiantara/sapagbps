<?= $this->extend('admin/tamplate'); ?>
<?= $this->section('content'); ?>
<div class="row" style="background-color: #f1f5f9;">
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
        Employee of the Year
    </h3>
    <!-- filter bulan dan tahun penilaian kedisiplinan -->
    <div class="col-md-12" id="filter-bulan-tahun-rekapan" style="background-color: #020202ff; border-radius:5px">
        <div class="card" style="margin-top: 20px;">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold text-dark">Tahun</label>
                        <select id="tahun" name="tahun" class="form-control fw-semibold"></select>
                    </div>
                    <div class="col-md-4 d-flex align-items-end">
                        <button class="btn btn-primary w-100 fw-semibold mb-1" onclick="loadDataYear()">
                            <i class="ti ti-search"></i> Tampilkan
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- end filter bulan dan tahun penilaian kedisiplinan -->
    <div class="col-xl-12" style="padding-top: 20px;">
        <div id="employeeOfTheYear"></div>
    </div>
</div>
<style>
    .year-title {
        font-family: Oswald;
        text-align: center;
        font-weight: 700;
        font-size: 32px;
        letter-spacing: 1px;
        background: linear-gradient(90deg, #111827, #1f2937);
        color: white;
        padding: 14px;
        border-radius: 8px;
    }

    .award-card {
        border: none;
        border-radius: 16px;
        overflow: hidden;
        background: white;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        transition: all .3s ease;
    }

    .award-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 18px 45px rgba(0, 0, 0, 0.2);
    }

    .award-photo {
        width: 180px;
        height: 220px;
        object-fit: cover;
        border-radius: 12px;
        border: 4px solid gold;
    }

    .award-badge {
        background: linear-gradient(45deg, #facc15, #f59e0b);
        color: #111;
        padding: 6px 14px;
        border-radius: 20px;
        font-weight: 600;
        font-size: 13px;
    }

    .award-score {
        font-size: 22px;
        font-weight: 700;
        color: #16a34a;
    }

    .award-label {
        font-weight: 600;
        color: #374151;
    }

    .award-icon {
        font-size: 26px;
    }
</style>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script type="text/javaScript">
    $(document).ready(function() {
        loadPeriode();
    });

    function getTahunAktifYear() {
        const today = new Date();
        const bulan = today.getMonth() + 1;
        const tahun = today.getFullYear();

        // Kalau belum akhir tahun (Desember selesai),
        // tampilkan tahun sebelumnya
        if (bulan === 1) {
            // Januari biasanya masih proses rekap tahun lalu
            return tahun - 1;
        }

        return tahun - 1;
    }


    function loadPeriode() {
        $.ajax({
            url: "<?= base_url('EmployeeOfTheYear/getperiode') ?>",
            type: "POST",
            dataType: "JSON",
            success: function(res) {

                if (res.status != '1') {
                    Swal.fire('Oops', res.pesan, 'warning');
                    return;
                }
                const tahunAktif = getTahunAktifYear();
                // TAHUN
                let optTahun = '<option value="" style="text-align:center;">-- Pilih Tahun --</option>';
                let tahunAda = false;

                res.data.forEach(t => {
                    if (parseInt(t.tahun) === tahunAktif) tahunAda = true;

                    optTahun += `
                        <option style="text-align:center;" 
                            value="${t.tahun}" 
                            ${parseInt(t.tahun) === tahunAktif ? 'selected' : ''}>
                            ${t.tahun}
                        </option>
                    `;
                });

                if (!tahunAda) {
                    optTahun += `
                        <option style="text-align:center;" 
                            value="${tahunAktif}" 
                            selected>
                            ${tahunAktif}
                        </option>
                    `;
                }
                $('#tahun').html(optTahun);
                $('#tahun')
                    .off('change')
                    .on('change', function () {
                        loadDataYear();
                    });

                loadDataYear();
            }
        });
    }

    function loadDataYear() {
        let tahun = $('#tahun').val();

        if (!tahun) {
            Swal.fire('Oops', 'Pilih tahun dulu!', 'warning');
            return;
        }

        $.ajax({
            url: "<?= base_url('EmployeeOfTheYear/getemployeofyear') ?>",
            type: "POST",
            dataType: "JSON",
            data: { tahun },
            success: function(res) {
                // console.log(res.data);

                let employeeOfTheYear = '';

                if (!res.data || res.data.length === 0) {
                    $('#employeeOfTheYear').html('<p class="alert alert-warning text-center">Tidak ada data</p>');
                    return;
                }

                res.data.forEach(row => {
                    const card = `
                        <div class="card award-card mb-4">
                            <div class="card-body">
                                <div class="row align-items-center">
                                    <div class="col-md-3 text-center">
                                        <img src="<?= base_url('gambar/') ?>${row.sampul}" class="award-photo mb-2">
                                        <div class="award-badge">
                                            Employee of the Year
                                        </div>
                                    </div>
                                    <div class="col-md-9">
                                        <h4 style="font-weight:700">${row.namaPegawai}</h4>
                                        <div class="row mb-1">
                                            <div class="col-md-4 award-label">NIP</div>
                                            <div class="col-md-8">: ${row.nip}</div>
                                        </div>
                                        <div class="row mb-1">
                                            <div class="col-md-4 award-label">Jabatan</div>
                                            <div class="col-md-8">: ${row.namaJabatan}</div>
                                        </div>
                                        <div class="row mb-1">
                                            <div class="col-md-4 award-label">Fungsional</div>
                                            <div class="col-md-8">:
                                                ${row.jenisFungsional == 1 ? 'Terampil' : 'Ahli Pertama'}
                                            </div>
                                        </div>
                                        <div class="row mb-1">
                                            <div class="col-md-4 award-label">Nilai Prestasi Tahunan</div>
                                                <div class="col-md-8 award-score">:
                                                ${Math.floor(row.nilai)} Poin
                                            </div>
                                        </div>
                                        <div class="row mb-1">
                                            <div class="col-md-4 award-label">Ditetapkan Oleh</div>
                                                <div class="col-md-8">:
                                                ${row.ditetapkanOleh == 'pimpinan' ? 'Pimpinan' : 'Admin'}
                                                Kantor BPS Kabupaten Kolaka Timur
                                            </div>
                                        </div>
                                        <small class="text-muted mt-2 d-block">
                                        Pegawai Terbaik Tahun ${row.tahun}
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;
                    employeeOfTheYear += card;
                });
                $('#employeeOfTheYear').html(employeeOfTheYear);
            }
        });
    }

</script>

<?= $this->endSection(); ?>