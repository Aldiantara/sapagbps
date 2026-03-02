<?= $this->extend('admin/tamplate'); ?>
<?= $this->section('content'); ?>
<div class="row" style="background-color: #f1f5f9;">
    <!-- filter bulan dan tahun rekap bulanan -->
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
    <div class="col-sm-12" id="form-tampil-data-penilaian-kedisiplinan">
        <div class="card">
            <div class="card-body">
                <table id="res-config" class="display table table-striped table-hover dt-responsive nowrap" style="width: 100%">
                    <thead>
                        <tr>
                            <th>NO</th>
                            <th>Nama Pegawai</th>
                            <?php foreach ($data as $row) : ?>
                                <th><?= esc($row['namaKategori']) ?></th>
                            <?php endforeach; ?>
                            <th>Nilai Prestasi Kinerja Bulanan</th>
                            <!-- <th>Aksi</th> -->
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
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script type="text/javaScript">
    let table; //fungsi global datatable

    $(document).ready(function() {
        loadPeriode();
    });

    function loadPeriode() {
        $.ajax({
            url: "<?= base_url('rekapbulanan/getperiode') ?>",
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
                $('#bulan, #tahun').on('change', function () {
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
            url: "<?= base_url('rekapbulanan/getdatapenilaian') ?>",
            type: "POST",
            dataType: "JSON",
            data: { bulan, tahun },
            success: function(res) {
                // console.log(res); //debugingg
                if (!res.data || res.data.length === 0) {
                    $('#tbody-data').html(
                        `<tr><td colspan="7" class="text-center">Belum ada data Bulan ini</td></tr>`
                    );
                    return;
                }
                
                if (res.status != 1) {
                    Swal.fire('Oops', res.pesan, 'warning');
                    return;
                }

                let html = '';
                let no = 1;

                // ambil nama kategori dari master
                let kategori = res.kategori.map(k => k.namaKategori);

                res.data.forEach(row => {
                    let kolom = [];
                    kolom.push(`<td class="text-center">${no++}</td>`);
                    kolom.push(`<td>${row.namaPegawai}</td>`);

                kategori.forEach(k => {
                        let nilai = row.kategori?.[k];
                        kolom.push(`
                            <td class="text-center">
                                ${Number.isFinite(Number(nilai)) ? Math.floor(nilai) : '-'}
                            </td>
                        `);
                    });

                    kolom.push(`<td class="text-center" ><strong>${Math.floor(row.nilaiBulan)}</strong></td>`);
                    // kolom.push(`<td class="text-center"><button class="btn btn-sm btn-info">Detail</button></td>`);

                    html += `<tr>${kolom.join('')}</tr>`;
                });

                if ($.fn.DataTable.isDataTable('#res-config')) {
                    $('#res-config').DataTable().destroy();
                }

                $('#tbody-data').html(html);

                $('#res-config').DataTable({
                    responsive: true,
                    autoWidth: false,
                    pageLength: 10,
                    lengthMenu: [10, 25, 50, 100]
                });
            }
        });
    }


</script>

<?= $this->endSection(); ?>