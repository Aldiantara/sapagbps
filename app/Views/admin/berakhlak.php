<?= $this->extend('admin/tamplate'); ?>
<?= $this->section('content'); ?>
<div class="row" style="background-color: #f1f5f9;">
    <!-- filter bulan dan tahun penilaian berakhlak -->
    <div class="col-md-12" id="filter-bulan-tahun-penilaian">
        <div class="card" style="margin-top: 20px;">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold text-dark">Bulan</label>
                        <select id="bulan" name="bulan" class="form-control fw-semibold"></select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold text-dark">Tahun</label>
                        <select id="tahun" name="tahun" class="form-control fw-semibold"></select>
                    </div>
                    <div class="col-md-4 d-flex align-items-end">
                        <button class="btn btn-primary w-100 fw-semibold mb-1" onclick="loadDataBerAkhlak()">
                            <i class="ti ti-search"></i> Tampilkan
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- <div class="col-md-12" id="filter-bulan-tahun-penilaian">
        <div class="card">
            <div class="row" style="margin-top: 20px;">
                <div class="col-md-4">
                    <label class="form-label fw-semibold text-dark">Bulan</label>
                    <select id="bulan" name="bulan" class="form-control fw-semibold"></select>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold text-dark">Tahun</label>
                    <select id="tahun" name="tahun" class="form-control fw-semibold"></select>
                </div>
                <div class="col-md-4 d-flex align-items-end">
                    <button class="btn btn-primary w-100 fw-semibold mb-1" onclick="loadDataBerAkhlak()">
                        <i class="ti ti-search"></i> Tampilkan
                    </button>
                </div>
            </div>
        </div>
    </div> -->
    <!-- end filter bulan dan tahun penilaian kedisiplinan -->

    <!-- Config table start -->
    <div class="col-sm-12" id="form-tampil-data-penilaian-berakhlak" style="display: none;">
        <div class="card">
            <div class="card-body">
                <table id="res-config" class="display table table-striped table-hover dt-responsive nowrap" style="width: 100%;">
                    <thead>
                        <tr>
                            <th>NO</th>
                            <th>Nama Pegawai</th>
                            <?php foreach ($subkategori as $sub): ?>
                                <th><?= esc($sub['namaSubKategori']) ?></th>
                            <?php endforeach; ?>
                            <th>Nilai Prestasi BerAkhlak</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="tbody-dataBerAkhlak">
                        <!-- data ajax -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <!-- Config table end -->

    <!-- form penilaian -->
    <div class="col-md-12" id="form-tambah-penilaian-berakhlak" style="display: none;">
        <div class="card">
            <div class="card-header">
                <h3>Form Penilaian BerAkhlak Pegawai</h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <form method="POST" id="TambahPenilaian" enctype="multipart/form-data">
                        <input type="hidden" name="idPegawai" id="idPegawai">
                        <input type="hidden" name="bulan_penilaian_berakhalak" id="bulan_penilaian_berakhalak">
                        <input type="hidden" name="tahun_penilaian_berakhalak" id="tahun_penilaian_berakhalak">
                        <div class="form-group">
                            <label for="#" class="form-label">Nip Pegawai</label>
                            <input type="text" class="form-control" name="nipPegawai" id="nipPegawai" autocomplete="nipPegawai" disabled>
                        </div>
                        <div class="form-group">
                            <label for="#" class="form-label">Nama Pegawai</label>
                            <input type="text" class="form-control" name="namaPegawai" id="namaPegawai" autocomplete="namaPegawai" disabled>
                        </div>
                        <?php foreach ($subkategori as $sub): ?>
                            <div class="form-group">
                                <label><?= esc($sub['namaSubKategori']) ?></label>
                                <select
                                    class="form-control"
                                    name="nilai[<?= $sub['idSubKategori'] ?>]">
                                    <option value="">-- Pilih --</option>
                                    <option value="100">Sangat Baik</option>
                                    <option value="99">Baik</option>
                                    <option value="80">Cukup</option>
                                    <option value="70">Kurang</option>
                                    <option value="50">Sangat Kurang</option>
                                </select>
                            </div>
                        <?php endforeach; ?>

                        <div class="form-group">`
                            <button type="submit" id="simpan" class="btn btn-primary mb-4"><i class="fas fa-file-upload"> Submit</i></button>
                            <button type="reset" class="btn btn-danger mb-4" onclick="batalPenilaian()"><i class="fas fa-calendar-times"> Cencel</i></button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- end form penilaian -->
</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script type="text/javascript">
    let table; //fungsi global datatable
    $(document).ready(function() {
        loadPeriode();
    });

    function loadPeriode() {
        $.ajax({
            url: "<?= base_url('berakhlak/getperiode') ?>",
            type: "POST",
            dataType: "JSON",
            success: function(res) {

                const bulanSekarang = new Date().getMonth() + 1;
                const tahunSekarang = new Date().getFullYear();

                const namaBulan = [
                    '', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
                    'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
                ];

                // ================= BULAN (tampil semua) =================
                let optBulan = '<option value="">-- Pilih Bulan --</option>';
                for (let i = 1; i <= 12; i++) {
                    optBulan += `
                    <option value="${i}" ${i == bulanSekarang ? 'selected' : ''}>
                        ${namaBulan[i]}
                    </option>
                `;
                }
                $('#bulan').html(optBulan);

                // ================= TAHUN (dari DB) =================
                let optTahun = '<option value="">-- Pilih Tahun --</option>';
                let tahunAda = false;

                res.tahun.forEach(t => {
                    if (t.tahun == tahunSekarang) tahunAda = true;

                    optTahun += `
                    <option value="${t.tahun}" ${t.tahun == tahunSekarang ? 'selected' : ''}>
                        ${t.tahun}
                    </option>
                `;
                });

                // kalau tahun sekarang BELUM ADA di DB
                if (!tahunAda) {
                    optTahun += `
                    <option value="${tahunSekarang}" selected>
                        ${tahunSekarang}
                    </option>
                `;
                }

                $('#tahun').html(optTahun);
                $('#bulan, #tahun').on('change', function() {
                    loadDataBerAkhlak();
                });

                loadDataBerAkhlak(); //fungsi untuk menampilkan data penilaian bulan dan tahun terpilih
            }
        });
    }

    function loadDataBerAkhlak() {
        let bulan = $('#bulan').val();
        let tahun = $('#tahun').val();

        if (!bulan || !tahun) {
            Swal.fire('Oops', 'Pilih bulan dan tahun dulu!', 'warning');
            return;
        }

        $.ajax({
            url: "<?= base_url('berakhlak/filterdataberakhlak') ?>",
            type: "POST",
            dataType: "JSON",
            data: {
                bulan: bulan,
                tahun: tahun
            },
            success: function(res) {
                $('#form-tampil-data-penilaian-berakhlak').show();
                $('#form-tambah-penilaian-berakhlak').hide();

                let html = '';
                let no = 1;
                let subkategori = <?= json_encode($subkategori) ?>;
                let pegawaiMap = {};

                if (res.data.length === 0) {
                    html = `
                    <tr>
                        <td colspan="8" class="text-center">
                            Belum ada penilaian pada periode ini
                        </td>
                    </tr>`;
                } else {
                    res.data.forEach(row => {
                        let id = row.idPegawai;
                        if (!pegawaiMap[id]) pegawaiMap[id] = {
                            nama: row.namaPegawai,
                            nilai: {},
                            nilaiRekap: row.nilaiRekap
                        };
                        pegawaiMap[id][row.idSubKategori] = row.nilaiInput;
                        pegawaiMap[id]['nilai'][row.idSubKategori] = row.nilaiInput;
                    });
                    for (let id in pegawaiMap) {
                        html += `<tr>
                            <td>${no++}</td>
                            <td>${pegawaiMap[id].nama}</td>`;
                        subkategori.forEach(sub => {
                            let nilai = pegawaiMap[id].nilai[sub.idSubKategori];
                            if (nilai !== undefined && nilai !== null) {
                                // buang desimal dan tambah simbol %
                                nilai = Math.floor(nilai);
                            } else {
                                nilai = '-';
                            }
                            html += `<td>${nilai}</td>`;
                        });
                        html += `<td style="text-align: center;">${pegawaiMap[id].nilaiRekap ? Math.floor(pegawaiMap[id].nilaiRekap) : '-'}</td>`;
                        html += `<td>
                                    <button class="btn btn-warning"
                                        onclick="penilaianPegawai(${id})">
                                        <i class="ti ti-edit" title="Lakukan Penilaian"></i>
                                    </button>
                                </td>`;
                        html += `</tr>`;
                    }
                }
                if ($.fn.DataTable.isDataTable('#res-config')) {
                    $('#res-config').DataTable().destroy();
                }

                $('#tbody-dataBerAkhlak').html(html);

                table = $('#res-config').DataTable({
                    responsive: true,
                    autoWidth: false,
                    pageLength: 10,
                    lengthMenu: [10, 25, 50, 100]
                });

            }
        });
    }

    function batalPenilaian() {
        $('#form-tampil-data-penilaian-berakhlak').show();
        $('#filter-bulan-tahun-penilaian').show();
        $('#form-tambah-penilaian-berakhlak').hide();
    }

    function penilaianPegawai(idPegawai) {
        $('#form-tampil-data-penilaian-berakhlak').hide();
        $('#filter-bulan-tahun-penilaian').hide();
        $('#form-tambah-penilaian-berakhlak').show();
        // console.log(idPegawai);
        $.ajax({
            type: "POST",
            url: "<?= base_url('berakhlak/getpegawaibyid') ?>",
            data: {
                idPegawai: idPegawai
            },
            dataType: "JSON",
            success: function(data) {
                $('#idPegawai').val(data.data.idPegawai);
                $('#nipPegawai').val(data.data.nip);
                $('#namaPegawai').val(data.data.namaPegawai);
            }
        });
    }

    $(document).ready(function() {
        $('#TambahPenilaian').on('submit', function(e) {
            e.preventDefault();

            let bulan = $('#bulan').val();
            let tahun = $('#tahun').val();

            if (!bulan || !tahun) {
                Swal.fire('Peringatan', 'Bulan & Tahun wajib dipilih', 'warning');
                return;
            }

            // inject ke hidden input
            $('#bulan_penilaian_berakhalak').val(bulan);
            $('#tahun_penilaian_berakhalak').val(tahun);

            $.ajax({
                type: "POST",
                url: "<?= base_url('berakhlak/simpanPenilaian') ?>",
                data: $(this).serialize(),
                dataType: "JSON",
                success: function(data) {
                    if (data.status === '1') {
                        Swal.fire({
                            title: 'Berhasil!',
                            text: data.pesan,
                            icon: 'success'
                        }).then(() => {
                            window.location.href = "<?= base_url('berakhlak') ?>";
                        });
                    } else {
                        Swal.fire({
                            title: 'Gagal!',
                            text: data.pesan,
                            icon: 'error'
                        });
                    }
                },
                error: function() {
                    Swal.fire('Error!', 'Terjadi kesalahan server', 'error');
                }
            });
        });
    });
</script>
<?= $this->endSection(); ?>