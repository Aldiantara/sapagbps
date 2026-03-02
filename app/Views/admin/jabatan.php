<?= $this->extend('admin/tamplate') ?>
<?= $this->section('content') ?>
<div class="row">
    <!-- Config table start -->
    <div class="col-sm-12" id="form-tampil-data-jabatan">
        <div class="card">
            <div class="card-header">
                <button type="button" class="btn btn-primary d-inline-flex" onclick="tambahDataJabatan()"><i class="ti ti-plus"></i>Tambah Data</button>
            </div>
            <div class="card-body">
                <table id="res-config" class="display table table-striped table-hover dt-responsive nowrap" style="width: 100%;">
                    <thead>
                        <tr>
                            <th style="text-align: center;">NO</th>
                            <th style="text-align: center;">Nama Jabatan</th>
                            <th style="text-align: center;">Status</th>
                            <th style="text-align: center;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        foreach ($data as $dat) : ?>
                            <tr>
                                <td style="text-align: center;"><?= $no++ ?></td>
                                <td style="text-align: center;"><?= $dat['namaJabatan']; ?></td>
                                <td style="text-align: center;">
                                    <span
                                        class="badge status-toggle <?= ($dat['status'] == 1) ? 'bg-success' : 'bg-danger'; ?>"
                                        data-id="<?= $dat['idJabatan']; ?>"
                                        data-status="<?= $dat['status']; ?>"
                                        title="<?= ($dat['status'] == 1) ? 'Klik Untuk Menonaktifkan' : 'Klik Untuk Mengaktifkan'; ?>"
                                        style="cursor:pointer;">
                                        <?= ($dat['status'] == 1) ? 'Aktif' : 'Non Aktif'; ?>
                                    </span>
                                </td>
                                <td style="text-align: center;">
                                    <button type="button" class="btn btn-warning d-inline-flex" onclick="editData(<?= $dat['idJabatan'] ?>)" title="Edit"><i class="ti ti-edit"></i></button>
                                    <button type="button" class="btn btn-danger d-inline-flex" onclick="hapusData(<?= $dat['idJabatan'] ?>)" title="Hapus"><i class="ti ti-archive"></i></button>
                                </td>
                            </tr>
                        <?php endforeach ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <!-- Config table end -->

    <!-- form input data -->
    <div class="col-md-12" id="form-tambah-data-jabatan" style="display: none;">
        <div class="card">
            <div class="card-header">
                <h3>Tambah Data Jabatan</h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <form method="POST" id="TambahData" enctype="multipart/form-data">
                        <div class="form-group">
                            <label for="#" class="form-label">Nama Jabatan</label>
                            <input class="form-control" name="namaJabatan" id="namaJabatan" placeholder="Input nama jabatan...">
                        </div>
                        <div class="form-group">
                            <label for="#" class="form-label">Status</label>
                            <select name="status" id="status" class="form-control">
                                <option value="" selected disabled>--Pilih--</option>
                                <option value="1">Aktif</option>
                                <option value="0">Non Aktif</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <button type="submit" id="simpan" class="btn btn-primary mb-4"><i class="fas fa-file-upload"> Submit</i></button>
                            <button type="reset" class="btn btn-danger mb-4" onclick="batalTambahDataJabatan()"><i class="fas fa-calendar-times"> Cencel</i></button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- [ form-input data ] end -->

    <!-- [ form-edit data ]  -->
    <div class="col-md-12" id="form-edit-data-jabatan" style="display: none;">
        <div class="card">
            <div class="card-header">
                <h3>Edit Data Jabatan</h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <form method="POST" id="FormEditData" enctype="multipart/form-data">
                        <input type="hidden" id="idJabatan" name="idJabatan">
                        <div class="form-group">
                            <label for="#" class="form-label">Nama Jabatan</label>
                            <input class="form-control" name="namaJabatan2" id="namaJabatan2" placeholder="Input nama jabatan...">
                        </div>
                        <div class="form-group">
                            <label for="#" class="form-label">Status</label>
                            <select name="status2" id="status2" class="form-control">
                                <option value="" selected disabled>--Pilih--</option>
                                <option value="1">Aktif</option>
                                <option value="0">Non Aktif</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <button type="submit" id="update" class="btn btn-primary mb-4"><i class="fas fa-file-upload"> Update</i></button>
                            <button type="reset" class="btn btn-danger mb-4" onclick="batalTambahDataJabatan()"><i class="fas fa-calendar-times"> Cencel</i></button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- [ form-edit data ]  -->
