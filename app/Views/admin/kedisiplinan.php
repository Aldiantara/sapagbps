<?= $this->extend('admin/tamplate'); ?>
<?= $this->section('content'); ?>
<div class="row" style="background-color: #f1f5f9;">
    <!-- filter bulan dan tahun penilaian kedisiplinan -->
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
                        <button class="btn btn-primary w-100 fw-semibold mb-1" onclick="loadData()">
                            <i class="ti ti-search"></i> Tampilkan
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- end filter bulan dan tahun penilaian kedisiplinan -->

    <!-- Config table start -->
    <div class="col-sm-12" id="form-tampil-data-penilaian-kedisiplinan" style="display: none;">
        <div class="card">
            <div class="card-body">
                <table id="res-config" class="display table table-striped table-hover dt-responsive nowrap" style="width: 100%">
                    <thead>
                        <tr>
                            <th>NO</th>
                            <th>Nama Pegawai</th>
                            <?php foreach ($subkategori as $sub): ?>
                                <th><?= esc($sub['namaSubKategori']) ?></th>
                            <?php endforeach; ?>
                            <th>Nilai Prestasi Kedisiplinan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="tbody-data">
                        <!-- data ajax -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <!-- Config table end -->

    <!-- form penilaian -->
    <div class="col-md-12" id="form-tambah-penilaian-kedisiplinan" style="display: none;">
        <div class="card">
            <div class="card-header">
                <h3>Form Penilaian Kedisiplinan Pegawai</h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <form method="POST" id="TambahPenilaian" enctype="multipart/form-data">
                        <input type="hidden" name="idPegawai" id="idPegawai">
                        <input type="hidden" name="bulan_penilaian" id="bulan_penilaian">
                        <input type="hidden" name="tahun_penilaian" id="tahun_penilaian">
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
                                <label class="form-label"><?= esc($sub['namaSubKategori']) ?></label>

                                <?php if ($sub['kode'] == 'PSKP'): ?>
                                    <select name="<?= $sub['kode'] ?>" id="<?= $sub['kode'] ?>" class="form-control">
                                        <option value="" selected>--Pilih--</option>
                                        <option value="1">Tepat Waktu</option>
                                        <option value="2">Terlambat</option>
                                    </select>
                                <?php else: ?>
                                    <input type="number" class="form-control" name="<?= $sub['kode'] ?>" id="<?= $sub['kode'] ?>" placeholder="Input <?= esc($sub['namaSubKategori']) ?>">
                                <?php endif; ?>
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
            url: "<?= base_url('kedisiplinannilai/getperiode') ?>",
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
                    loadData();
                });

                loadData(); //fungsi untuk menampilkan data penilaian bulan dan tahun terpilih
            }
        });
    }

    function loadData() {
        let bulan = $('#bulan').val();
        let tahun = $('#tahun').val();

        if (!bulan || !tahun) {
            Swal.fire('Oops', 'Pilih bulan dan tahun dulu!', 'warning');
            return;
        }

        $.ajax({
            url: "<?= base_url('kedisiplinannilai/filterdatapenilaian') ?>",
            type: "POST",
            dataType: "JSON",
            data: {
                bulan: bulan,
                tahun: tahun
            },
            success: function(res) {
                $('#form-tampil-data-penilaian-kedisiplinan').show();
                $('#form-tambah-penilaian-kedisiplinan').hide();

                let html = '';
                let no = 1;

                if (res.data.length === 0) {
                    html = `
                    <tr>
                        <td colspan="8" class="text-center">
                            Belum ada penilaian pada periode ini
                        </td>
                    </tr>`;
                } else {
                    res.data.forEach(row => {

                        let kolomNilai = '';

                        res.subkategori.forEach(sk => {
                            let val = row.nilai?.[sk.kode];

                            if (sk.kode === 'PSKP') {
                                if (val == 1) val = 'Tepat Waktu';
                                else if (val == 2) val = 'Terlambat';
                                else val = '-';
                            } else {
                                val = val !== undefined ? Math.floor(val) : '-';
                            }

                            kolomNilai += `<td class="text-center">${val}</td>`;
                        });

                        html += `
                            <tr>
                                <td>${no++}</td>
                                <td>${row.namaPegawai}</td>
                                ${kolomNilai}
                                <td class="text-center">
                                    ${Math.floor(Number(row.nilai_kedisiplinan ?? 100))}
                                </td>
                                <td>
                                    <button class="btn btn-warning"
                                        onclick="penilaianPegawai(${row.idPegawai})">
                                        <i class="ti ti-edit"></i>
                                    </button>
                                </td>
                            </tr>
                        `;
                    });

                }
                if ($.fn.DataTable.isDataTable('#res-config')) {
                    $('#res-config').DataTable().destroy();
                }

                $('#tbody-data').html(html);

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
        $('#filter-bulan-tahun-penilaian').show();
        $('#form-tampil-data-penilaian-kedisiplinan').show();
        $('#form-tambah-penilaian-kedisiplinan').hide();
    }

    function penilaianPegawai(idPegawai) {
        $('#form-tampil-data-penilaian-kedisiplinan').hide();
        $('#filter-bulan-tahun-penilaian').hide();
        $('#form-tambah-penilaian-kedisiplinan').show();
        // console.log(idPegawai);
        $.ajax({
            type: "POST",
            url: "<?= base_url('kedisiplinannilai/getpegawaibyid') ?>",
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
            $('#bulan_penilaian').val(bulan);
            $('#tahun_penilaian').val(tahun);

            $.ajax({
                type: "POST",
                url: "<?= base_url('kedisiplinannilai/simpanpenilaian') ?>",
                data: $(this).serialize(),
                dataType: "JSON",
                success: function(data) {
                    console.log(data);
                    if (data.status === '1') {
                        Swal.fire({
                            title: 'Berhasil!',
                            text: data.pesan,
                            icon: 'success'
                        }).then(() => {
                            window.location.href = "<?= base_url('kedisiplinannilai') ?>";
                        });
                    } else {
                        Swal.fire({
                            title: 'Gagal!',
                            text: data.pesan,
                            icon: 'error'
                        })
                    }
                },
                error: function() {
                    Swal.fire({
                        title: "Gagal!",
                        text: "Terjadi kesalahan pada server",
                        icon: "error",
                        confirmButtonText: "OK"
                    });
                }
            });
        });
    });
</script>

<?= $this->endSection(); ?>