<?= $this->extend('admin/tamplate'); ?>
<?= $this->section('content'); ?>
<div class="row" style="background-color: #f1f5f9;">
    <!-- filter bulan dan tahun penilaian kedisiplinan -->
    <div class="col-md-12" id="filter-bulan-tahun-rekapan">
        <div class="card" style="margin-top: 20px;">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold text-dark">Tahun</label>
                        <select id="tahun" name="tahun" class="form-control fw-semibold"></select>
                    </div>
                    <div class="col-md-4 d-flex align-items-end">
                        <button class="btn btn-primary w-100 fw-semibold mb-1" onclick="loadDataTahunan()">
                            <i class="ti ti-search"></i> Tampilkan
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- end filter bulan dan tahun penilaian kedisiplinan -->

    <!-- Config table start -->
    <div class="col-12" id="form-tampil-data-rekap-tahunan">
        <div class="card">
            <div class="card-body">
                <table id="table-dataTahunan" class="table stripe row-border order-column" style="width:100%">
                    <thead>
                        <tr>
                            <th>NO</th>
                            <th>Nama Pegawai</th>
                            <th>Klompok Jabatan</th>
                            <th>Jan</th>
                            <th>Feb</th>
                            <th>Mart</th>
                            <th>Apr</th>
                            <th>Mei</th>
                            <th>Jun</th>
                            <th>Jul</th>
                            <th>Agst</th>
                            <th>Sept</th>
                            <th>Okt</th>
                            <th>Nov</th>
                            <th>Des</th>
                            <th>Nilai Prestasi Kinerja Tahunan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="tbody-dataTahunan">
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <!-- <div class="col-12" id="form-tampil-data-rekap-triwulan">
        <div class="card">
            <div class="card-header">
                <h3 style="font-family:Georgia, 'Times New Roman', Times, serif;">Trampil</h3>
            </div>
            <div class="card-body">
                <table id="table-terampil" class="table stripe row-border order-column" style="width:100%">
                    <thead id="thead-terampil">
                    </thead>
                    <tbody id="tbody-dataTrampil">
                    </tbody>
                </table>
            </div>
        </div>
    </div> -->
    <!-- Config table end -->
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script type="text/javascript">
    function initDataTable() {

        if ($.fn.DataTable.isDataTable('#table-dataTahunan')) {
            $('#table-dataTahunan').DataTable().clear().destroy();
        }

        $('#table-dataTahunan').DataTable({
            scrollY: '300px',
            scrollX: true,
            scrollCollapse: true,
            paging: false,
            fixedColumns: {
                leftColumns: 1,
                rightColumns: 1
            }
        });
    }

    $(document).ready(function() {
        loadPeriode();
    });

    function loadPeriode() {
        $.ajax({
            url: "<?= base_url('rekaptahunan/getperiode') ?>",
            type: "POST",
            dataType: "JSON",
            success: function(res) {

                if (res.status != '1') {
                    Swal.fire('Oops', res.pesan, 'warning');
                    return;
                }

                const tahunSekarang = new Date().getFullYear();

                // TAHUN
                let optTahun = '<option value="" style="text-align:center;">-- Pilih Tahun --</option>';
                let tahunAda = false;

                res.data.forEach(t => {
                    if (t.tahun == tahunSekarang) tahunAda = true;

                    optTahun += `
                        <option style="text-align:center;" value="${t.tahun}" ${t.tahun == tahunSekarang ? 'selected' : ''}>
                            ${t.tahun}
                        </option>
                    `;
                });

                if (!tahunAda) {
                    optTahun += `<option style="text-align:center;" value="${tahunSekarang}" selected>${tahunSekarang}</option>`;
                }

                $('#tahun').html(optTahun);
                $('#tahun').on('change', function() {
                    loadDataTahunan();
                });

                loadDataTahunan();
            }
        });
    }

    const mapFungsional = {
        0: 'Petugas',
        1: 'Ahli Muda',
        2: 'Ahli Pertama',
        3: 'Trampil',
        4: 'PPPK'
    };

    function loadDataTahunan() {

        let tahun = $('#tahun').val();

        if (!tahun) {
            Swal.fire('Oops', 'Pilih tahun dulu!', 'warning');
            return;
        }
        //HANCURKAN DATATABLE JIKA ADA
        if ($.fn.DataTable.isDataTable('#table-dataTahunan')) {
            $('#table-dataTahunan').DataTable().clear().destroy();
        }

        $.ajax({
            url: "<?= base_url('rekaptahunan/getrekapbulanan') ?>",
            type: "POST",
            dataType: "JSON",
            data: {
                tahun: tahun
            },
            success: function(res) {
                // console.log(res);

                if (res.status != 1) {
                    Swal.fire('Oops', res.pesan ?? 'Data kosong', 'warning');
                    return;
                }

                let tbody = '';
                let no = 1;

                res.data.forEach(row => {
                    let aksi = '';
                    if (row.is_locked == 1) {
                        aksi = `
                            <span class="btn btn-success btn-sm">Ditetapkan</span>
                            <button class="btn btn-danger btn-sm"
                                onclick="batalTetapkan(${row.idPegawai})">
                                Batal
                            </button>
                        `;
                    } else {
                        aksi = `
                            <button class="btn btn-warning btn-sm"
                                onclick="tetapkan(${row.idPegawai})"
                                title="Tetapkan sebagai karyawan terbaik tahunan">
                                Tetapkan
                            </button>
                        `;
                    }

                    function nilaiBulan(bulanData, bulan) {
                        // Pastikan ada data dan bukan 0
                        return (bulanData && bulanData[bulan] !== undefined && bulanData[bulan] !== 0) ?
                            bulanData[bulan] :
                            '-';
                    }

                    tbody += `<tr>
                        <td>${no++}</td>
                        <td>${row.namaPegawai}</td>
                        <td>${mapFungsional[row.jenisFungsional] ?? '-'}</td>`;

                    // LOOP BULAN 1–12
                    for (let b = 1; b <= 12; b++) {
                        tbody += `<td>${nilaiBulan(row.bulan, b)}</td>`;
                    }

                    tbody += `
                        <td class="text-center">
                            <b>${Math.floor(row.nilaiTahunan)}</b>
                        </td>
                        <td class="text-center">${aksi}</td>
                    </tr>`;
                });

                $('#tbody-dataTahunan').html(tbody);

                // INIT DATATABLE
                // initDataTable();
                $('#table-dataTahunan').DataTable({
                    scrollX: true,
                    scrollCollapse: true,
                    paging: false,
                    order: [
                        [14, 'desc']
                    ], // sort nilai tahunan
                    columnDefs: [{
                        targets: [0, 14, 15],
                        className: 'text-center'
                    }],
                    fixedColumns: {
                        leftColumns: 1,
                        rightColumns: 1
                    }
                });
            }
        });
    }

    function tetapkan(idPegawai) {

        let tahun = $('#tahun').val();

        if (!tahun) {
            Swal.fire('Oops', 'Tahun belum dipilih', 'warning');
            return;
        }

        $.ajax({
            url: "<?= base_url('rekaptahunan/tetapkanquaeter') ?>",
            type: "POST",
            dataType: "JSON",
            data: {
                idPegawai: idPegawai,
                tahun: tahun
            },
            success: function(data) {
                if (data.status == 1) {
                    Swal.fire('Berhasil', data.pesan, 'success')
                        .then(() => {
                            loadDataTahunan();
                        });
                } else {
                    Swal.fire('Gagal', data.pesan, 'error');
                }
            },
            error: function() {
                Swal.fire('Oops', 'Terjadi kesalahan server', 'error');
            }
        });
    }

    function batalTetapkan(idPegawai) {
        let tahun = $('#tahun').val();

        Swal.fire({
            title: 'Yakin ??',
            text: 'Penetapan Employee of the year akan dibatalkan',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, batalkan',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {

                $.ajax({
                    url: "<?= base_url('rekaptahunan/batalquarter') ?>",
                    type: "POST",
                    dataType: "JSON",
                    data: {
                        idPegawai: idPegawai,
                        tahun: tahun
                    },
                    success: function(res) {
                        if (res.status == 1) {
                            Swal.fire('Berhasil', res.pesan, 'success')
                                .then(() => {
                                    loadDataTahunan();
                                });
                        } else {
                            Swal.fire('Gagal', res.pesan, 'error');
                        }
                    },
                    error: function() {
                        Swal.fire('Oops', 'Terjadi kesalahan server', 'error');
                    }
                });

            }
        });
    }
</script>
<?= $this->endSection(); ?>