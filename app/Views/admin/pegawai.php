<?= $this->extend('admin/tamplate') ?>
<?= $this->section('content') ?>
<div class="row">
    <!-- Config table start -->
    <div class="col-sm-12" id="form-tampil-data-pegawai">
        <div class="card">
            <div class="card-header">
                <button type="button" class="btn btn-primary d-inline-flex" onclick="tambahDataPegawai()"><i class="ti ti-plus"></i>Tambah Data</button>
            </div>
            <div class="card-body">
                <table id="res-config" class="display table table-striped table-hover dt-responsive nowrap" style="width: 100%">
                    <thead>
                        <tr>
                            <th>NO</th>
                            <th>Profil Pegawai</th>
                            <th>NIP Pegawai</th>
                            <th>Nama Pegawai</th>
                            <th>Jabatan</th>
                            <th>Golongan</th>
                            <th>Klompok Jabatan </th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        foreach ($pegawai as $data) : ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td style="text-align: center">
                                    <img align="center" style="height: 80px; width: 60px;" src="<?= base_url('gambar/' . $data['sampul']) ?>">
                                </td>
                                <td><?= $data['nip']; ?></td>
                                <td><?= $data['namaPegawai']; ?></td>
                                <td><?= $data['namaJabatan']; ?></td>
                                <td><?= $data['golongan']; ?></td>
                                <td style="text-align: center;">
                                    <?php $klompokJabatan = $data['jenisFungsional'];
                                    if ($klompokJabatan == 0) {
                                        echo "Petugas";
                                    } elseif ($klompokJabatan == 1) {
                                        echo "Ahli Muda";
                                    } elseif ($klompokJabatan == 2) {
                                        echo "Ahli Pertama";
                                    } elseif ($klompokJabatan == 3) {
                                        echo "Trampil";
                                    } elseif ($klompokJabatan == 4) {
                                        echo "PPPK";
                                    } else {
                                        echo "Tidak ada kelompok jabatan ini !";
                                    }
                                    ?>
                                </td>
                                <td style="text-align: center;">
                                    <span
                                        class="badge status-toggle <?= ($data['status'] == 1) ? 'bg-success' : 'bg-danger'; ?>"
                                        data-id="<?= $data['idPegawai']; ?>"
                                        data-status="<?= $data['status']; ?>"
                                        title="<?= ($data['status'] == 1) ? 'Klik Untuk Menonaktifkan' : 'Klik Untuk Mengaktifkan'; ?>"
                                        style="cursor:pointer;">
                                        <?= ($data['status'] == 1) ? 'Aktif' : 'Non Aktif'; ?>
                                    </span>
                                </td>
                                <td>
                                    <button type="button" class="btn btn-warning d-inline-flex" onclick="editData(<?= $data['idPegawai'] ?>)" title="Edit"><i class="ti ti-edit"></i></button>
                                    <button type="button" class="btn btn-danger d-inline-flex" onclick="hapusDataPegawai(<?= $data['idPegawai'] ?>)" title="Hapus"><i class="ti ti-archive"></i></button>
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
    <div class="col-md-12" id="form-tambah-data-pegawai" style="display: none;">
        <div class="card">
            <div class="card-header">
                <h3>Tambah Data Pegawai</h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <form method="POST" id="TambahData" enctype="multipart/form-data">
                        <input type="hidden" name="idPegawai" id="idPegawai">
                        <div class="form-group">
                            <label for="#" class="form-label">NIP</label>
                            <input class="form-control" name="nip" id="nip" placeholder="Input nama jabatan...">
                        </div>
                        <div class="form-group">
                            <label for="#" class="form-label">Nama pegawai</label>
                            <input class="form-control" name="namaPegawai" id="namaPegawai" placeholder="Input nama jabatan...">
                        </div>
                        <div class="form-group">
                            <label for="#" class="form-label">Profil Pegawai</label>
                            <input class="form-control" type="file" name="sampul" id="sampul" multiple>
                        </div>
                        <div class="form-group">
                            <label for="#" class="form-label">Jabatan</label>
                            <select name="Jabatan" id="Jabatan" class="form-control"></select>
                        </div>
                        <div class="form-group">
                            <label for="#" class="form-label">Golongan</label>
                            <input class="form-control" name="golongan" id="golongan" placeholder="Input nama jabatan...">
                        </div>
                        <div class="form-group">
                            <label for="#" class="form-label">Jenis Fungsional</label>
                            <select name="fungsional" id="fungsional" class="form-control">
                                <option value="" selected disabled>--Pilih--</option>
                                <option value="0">Petugas</option>
                                <option value="1">Ahli Muda</option>
                                <option value="2">Ahli Pertama</option>
                                <option value="3">Trampil</option>
                                <option value="4">PPPK</option>
                            </select>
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
                            <button type="reset" class="btn btn-danger mb-4" onclick="batalTambahDataPegawai()"><i class="fas fa-calendar-times"> Cencel</i></button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- [ form-input data ] end -->

    <!-- form update data -->
    <div class="col-md-12" id="form-update-data-pegawai" style="display: none;">
        <div class="card">
            <div class="card-header">
                <h3>Update Data Pegawai</h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <form method="POST" id="UpdateData" enctype="multipart/form-data">
                        <input type="hidden" name="idPegawai2" id="idPegawai2">
                        <div class="form-group">
                            <label for="#" class="form-label">NIP</label>
                            <input class="form-control" name="nip2" id="nip2" placeholder="Input nama jabatan...">
                        </div>
                        <div class="form-group">
                            <label for="#" class="form-label">Nama pegawai</label>
                            <input class="form-control" name="namaPegawai2" id="namaPegawai2" placeholder="Input nama jabatan...">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Profil Pegawai</label>
                            <input class="form-control" type="file" name="sampul2" id="sampul2">

                            <input type="hidden" name="sampul_lama" id="sampul_lama">
                            <div class="form-text">
                                File saat ini:
                                <span id="namaFileSampul" class="fw-semibold text-primary"></span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="#" class="form-label">Jabatan</label>
                            <select name="Jabatan2" id="Jabatan2" class="form-control"></select>
                        </div>
                        <div class="form-group">
                            <label for="#" class="form-label">Golongan</label>
                            <input class="form-control" name="golongan2" id="golongan2" placeholder="Input nama jabatan...">
                        </div>
                        <div class="form-group">
                            <label for="#" class="form-label">Kelompok Jabatan</label>
                            <select name="fungsional2" id="fungsional2" class="form-control">
                                <option value="" selected disabled>--Pilih--</option>
                                <option value="0">Petugas</option>
                                <option value="1">Ahli Muda</option>
                                <option value="2">Ahli Pertama</option>
                                <option value="3">Trampil</option>
                                <option value="4">PPPK</option>
                            </select>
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
                            <button type="submit" id="simpan" class="btn btn-primary mb-4"><i class="fas fa-file-upload"> Update</i></button>
                            <button type="reset" class="btn btn-danger mb-4" onclick="batalTambahDataPegawai()"><i class="fas fa-calendar-times"> Cencel</i></button>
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
    function batalTambahDataPegawai() {
        $('#form-tampil-data-pegawai').show();
        $('#form-tambah-data-pegawai').hide();
        $('#form-update-data-pegawai').hide();
    }

    // fungsi jquery ubah status
    $(document).on('click', '.status-toggle', function() {
        let badge = $(this);
        let id = badge.data('id');
        let status = badge.data('status');
        let newStatus = (status == 1) ? 0 : 1;

        $.ajax({
            url: "<?= base_url('/datapegawai/ubahstatus'); ?>",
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

    // fungsi untuk ambil data jabatan
    function loadJabatan(selectId, selectedId = null) {
        $.ajax({
            type: 'POST',
            url: '/datapegawai/getdataJabatan',
            dataType: 'JSON',
            success: function(res) {
                if (res.status === '1') {
                    $(selectId).empty().append('<option value="">-- Pilih --</option>');

                    $.each(res.data, function(i, item) {
                        let selected = (item.idJabatan == selectedId) ? 'selected' : '';
                        $(selectId).append(
                            `<option value="${item.idJabatan}" ${selected}>${item.namaJabatan}</option>`
                        );
                    });
                }
            }
        });
    }
    //fungsi untuk mengisi form input jabatan
    function tambahDataPegawai() {
        // console.log('masuk');
        $('#form-tampil-data-pegawai').hide();
        $('#form-update-data-pegawai').hide();
        $('#form-tambah-data-pegawai').show();

        loadJabatan('#Jabatan'); // untuk menampilkan data jabatan di form input jabatan
    }
    // fungsi jquery tambah data pegawai
    $(document).ready(function() {
        $('#TambahData').on('submit', function(e) {
            let nip = $('#nip').val();
            let namaPegawai = $('#namaPegawai').val();
            let Jabatan = $('#Jabatan').val();
            let golongan = $('#golongan').val();
            let fungsional = $('#fungsional').val();
            let status = $('#status').val();

            if (nip === '') {
                Swal.fire({
                    title: "error!",
                    text: "field nip harus diisi!",
                    icon: "error",
                    confirmButtonText: 'OK'
                })
                return false;
            }
            if (namaPegawai === '') {
                Swal.fire({
                    title: "error!",
                    text: "field Nama pegawai harus diisi!",
                    icon: "error",
                    confirmButtonText: 'OK'
                })
                return false;
            }
            if (Jabatan === '') {
                Swal.fire({
                    title: "error!",
                    text: "field Jabatan harus diisi!",
                    icon: "error",
                    confirmButtonText: 'OK'
                })
                return false;
            }
            if (golongan === '') {
                Swal.fire({
                    title: "error!",
                    text: "field golongan harus diisi!",
                    icon: "error",
                    confirmButtonText: 'OK'
                })
                return false;
            }
            if (fungsional === '') {
                Swal.fire({
                    title: "error!",
                    text: "field fungsional harus diisi!",
                    icon: "error",
                    confirmButtonText: 'OK'
                })
                return false;
            }
            if (status === '') {
                Swal.fire({
                    title: "error!",
                    text: "field status harus diisi!",
                    icon: "error",
                    confirmButtonText: 'OK'
                })
                return false;
            }
            e.preventDefault();
            var formData = new FormData(this);

            $.ajax({
                type: 'POST',
                url: '/datapegawai/tambahdataPegawai',
                dataType: 'JSON',
                data: formData,
                processData: false,
                contentType: false,
                success: function(data) {
                    if (data.status === '1') {
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil',
                            text: data.pesan
                        }).then(() => {
                            window.location.href = "<?= base_url('datapegawai') ?>";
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

    //fungsi jquery hapus data pegawai
    function hapusDataPegawai(idPegawai) {
        // console.log(idPegawai);
        Swal.fire({
            title: "Konfirmasi",
            text: "Apakah anda yakin untuk  menghapus data ini ??",
            icon: "warning",
            confirmButtonText: "OK",
            cancelButtonText: "Batal",
            showCancelButton: true
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    type: 'POST',
                    url: '/datapegawai/hapusdatapegawai',
                    dataType: 'JSON',
                    data: {
                        idPegawai: idPegawai
                    },
                    success: function(data) {
                        if (data.status === '1') {
                            swal.fire({
                                icon: 'success',
                                title: 'berhasil',
                                text: data.pesan
                            }).then(() => {
                                window.location.href = "<?= base_url('datapegawai') ?>";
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
                })
            }
        });
    }

    // fungsi jquery edit data pegawai
    function editData(idPegawai) {
        $.ajax({
            type: 'POST',
            url: '/datapegawai/getdatapegawai',
            dataType: 'JSON',
            data: {
                idPegawai2: idPegawai
            },
            success: function(data) {
                if (data.status === '1') {
                    //tampilkan form edit data 
                    $('#form-tampil-data-pegawai').hide();
                    $('#form-tambah-data-pegawai').hide();
                    $('#form-update-data-pegawai').show();

                    // tampilkan data pegawai di form update data pegawai
                    $('#idPegawai2').val(data.data.idPegawai)
                    $('#nip2').val(data.data.nip)
                    $('#namaPegawai2').val(data.data.namaPegawai)
                    if (data.data.sampul) {
                        $('#namaFileSampul').text(data.data.sampul);
                        $('#sampul_lama').val(data.data.sampul);
                    } else {
                        $('#namaFileSampul').text('Tidak ada file');
                        $('#sampul_lama').val('');
                    }
                    loadJabatan('#Jabatan2', data.data.idJabatan);
                    $('#golongan2').val(data.data.golongan)
                    $('#fungsional2').val(data.data.jenisFungsional)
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
        })
    }

    // fungsi jquery update data pegawai
    $(document).ready(function() {
        $('#UpdateData').on('submit', function(e) {
            e.preventDefault();
            var formData = new FormData(this);

            $.ajax({
                type: 'POST',
                url: '/datapegawai/updatedataPegawai',
                dataType: 'JSON',
                data: formData,
                processData: false,
                contentType: false,
                success: function(data) {
                    console.log(data);
                    if (data.status === '1') {
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil',
                            text: data.pesan
                        }).then(() => {
                            window.location.href = "<?= base_url('datapegawai') ?>";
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
<?= $this->endSection() ?>