</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script type="text/javascript">
    function tambahDataJabatan() {
        $('#form-tampil-data-jabatan').hide();
        $('#form-tambah-data-jabatan').show();
        $('#form-edit-data-jabatan').hide();
    }

    function batalTambahDataJabatan() {
        $('#form-tampil-data-jabatan').show();
        $('#form-tambah-data-jabatan').hide();
        $('#form-edit-data-jabatan').hide();
    }

    // fungsi jquery ubah status
    $(document).on('click', '.status-toggle', function() {
        let badge = $(this);
        let id = badge.data('id');
        let status = badge.data('status');
        let newStatus = (status == 1) ? 0 : 1;

        $.ajax({
            url: "<?= base_url('/jabatan/ubahStatus'); ?>",
            type: 'POST',
            data: {
                id: id,
                status: newStatus
            },
            success: function() {
                badge.data('status', newStatus);

                if (newStatus == 1) {
                    badge.text('Aktif')
                        .removeClass('bg-danger')
                        .addClass('bg-success');
                } else {
                    badge.text('Non Aktif')
                        .removeClass('bg-success')
                        .addClass('bg-danger');
                }
            }
        });
    });

    // fungsi jquery tambah data jabatan
    $(document).ready(function() {
        $('#TambahData').on('submit', function(e) {
            // console.log('Masukkk!')
            let namaJabatan = $('#namaJabatan').val();
            let status = $('#status').val();

            if (namaJabatan === '') {
                Swal.fire({
                    title: "error!",
                    text: "Nama jabatan harus diisi!",
                    icon: "error",
                    confirmButtonText: 'OK'
                })
                return false;
            }
            e.preventDefault();
            var formData = new FormData(this);
            $.ajax({
                type: 'POST',
                url: '/jabatan/tambahJabatan',
                dataType: 'JSON',
                data: formData,
                cache: false,
                contentType: false,
                processData: false,
                success: function(data) {
                    console.log(data);
                    if (data.status === '1') {
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil',
                            text: data.pesan
                        }).then(() => {
                            window.location.href = "<?= base_url('jabatan') ?>";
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
                        icon: 'error',
                        title: 'Oops...',
                        text: 'Terjadi kesalahan pada server!'
                    });
                }
            });

        });
    });

    // fungsi jquery hapus data jabatan
    function hapusData(idJabatan) {
        // console.log(idJabatan); debug idJabatan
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
                    url: '/jabatan/hapusDataJabatan',
                    dataType: 'JSON',
                    data: {
                        idJabatan: idJabatan
                    },
                    success: function(data) {
                        if (data.status === '1') {
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil',
                                text: data.pesan
                            }).then(() => {
                                window.location.href = "<?= base_url('jabatan') ?>";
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

    // fungsi jquery edit data
    function editData(idJabatan) {
        // console.log('Masuk id Jabatan : ' + idJabatan);
        $.ajax({
            type: 'POST',
            url: '/jabatan/editData',
            dataType: 'JSON',
            data: {
                idJabatan: idJabatan
            },
            success: function(data) {
                // console.log(data);
                if (data.status == true) {
                    // tampil data di form edit 
                    $('#form-tampil-data-jabatan').hide();
                    $('#form-tambah-data-jabatan').hide();
                    $('#form-edit-data-jabatan').show();

                    // isi form dengan data dari database
                    $('#idJabatan').val(data.data.idJabatan)
                    $('#namaJabatan2').val(data.data.namaJabatan)
                    $('#status2').val(data.data.status)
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

    // fungsi jquery update data jabatan 
    $(document).ready(function() {
        $('#FormEditData').on('submit', function(e) {
            // console.log('Masukkk!')
            let idJabtan = $('#idJabatan').val();
            let namaJabatan = $('#namaJabatan2').val();
            let status = $('#status2').val();

            e.preventDefault();
            var formData = new FormData(this);
            $.ajax({
                type: 'POST',
                url: '/jabatan/updatedata',
                dataType: 'JSON',
                data: {
                    'idJabatan': idJabtan,
                    'namaJabatan': namaJabatan,
                    'status': status
                },
                success: function(data) {
                    if (data.status === '1') {
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil',
                            text: data.pesan
                        }).then(() => {
                            window.location.href = "<?= base_url('jabatan') ?>";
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
                        icon: 'error',
                        title: 'Oops...',
                        text: 'Terjadi kesalahan pada server!'
                    });
                }
            })
        });
    });
</script>
<?= $this->endSection(); ?>