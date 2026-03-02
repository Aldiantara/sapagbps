<?= $this->extend('admin/tamplate'); ?>
<?= $this->section('content'); ?>
<div class="row" style="background-color: #f1f5f9;">
    <div class="col-md-12">
        <div class="card shadow-sm" style="margin-top:20px; border:none; border-radius:12px; overflow:hidden;">
            <!-- Header -->
            <div style=" background: linear-gradient(135deg,#3b82f6,#2563eb); color:#fff; padding:12px 20px; font-weight:600; font-size:16px; letter-spacing:0.5px;">Informasi Pegawai</div>
            <div class="card-body" style="background:#f8fafc;">
                <div class="row">
                    <div class="col-md-4 mb-2">
                        <div style="font-weight:600; color:#64748b;">Nama</div>
                        <div style="font-size:15px;"><?= $data['namaPegawai'] ?></div>
                    </div>
                    <div class="col-md-4 mb-2">
                        <div style="font-weight:600; color:#64748b;">NIP</div>
                        <div style="font-size:15px;"><?= $data['nip'] ?></div>
                    </div>
                    <div class="col-md-4 mb-2">
                        <div style="font-weight:600; color:#64748b;">Jabatan</div>
                        <div style="font-size:15px;"><?= $data['namaJabatan'] ?></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-12">
        <div class="card-body">
            <div class="table-responsive">
                <h5 id="judulHasil" style=" font-family: Oswald; font-weight:600; background:linear-gradient(135deg,#3b82f6,#2563eb); color:#fff; padding:5px; border-radius:4px; margin-bottom:5px; text-align:start;"> </h5>
                <table class="table table-bordered table-striped" style="width:100%">
                    <thead class="table-light" id="pegawaiHeader">
                        <!-- // data ajax -->
                    </thead>
                    <tbody id="nilaiPegawai">
                        <!-- // data ajax -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
<style>
    .table-responsive {
        overflow-x: auto;
        width: fit-content;
    }
</style>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script type="text/javaScript">
    // function initDataTable() {

    //     if ($.fn.DataTable.isDataTable('#table-dataTahunan')) {
    //         $('#table-dataTahunan').DataTable().clear().destroy();
    //     }

    //     $('#table-dataTahunan').DataTable({
    //         scrollY: '300px',
    //         scrollX: true,
    //         scrollCollapse: true,
    //         paging: false,
    //         columnDefs: [{
    //             targets: [0, 5],
    //             className: 'text-center'
    //         }],
    //         fixedColumns: {
    //             leftColumns: 1,
    //             rightColumns: 1
    //         }
    //     });
    // }
    // $(document).ready(function () {
    //     initDataTable();
    // });
    const sekarang = new Date();

    // set ke bulan lalu
    const bulanLalu = new Date(sekarang.getFullYear(), sekarang.getMonth() - 1, 1);

    // format Indonesia
    const bulan = bulanLalu.toLocaleString('id-ID', { month: 'long' });
    const tahun = bulanLalu.getFullYear();

    document.getElementById("judulHasil").innerText =
    `Penilaian Kinerja Bulan ${bulan} Tahun ${tahun}`;

    $(document).ready(function() {
        // Ambil data hasil penilaian bulanan
        $.ajax({
            url: '<?= base_url('hasilPenilaian/gethasilpenilaianpegawai') ?>',
            method: 'Post',
            dataType: 'json',
            success: function(response) {
                // console.log(response);
                const header = response.header;
                const data   = response.data;

                let totalKolom = 3;

                let headerHtml = '';
                let bodyHtml   = '';

                headerHtml += `<tr>`;

                header.forEach(k => {
                    headerHtml += `<th colspan="${k.indikator.length + 1}" style="text-align: center;">
                        ${k.namaKategori}
                    </th>`;
                });

                headerHtml += `</tr><tr>`;

                header.forEach(k => {
                    k.indikator.forEach(i => {
                        headerHtml += `<th style="text-align: center;">${i.namaSubKategori}</th>`;
                    });

                    headerHtml += `<th style="text-align: center;">Nilai ${k.namaKategori}</th>`;
                });

                headerHtml += `</tr>`;

                if (data.length === 0) {

                    bodyHtml += `
                        <tr>
                            <td colspan="${totalKolom}" class="text-center">
                                Tidak ada data
                            </td>
                        </tr>
                    `;

                } else {

                    data.forEach(row => {

                        bodyHtml += `<tr>`;

                        header.forEach(k => {

                            k.indikator.forEach(i => {
                                let nilaiInput = row['sub_' + i.idSubKategori] ?? 0;
                                bodyHtml += `<td style="text-align: center;">${Math.floor(nilaiInput)}</td>`;
                            });

                            let nilaiRekap = row['rekap_' + k.idKategori] ?? 0;

                            bodyHtml += `
                                <td class="fw-bold bg-light" style="text-align:center;">
                                    ${Math.floor(Number(nilaiRekap) || 0)}
                                </td>
                            `;
                        });

                        bodyHtml += `</tr>`;
                    });
                }
                $('#pegawaiHeader').html(headerHtml);
                $('#nilaiPegawai').html(bodyHtml);
            },
            error: function(xhr, status, error) {
                console.error('Error fetching data:', error);
                Swal.fire('Error', 'Terjadi Kesalahan Pada Server.', 'error');
            }
        });
    });
</script>
<?= $this->endSection(); ?>