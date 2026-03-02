<?= $this->extend('admin/tamplate'); ?>
<?= $this->section('content'); ?>
<div class="row">
    <!-- Config table start -->
    <div class="col-sm-12" id="form-tampil-data-SubIndikator">
        <div class="card">
            <div class="card-header">
                <button type="button" class="btn btn-primary d-inline-flex" onclick="tambahDataAturan()"><i class="ti ti-plus"></i>Tambah Aturan</button>
                <!-- <button type="button" class="btn btn-secondary d-inline-flex-end" onclick="cetakDataSubIndikator()"><i class="ti ti-arrow-left"></i>Cetak</button>
                <button type="button" class="btn btn-secondary d-inline-flex" onclick="cetakDataSubIndikator()"><i class="ti ti-arrow-left"></i>fite</button> -->
            </div>

            <div class="card-body">
                <table id="res-config" class="display table table-striped table-hover dt-responsive nowrap" style="width: 100%">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Sub Indikator</th>
                            <th>Aturan</th>
                            <th>Nilai</th>
                            <th>Keterangan</th>
                            <th style="text-align: center;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        foreach ($dataAturan as $row) : ?>
                            <tr>
                                <td style="text-align: center;"><?= $no++ ?></td>
                                <td><?= $row['namaSubKategori']; ?></td>
                                <td><?= $row['aturan']; ?></td>
                                <td><?= number_format($row['nilai'], 0, ',', '.') ?></td>
                                <td><?= $row['keterangan']; ?></td>
                                <td style="text-align: center;">
                                    <button type="button" class="btn btn-warning d-inline-flex" onclick="editData(<?= $row['idAturan'] ?>)" title="Edit"><i class="ti ti-edit"></i></button>
                                    <button type="button" class="btn btn-danger d-inline-flex" onclick="hapusData(<?= $row['idAturan'] ?>)" title="Hapus"><i class="ti ti-archive"></i></button>
                                </td>
                            </tr>
                        <?php endforeach ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <!-- Config table end -->
    <!-- form Tambah data -->
    <div class="col-md-12" id="form-tambah-data-Aturan" style="display: none;">
        <div class="card">
            <div class="card-header">
                <h3>Tambah Data Aturan Indikator Penilaian</h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <form method="POST" id="TambahDataAturan" enctype="multipart/form-data">
                        <input type="hidden" name="idAturan" id="idAturan">
                        <div class="form-group">
                            <label for="#" class="form-label">Nama Indikator</label>
                            <select name="subIndikator" id="subIndikator" class="form-control"></select>
                        </div>
                        <div class="form-group">
                            <label for="#" class="form-label">Aturan penilaian</label>
                            <input type="text" class="form-control" name="aturanPenilaian" id="aturanPenilaian" placeholder="contoh Aturan : kjk >= 3">
                        </div>
                        <div class="form-group">
                            <label for="#" class="form-label">Nilai</label>
                            <input type="number" class="form-control" name="nilai" id="nilai" placeholder="Input nilai dari aturan">
                        </div>
                        <div class="form-group">
                            <label for="#" class="form-label">Keterangan</label>
                            <input type="text" class="form-control" name="keterangan" id="keterangan" placeholder="Input keterangan aturan...">
                        </div>
                        <div class="form-group">
                            <button type="submit" id="simpan" class="btn btn-primary mb-4"><i class="fas fa-file-upload"> Submit</i></button>
                            <button type="reset" class="btn btn-danger mb-4" onclick="batalTambahAturan()"><i class="fas fa-calendar-times"> Cencel</i></button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- [ form-input data ] end -->

    <!-- form update data -->
    <div class="col-md-12" id="form-update-data-Aturan" style="display: none;">
        <div class="card">
            <div class="card-header">
                <h3>Tambah Data Aturan Indikator Penilaian</h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <form method="POST" id="UpdateDataAturan" enctype="multipart/form-data">
                        <input type="hidden" name="idAturan2" id="idAturan2">
                        <div class="form-group">
                            <label for="#" class="form-label">Nama Indikator</label>
                            <select name="subIndikator2" id="subIndikator2" class="form-control"></select>
                        </div>
                        <div class="form-group">
                            <label for="#" class="form-label">Aturan penilaian</label>
                            <input type="text" class="form-control" name="aturanPenilaian2" id="aturanPenilaian2" placeholder="Input nama jabatan...">
                        </div>
                        <div class="form-group">
                            <label for="#" class="form-label">Nilai</label>
                            <input type="number" class="form-control" name="nilai2" id="nilai2" placeholder="Input nilai dari aturan">
                        </div>
                        <div class="form-group">
                            <label for="#" class="form-label">Keterangan</label>
                            <input type="text" class="form-control" name="keterangan2" id="keterangan2" placeholder="Input nama jabatan...">
                        </div>
                        <div class="form-group">
                            <button type="submit" id="simpan" class="btn btn-primary mb-4"><i class="fas fa-file-upload"> Update</i></button>
                            <button type="reset" class="btn btn-danger mb-4" onclick="batalTambahAturan()"><i class="fas fa-calendar-times"> Cencel</i></button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- [ form-update data ] end -->
