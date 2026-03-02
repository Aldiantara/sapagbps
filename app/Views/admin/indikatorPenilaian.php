<?= $this->extend('admin/tamplate') ?>
<?= $this->section('content') ?>
<div class="row">
    <!-- Config table start -->
    <div class="col-sm-12" id="form-tampil-data-Indikator">
        <div class="card">
            <div class="card-header">
                <button type="button" class="btn btn-primary d-inline-flex" onclick="tambahDataIndikator()"><i class="ti ti-plus"></i>Tambah Data</button>
                <!-- <button type="button" class="btn btn-secondary d-inline-flex-end" onclick="cetakDataIndikator()"><i class="ti ti-arrow-left"></i>Cetak</button>
                <button type="button" class="btn btn-secondary d-inline-flex" onclick="cetakDataIndikator()"><i class="ti ti-arrow-left"></i>fite</button> -->
            </div>

            <div class="card-body">
                <table id="res-config" class="display table table-striped table-hover dt-responsive nowrap" style="width: 100%">
                    <thead>
                        <tr style="align-items: center;">
                            <th>NO</th>
                            <th>Id Kategori</th>
                            <th>KODE</th>
                            <th>Nama Indikator</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1;
                        foreach ($dataIndikator as $row) : ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td><?= $row['idKategori']; ?></td>
                                <td><?= $row['kode']; ?></td>
                                <td><?= $row['namaKategori']; ?></td>
                                <td style="align-items: center;">
                                    <span
                                        class="badge status-toggle <?= ($row['status'] == 1) ? 'bg-success' : 'bg-danger'; ?>"
                                        data-id="<?= $row['idKategori']; ?>"
                                        data-status="<?= $row['status']; ?>"
                                        title="<?= ($row['status'] == 1) ? 'Klik Untuk Menonaktifkan' : 'Klik Untuk Mengaktifkan'; ?>"
                                        style="cursor:pointer;">
                                        <?= ($row['status'] == 1) ? 'Aktif' : 'Non Aktif'; ?>
                                    </span>
                                </td>
                                <td style="align-items: center;">
                                    <button type="button" class="btn btn-warning d-inline-flex" onclick="editDataIndikator(<?= $row['idKategori'] ?>)" title="Edit"><i class="ti ti-edit"></i></button>
                                    <button type="button" class="btn btn-danger d-inline-flex" onclick="hapusData(<?= $row['idKategori'] ?>)" title="Hapus"><i class="ti ti-archive"></i></button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <!-- Config table end -->
    <!-- form Tambah data -->
    <div class="col-md-12" id="form-tambah-data-Indikator" style="display: none;">
        <div class="card">
            <div class="card-header">
                <h3>Tambah Data Indikator</h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <form method="POST" id="TambahDataIndikator" enctype="multipart/form-data">
                        <input type="hidden" name="idKategori" id="idKategori">
                        <div class="form-group">
                            <label for="#" class="form-label">Kode Indikator</label>
                            <input class="form-control" name="kodeIndikator" id="kodeIndikator" placeholder="Input nama jabatan...">
                        </div>
                        <div class="form-group">
                            <label for="#" class="form-label">Nama Indikator</label>
                            <input class="form-control" name="namaIndikator" id="namaIndikator" placeholder="Input nama jabatan...">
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
                            <button type="reset" class="btn btn-danger mb-4" onclick="batalTambahDataIndikator()"><i class="fas fa-calendar-times"> Cencel</i></button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- [ form-input data ] end -->

    <!-- form update data -->
    <div class="col-md-12" id="form-update-data-Indikator" style="display: none;">
        <div class="card">
            <div class="card-header">
                <h3>Update Data Indikator</h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <form method="POST" id="UpdateDataIndikator" enctype="multipart/form-data">
                        <input type="hidden" name="idKategori2" id="idKategori2">
                        <div class="form-group">
                            <label for="#" class="form-label">Kode Indikator</label>
                            <input class="form-control" name="kodeIndikator2" id="kodeIndikator2" placeholder="Input nama jabatan...">
                        </div>
                        <div class="form-group">
                            <label for="#" class="form-label">Nama Indikator</label>
                            <input class="form-control" name="namaIndikator2" id="namaIndikator2" placeholder="Input nama jabatan...">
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
                            <button type="reset" class="btn btn-danger mb-4" onclick="batalTambahDataIndikator()"><i class="fas fa-calendar-times"> Cencel</i></button>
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
    function tambahDataIndikator() {
        $('#form-tampil-data-Indikator').hide();
        $('#form-tambah-data-Indikator').show();
        $('#form-update-data-Indikator').hide();
    }

    function batalTambahDataIndikator() {
        $('#form-tampil-data-Indikator').show();
        $('#form-tambah-data-Indikator').hide();
        $('#form-update-data-Indikator').hide();
    }

    // fungsi jquery ubah status
    $(document).on('click', '.status-toggle', function() {
        let badge = $(this);
        let id = badge.data('id');
        let status = badge.data('status');
        let newStatus = (status == 1) ? 0 : 1;

        $.ajax({
            url: "<?= base_url('/indikatorpenilaian/ubahstatus'); ?>",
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

    //fungsi jquery tambah data indikator penilaian
    $(document).ready(function() {
        $('#TambahDataIndikator').on('submit', function(e) {
            // console.log('masukkkk');
            let kodeIndikator = $('#kodeIndikator').val();
            let namaIndikator = $('#namaIndikator').val();
            let status = $('#status').val();

            // validasi inputan
            if (kodeIndikator === '') {
                Swal.fire({
                    title: "error!",
                    text: "Field Kode indikatorn harus diisi!",
                    icon: "error",
                    confirmButtonText: 'OK'
                })
                return false;
            }
            if (namaIndikator === '') {
                Swal.fire({
                    title: "error!",
                    text: "Field Nama indikator harus diisi!",
                    icon: "error",
                    confirmButtonText: 'OK'
                })
                return false;
            }
            if (status === '') {
                Swal.fire({
                    title: "error!",
                    text: "Field Status harus diisi!",
                    icon: "error",
                    confirmButtonText: 'OK'
                })
                return false;
            }
            e.preventDefault();
            var formData = new FormData(this);
            $.ajax({
                type: 'POST',
                url: '<?= base_url('/indikatorpenilaian/tambahdataindikator') ?>',
                dataType: 'JSON',
                data: formData,
                cache: false,
                contentType: false,
                processData: false,
                success: function(data) {
                    if (data.status === '1') {
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil',
                            text: data.pesan
                        }).then(() => {
                            window.location.href = "<?= base_url('indikatorpenilaian') ?>";
                        });
                    } else {
                        Swal.fire({
                            icon: 'success',
                            title: 'Gagal',
                            text: data.pesan
                        })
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

        })
    });

    // fungsi jquery hapus data kategori
    function hapusData(idKategori) {
        // console.log('ini id Kategori broo ' + idKategori); debug id kategori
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
                    url: '/indikatorpenilaian/hapusdataindikator',
                    dataType: 'JSON',
                    data: {
                        idKategori: idKategori
                    },
                    success: function(data) {
                        if (data.status === '1') {
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil',
                                text: data.pesan
                            }).then(() => {
                                window.location.href = "<?= base_url('indikatorpenilaian') ?>";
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

    // fungsi jquery edit data indikator penilaian
    function editDataIndikator(idKategori2) {
        $.ajax({
            type: 'POST',
            url: '/indikatorpenilaian/getdataindikator',
            dataType: 'JSON',
            data: {
                idKategori2: idKategori2
            },
            success: function(data) {
                if (data.status === '1') {
                    //tampilkan form edit data 
                    $('#form-tampil-data-Indikator').hide();
                    $('#form-tambah-data-Indikator').hide();
                    $('#form-update-data-Indikator').show();

                    //isi data ke form edit
                    $('#idKategori2').val(data.data.idKategori);
                    $('#kodeIndikator2').val(data.data.kode);
                    $('#namaIndikator2').val(data.data.namaKategori);
                    $('#status2').val(data.data.status);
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

    //fungsi jquery update data indikator penilaian
    $(document).ready(function() {
        $('#UpdateDataIndikator').on('submit', function(e) {
            let id
            e.preventDefault();
            var formData = new FormData(this);
            $.ajax({
                type: 'POST',
                url: '<?= base_url('/indikatorpenilaian/updatedataindikator') ?>',
                dataType: 'JSON',
                data: formData,
                cache: false,
                contentType: false,
                processData: false,
                success: function(data) {
                    if (data.status === '1') {
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil',
                            text: data.pesan
                        }).then(() => {
                            window.location.href = "<?= base_url('indikatorpenilaian') ?>";
                        });
                    } else {
                        Swal.fire({
                            icon: 'success',
                            title: 'Gagal',
                            text: data.pesan
                        })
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

        })
    });
</script>
<?= $this->endSection() ?>