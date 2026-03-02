<?= $this->extend('admin/tamplate'); ?>
<?= $this->section('content'); ?>
<div class="row" style="background-color: #f1f5f9;">
    <!-- filter bulan dan tahun rekap triwulan -->
    <div class="col-md-12" id="filter-bulan-tahun-rekapan">
        <div class="card" style="margin-top: 20px;">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold text-dark">Triwulan</label>
                        <select id="Triwulan" name="Triwulan" class="form-control fw-semibold"></select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold text-dark">Tahun</label>
                        <select id="tahun" name="tahun" class="form-control fw-semibold"></select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold text-dark">Kelompok Jabatan</label>
                        <select id="kelompokJabatan" name="kelompokJabatan" class="form-control fw-semibold">
                            <option value="#" disabled>--Pilih--</option>
                            <option value="" selected>All</option>
                            <option value="2">Ahli Pertama</option>
                            <option value="3,4">Trampil & PPPK</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- end filter bulan dan tahun penilaian kedisiplinan -->

    <!-- Config table start -->
    <div class="col-12" id="form-tampil-data-rekap-triwulan">
        <div class="card">
            <div class="card-header">
                <h5 id="titleRekap" style="
                    font-family: Oswald;
                    font-weight: 600;
                    letter-spacing: 1px;
                    font-size: 20px;
                    background:linear-gradient(135deg, #1e3a8a, #3b82f6);
                    color: #fff;
                    padding: 3px 5px;
                    border-radius: 5px;
                    display: inline-block;
                ">All Pegawai
                </h5>

            </div>
            <div class="card-body">
                <table id="table-pegawai" class="table stripe row-border order-column" style="width:100%">
                    <thead id="thead-pegawai">
                        <!-- //isi Data -->
                    </thead>
                    <tbody id="tbody-pegawai">
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script type="text/javaScript">
    function initDataTable() {
        if ($.fn.DataTable.isDataTable('#table-pegawai')) {
        $('#table-pegawai').DataTable().clear().destroy();
        }

        $('#table-pegawai').DataTable({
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
            url: "<?= base_url('rekaptriwulan/getperiode') ?>",
            type: "POST",
            dataType: "JSON",
            success: function(res) {

                if (res.status != '1') {
                    Swal.fire('Oops', res.pesan, 'warning');
                    return;
                }

                const bulanSekarang = new Date().getMonth() + 1;
                const tahunSekarang = new Date().getFullYear();
                const triwulanSekarang = Math.ceil(bulanSekarang / 3);
                
                // TRI WULAN
                let optTriwulan = `
                    '<option value="">-- Pilih Triwulan --</option>';
                    <option value="1" ${triwulanSekarang == 1 ? 'selected' : ''}>Triwulan I (Jan–Mar)</option>
                    <option value="2" ${triwulanSekarang == 2 ? 'selected' : ''}>Triwulan II (Apr–Jun)</option>
                    <option value="3" ${triwulanSekarang == 3 ? 'selected' : ''}>Triwulan III (Jul–Sep)</option>
                    <option value="4" ${triwulanSekarang == 4 ? 'selected' : ''}>Triwulan IV (Okt–Des)</option>
                `;
                $('#Triwulan').html(optTriwulan);

                // TAHUN
                let optTahun = '<option value="">-- Pilih Tahun --</option>';
                let tahunAda = false;

                res.data.forEach(t => {
                    if (t.tahun == tahunSekarang) tahunAda = true;

                    optTahun += `
                        <option value="${t.tahun}" ${t.tahun == tahunSekarang ? 'selected' : ''}>
                            ${t.tahun}
                        </option>
                    `;
                });

                if (!tahunAda) {
                    optTahun += `<option value="${tahunSekarang}" selected>${tahunSekarang}</option>`;
                }

                $('#tahun').html(optTahun);
                $('#Triwulan, #tahun, #kelompokJabatan').on('change', function () {
                    loadDataTriwulan();
                });

                loadDataTriwulan();
            }
        });
    }


    const namaBulan = {
        1: ['Jan', 'Feb', 'Mar'],
        2: ['Apr', 'Mei', 'Jun'],
        3: ['Jul', 'Agu', 'Sep'],
        4: ['Okt', 'Nov', 'Des']
    };

    const indexBulan = {
        1: [1, 2, 3],
        2: [4, 5, 6],
        3: [7, 8, 9],
        4: [10, 11, 12]
    };

    const mapJabatan = {
        "0": "Petugas",
        "1": "Ahli Muda",
        "2": "Ahli Pertama",
        "3": "Trampil",
        "4": "PPPK"
    };

    function renderHeader(triwulan) {
        let bulanText = namaBulan[triwulan];
        let th = `
            <tr>
                <th>No</th>
                <th>Nama Pegawai</th>
                <th>Kelompok Jabatan</th>
                <th class="text-center">${bulanText[0]}</th>
                <th class="text-center">${bulanText[1]}</th>
                <th class="text-center">${bulanText[2]}</th>
                <th class="text-center">Nilai Triwulan</th>
                <th class="text-center">Aksi</th>
            </tr>
        `;

        $('#thead-pegawai').html(th);
    }

    function loadDataTriwulan() {
        let triwulan = $('#Triwulan').val();
        let tahun = $('#tahun').val();
        let kelompokJabatan = $('#kelompokJabatan').val();

        if (!triwulan || !tahun) {
            Swal.fire('Oops', 'Pilih triwulan, tahun,', 'warning');
            return;
        }

        //HANCURKAN DATATABLE JIKA ADA
        if ($.fn.DataTable.isDataTable('#table-pegawai')) {
            $('#table-pegawai').DataTable().clear().destroy();
        }

        //KOSONGKAN BODY (INI WAJIB)
        $('#tbody-pegawai').html('');

        $.ajax({
            url: "<?= base_url('rekaptriwulan/getrekaptriwulan') ?>",
            type: "POST",
            dataType: "JSON",
            data: {
                triwulan: triwulan,
                tahun: tahun,
                kelompokJabatan: kelompokJabatan
            },
            success: function(res) {
                renderHeader(triwulan);

                if (!res.data || res.data.length === 0) {

                    let colCount = $('#table-pegawai thead th').length;

                    $('#tbody-pegawai').html(
                        `<tr>
                            <td colspan="${colCount}" class="text-center">
                                Belum ada data triwulan ini
                            </td>
                        </tr>`
                    );

                    return;
                }

                let bulanIdx = indexBulan[triwulan];
                let html = '';
                let no = 1;

                let filter = $('#kelompokJabatan').val() || "";
                let titleText = "All Pegawai";

                if (filter === "2") {
                    titleText = "Ahli Pertama";
                } 
                else if (filter === "3,4") {
                    titleText = "Trampil / PPPK";
                }

                $('#titleRekap').text(titleText);

                let allowed = filter ? filter.split(',') : [];

                res.data.forEach(row => {

                    let jenis = String(row.jenisFungsional);

                    if (filter !== "" && !allowed.includes(jenis)) {
                        return;
                    }
                    
                    let namaJabatan = mapJabatan[jenis] || "-";
        
                    let b1 = row.bulan?.[bulanIdx[0]] ?? '-';
                    let b2 = row.bulan?.[bulanIdx[1]] ?? '-';
                    let b3 = row.bulan?.[bulanIdx[2]] ?? '-';

                    let aksi = row.is_locked == 1
                        ? `<span class="btn btn-success btn-sm" title="Ditetapkan sebagi Employee of Quarter">Ditetapkan</span>
                        <button class="btn btn-danger btn-sm"
                            onclick="batalTetapkan(${row.idPegawai})" title="Batalkan Penetapan">Batal</button>`
                        : `<button class="btn btn-warning btn-sm"
                            onclick="tetapkan(${row.idPegawai})" title="Tetapkan sebagai Employee of Quarter">Tetapkan</button>`;

                    html += `
                        <tr>
                            <td>${no++}</td>
                            <td>${row.namaPegawai}</td>
                            <td>${namaJabatan}</td>
                            <td class="text-center">${b1}</td>
                            <td class="text-center">${b2}</td>
                            <td class="text-center">${b3}</td>
                            <td class="text-center">
                                <b>${Math.floor(row.nilaiTriwulan)}</b>
                            </td>
                            <td class="text-center">${aksi}</td>
                        </tr>
                    `;
                });

                $('#tbody-pegawai').html(html);

                initDataTable();
            }
        });
    }

    function tetapkan(idPegawai) {

        let triwulan = $('#Triwulan').val();
        let tahun    = $('#tahun').val();
        let filter   = $('#kelompokJabatan').val() || "all";

        let kategori = "all";
        if (filter === "2") kategori = "ahli";
        if (filter === "3,4") kategori = "terampil";

        if (!triwulan || !tahun) {
            Swal.fire('Oops', 'Triwulan & tahun belum dipilih', 'warning');
            return;
        }

        $.ajax({
            url: "<?= base_url('rekaptriwulan/tetapkanquaeter') ?>",
            type: "POST",
            dataType: "JSON",
            data: {
                idPegawai: idPegawai,
                triwulan: triwulan,
                tahun: tahun,
                kategori: kategori
            },
            success: function(data) {
                if (data.status == 1) {
                    Swal.fire('Berhasil', data.pesan, 'success')
                        .then(() => {
                            loadDataTriwulan();
                        });
                } else {
                    Swal.fire('Gagal', data.pesan, 'error');
                }
            }
        });
    }

    function batalTetapkan(idPegawai) {

        let triwulan = $('#Triwulan').val();
        let tahun    = $('#tahun').val();
        let filter   = $('#kelompokJabatan').val() || "all";

        let kategori = "all";
        if (filter === "2") kategori = "ahli";
        if (filter === "3,4") kategori = "terampil";

        Swal.fire({
            title: 'Yakin?',
            text: 'Penetapan Employee of Quarter akan dibatalkan',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, batalkan',
            cancelButtonText: 'Batal'
        }).then((result) => {

            if (!result.isConfirmed) return;

            $.ajax({
                url: "<?= base_url('rekaptriwulan/batalquarter') ?>",
                type: "POST",
                dataType: "JSON",
                data: {
                    idPegawai: idPegawai,
                    triwulan: triwulan,
                    tahun: tahun,
                    kategori: kategori
                },
                success: function(res) {

                    if (res.status == 1) {
                        Swal.fire('Berhasil', res.pesan, 'success')
                            .then(() => {
                                loadDataTriwulan();
                            });
                    } else {
                        Swal.fire('Gagal', res.pesan, 'error');
                    }

                },
                error: function() {
                    Swal.fire('Oops', 'Terjadi kesalahan server', 'error');
                }
            });

        });
    }



</script>
<?= $this->endSection(); ?>