</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script type="text/javascript">
    function batalTambahAturan() {
        $('#form-tampil-data-SubIndikator').show();
        $('#form-tambah-data-Aturan').hide();
        $('#form-update-data-Aturan').hide();
    }
    // fungsi untuk ambil data sub indikator
    function loadSubKategori(selectId, selectedId = null) {
        $.ajax({
            type: 'POST',
            url: '/aturansubindikator/getdatasubindikator',
            dataType: 'JSON',
            success: function(res) {
                if (res.status === '1') {
                    $(selectId).empty().append('<option value="">-- Pilih --</option>');

                    $.each(res.data, function(i, item) {
                        let selected = (item.idSubKategori == selectedId) ? 'selected' : '';
                        $(selectId).append(
                            `<option value="${item.idSubKategori}" ${selected}>${item.namaSubKategori + ' / Kode : ' + item.kode}</option>`
                        );
                    });
                }
            }
        });
    }

    function tambahDataAturan() {
        $('#form-tampil-data-SubIndikator').hide();
        $('#form-tambah-data-Aturan').show();
        loadSubKategori('#subIndikator');
    }

    $(document).ready(function(e) {
        $('#TambahDataAturan').submit(function(e) {
            e.preventDefault();

            let idAturan = $('#idAturan').val();
            let subIndikator = $('#subIndikator').val();
            let aturanPenilaian = $('#aturanPenilaian').val();
            let nilai = $('#nilai').val();
            let keterangan = $('#keterangan').val();

            if (subIndikator === '') {
                Swal.fire({
                    title: 'Oopss',
                    text: 'field sub indikator harus diisi !!',
                    icon: 'error'
                });
                return falsse;
            }
            if (aturanPenilaian === '') {
                Swal.fire({
                    title: 'Oopss',
                    text: 'field aturan penilaian harus diisi !!',
                    icon: 'error'
                });
                return falsse;
            }
            if (nilai === '') {
                Swal.fire({
                    title: 'Oopss',
                    text: 'field nilai penilaian harus diisi !!',
                    icon: 'error'
                });
                return falsse;
            }
            if (keterangan === '') {
                Swal.fire({
                    title: 'Oopss',
                    text: 'field keterangan penilaian harus diisi !!',
                    icon: 'error'
                });
                return falsse;
            }

            let formData = new FormData(this);
            $.ajax({
                type: 'POST',
                url: '<?= base_url('aturansubindikator/simpanaturan') ?>',
                dataType: 'JSON',
                data: formData,
                processData: false,
                contentType: false,
                success: function(data) {
                    if (data.status === '1') {
                        Swal.fire({
                            title: 'Berhasil',
                            text: data.pesan,
                            icon: 'success'
                        }).then(() => {
                            window.location.reload("<?= base_url('aturansubindikator') ?>");
                        });
                    } else {
                        Swal.fire({
                            title: 'Gagal',
                            text: data.pesan,
                            icon: 'error'
                        });
                    }
                },
                error: function(xhr, ajaxOptions, thrownError) {
                    Swal.fire({
                        title: "Oops!",
                        text: "Terjadi kesalahan pada server.",
                        icon: "error",
                        confirmButtonText: 'OK'
                    });
                }
            })

        });
    });

    function hapusData(idAturan) {
        Swal.fire({
            title: "Konfirmasi",
            text: "Apakah Anda yakin untuk menghapus data ini?",
            icon: "warning",
            confirmButtonText: "OK",
            cancelButtonText: "Batal",
            showCancelButton: true
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    type: 'POST',
                    url: '/aturansubindikator/hapusdataaturan',
                    dataType: 'JSON',
                    data: {
                        idAturan: idAturan
                    },
                    success: function(data) {
                        if (data.status === '1') {
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil',
                                text: data.pesan
                            }).then(() => {
                                window.location.href = "<?= base_url('aturansubindikator') ?>";
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal',
                                text: data.pesan
                            });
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
            }
        });
    }

    // fungsi jquery edit data Aturan
    function editData(idAturan) {
        $.ajax({
            type: 'POST',
            url: '/aturansubindikator/editdataaturan',
            data: {
                idAturan: idAturan
            },
            dataType: 'JSON',
            success: function(data) {
                if (data.status === '1') {
                    // let data = data.data;
                    $('#form-tampil-data-SubIndikator').hide();
                    $('#form-tambah-data-Aturan').hide();
                    $('#form-update-data-Aturan').show();

                    $('#idAturan2').val(data.data.idAturan);
                    loadSubKategori('#subIndikator2', data.data.idSubKategori);
                    $('#aturanPenilaian2').val(data.data.aturan);
                    $('#nilai2').val(Math.trunc(Number(data.data.nilai)));
                    $('#keterangan2').val(data.data.keterangan);

                } else {
                    Swal.fire({
                        title: "Gagal!",
                        text: data.pesan,
                        icon: "error",
                        confirmButtonText: 'OK'
                    });
                }
            },
            error: function(xhr, ajaxOptions, thrownError) {
                Swal.fire({
                    title: "Oops!",
                    text: "Terjadi kesalahan pada server.",
                    icon: "error",
                    confirmButtonText: 'OK'
                });
            }
        });
    }

    $(document).ready(function() {
        $('#UpdateDataAturan').submit(function(e) {

            e.preventDefault();
            var formData = new FormData(this);

            $.ajax({
                type: 'POST',
                url: "/aturansubindikator/updatedataaturan",
                data: formData,
                processData: false,
                contentType: false,
                dataType: 'JSON',
                success: function(data) {
                    if (data.status == '1') {
                        Swal.fire({
                            title: "Berhasil!",
                            text: data.pesan,
                            icon: "success",
                            confirmButtonText: 'OK'
                        }).then(() => {
                            window.location.reload("<?= base_url('aturansubindikator') ?>");
                        });
                    } else {
                        Swal.fire({
                            title: "Gagal!",
                            text: data.pesan,
                            icon: "error",
                            confirmButtonText: 'OK'
                        });
                    }
                },
                error: function(xhr, ajaxOptions, thrownError) {
                    Swal.fire({
                        title: "Oops!",
                        text: "Terjadi kesalahan pada server.",
                        icon: "error",
                    })
                }
            });
        });
    });
</script>
<?= $this->endSection(); ?>