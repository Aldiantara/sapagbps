<?= $this->extend('admin/tamplate') ?>
<?= $this->section('content') ?>
<div class="row">
    <!-- Config table start -->
    <div class="col-sm-12" id="form-tampil-data-SubIndikator">
        <div class="card">
            <div class="card-header">
                <button type="button" class="btn btn-primary d-inline-flex" onclick="tambahDataSubIndikator()"><i class="ti ti-plus"></i>Tambah Data</button>
                <!-- <button type="button" class="btn btn-secondary d-inline-flex-end" onclick="cetakDataSubIndikator()"><i class="ti ti-arrow-left"></i>Cetak</button>
                <button type="button" class="btn btn-secondary d-inline-flex" onclick="cetakDataSubIndikator()"><i class="ti ti-arrow-left"></i>fite</button> -->
            </div>

            <div class="card-body">
                <table id="res-config" class="display table table-striped table-hover dt-responsive nowrap" style="width: 100%">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th style="text-align: center;">Kode Sub Indikator</th>
                            <th>Nama Sub Indikator</th>
                            <th>Indikator</th>
                            <th style="text-align: center;">Status</th>
                            <th style="text-align: center;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        foreach ($subIndikator as $data) : ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td style="text-align: center;"><?= $data['kode']; ?></td>
                                <td><?= $data['namaSubKategori']; ?></td>
                                <td><?= $data['namaKategori']; ?></td>
                                <td style="text-align: center;">
                                    <span
                                        class="badge status-toggle <?= ($data['status'] == 1) ? 'bg-success' : 'bg-danger'; ?>"
                                        data-id="<?= $data['idSubKategori']; ?>"
                                        data-status="<?= $data['status']; ?>"
                                        title="<?= ($data['status'] == 1) ? 'Klik Untuk Menonaktifkan' : 'Klik Untuk Mengaktifkan'; ?>"
                                        style="cursor:pointer;">
                                        <?= ($data['status'] == 1) ? 'Aktif' : 'Non Aktif'; ?>
                                    </span>
                                </td>
                                <td style="text-align: center;">
                                    <button type="button" class="btn btn-warning d-inline-flex" onclick="editDataSub(<?= $data['idSubKategori']; ?>)" title="Edit"><i class="ti ti-edit"></i></button>
                                    <button type="button" class="btn btn-danger d-inline-flex" onclick="hapusDataSub(<?= $data['idSubKategori']; ?>)" title="Hapus"><i class="ti ti-archive"></i></button>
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
    <div class="col-md-12" id="form-tambah-data-SubIndikator" style="display: none;">
        <div class="card">
            <div class="card-header">
                <h3>Tambah Data Sub Indikator</h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <form method="POST" id="TambahDataSubIndikator" enctype="multipart/form-data">
                        <input type="hidden" name="idSubKategori" id="idSubKategori">
                        <div class="form-group">
                            <label for="#" class="form-label">Jenis Indikator</label>
                            <select name="indikator" id="indikator" class="form-control"></select>
                        </div>
                        <div class="form-group">
                            <label for="#" class="form-label">Kode Sub Indikator</label>
                            <input class="form-control" name="kodeSubIndikator" id="kodeSubIndikator" placeholder="Input nama jabatan...">
                        </div>
                        <div class="form-group">
                            <label for="#" class="form-label">Nama Sub Indikator</label>
                            <input class="form-control" name="namaSubIndikator" id="namaSubIndikator" placeholder="Input nama jabatan...">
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
                            <button type="reset" class="btn btn-danger mb-4" onclick="batalTambahDataSubIndikator()"><i class="fas fa-calendar-times"> Cencel</i></button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- [ form-input data ] end -->

    <!-- form update data -->
    <div class="col-md-12" id="form-update-data-SubIndikator" style="display: none;">
        <div class="card">
            <div class="card-header">
                <h3>Update Data Sub Indikator</h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <form method="POST" id="UpdateDataSubIndikator" enctype="multipart/form-data">
                        <input type="hidden" name="idSubKategori2" id="idSubKategori2">
                        <div class="form-group">
                            <label for="#" class="form-label">Jenis Indikator</label>
                            <select name="indikator2" id="indikator2" class="form-control"></select>
                        </div>
                        <div class="form-group">
                            <label for="#" class="form-label">Kode Sub Indikator</label>
                            <input class="form-control" name="kodeSubIndikator2" id="kodeSubIndikator2" placeholder="Input nama jabatan...">
                        </div>
                        <div class="form-group">
                            <label for="#" class="form-label">Nama Sub Indikator</label>
                            <input class="form-control" name="namaSubIndikator2" id="namaSubIndikator2" placeholder="Input nama jabatan...">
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
                            <button type="reset" class="btn btn-danger mb-4" onclick="batalTambahDataSubIndikator()"><i class="fas fa-calendar-times"> Cencel</i></button>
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
    function batalTambahDataSubIndikator() {
        $('#form-tambah-data-SubIndikator').hide();
        $('#form-tampil-data-SubIndikator').show();
        $('#form-update-data-SubIndikator').hide();

    }

    // fungsi jquery ubah status
    $(document).on('click', '.status-toggle', function() {
        let badge = $(this);
        let id = badge.data('id');
        let status = badge.data('status');
        let newStatus = (status == 1) ? 0 : 1;

        $.ajax({
            url: "<?= base_url('/subindikator/ubahstatus'); ?>",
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

    // fungsi untuk ambil data kategori
    function loadKategori(selectId, selectedId = null) {
        $.ajax({
            type: 'POST',
            url: '/subindikator/getdataKategori',
            dataType: 'JSON',
            success: function(res) {
                if (res.status === '1') {
                    $(selectId).empty().append('<option value="">-- Pilih --</option>');

                    $.each(res.data, function(i, item) {
                        let selected = (item.idKategori == selectedId) ? 'selected' : '';
                        $(selectId).append(
                            `<option value="${item.idKategori}" ${selected}>${item.namaKategori}</option>`
                        );
                    });
                }
            }
        });
    }
    //jquery fungsi menampilkan halaman tambah data sub indikator
    function tambahDataSubIndikator() {
        $('#form-tampil-data-SubIndikator').hide();
        $('#form-tambah-data-SubIndikator').show();
        $('#form-update-data-SubIndikator').hide();
        loadKategori('#indikator');
    }

    // jquery fungsi tambah data sub indikator
    $(document).ready(function() {
        $('#TambahDataSubIndikator').submit(function(e) {
            let indikator = $('#indikator').val();
            let kodeSubIndikator = $('#kodeSubIndikator').val();
            let namaSubIndikator = $('#namaSubIndikator').val();
            let status = $('#status').val();

            if (indikator == '') {
                Swal.fire({
                    title: "error!",
                    text: "field indikator harus diisi!",
                    icon: "error",
                    confirmButtonText: 'OK'
                })
                return false;
            }
            if (kodeSubIndikator == '') {
                Swal.fire({
                    title: "error!",
                    text: "field kode sub indikator harus diisi!",
                    icon: "error",
                    confirmButtonText: 'OK'
                })
                return false;
            }
            if (namaSubIndikator == '') {
                Swal.fire({
                    title: "error!",
                    text: "field nama sub indikator harus diisi!",
                    icon: "error",
                    confirmButtonText: 'OK'
                })
                return false;
            }
            if (status == '') {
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
                url: "/subindikator/tambahdatasubIndikator",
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
                            window.location.reload("<?= base_url('datapegawai') ?>");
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
                        confirmButtonText: 'OK'
                    });
                }
            });
        });
    });

    // fungsi jquery hapus data sub indikator
    function hapusDataSub(idSubKategori) {
        // console.log('ini loh idnya ' + idSubKategori); // debugging
        Swal.fire({
            title: 'Apakah Anda Yakin?',
            text: "Data yang dihapus tidak dapat dikembalikan!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, Hapus!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    type: 'POST',
                    url: '/subindikator/hapusdatasubindikator',
                    data: {
                        idSubKategori: idSubKategori
                    },
                    dataType: 'JSON',
                    success: function(data) {
                        if (data.status == '1') {
                            Swal.fire({
                                title: "Dihapus!",
                                icon: "success",
                                text: data.pesan,
                            }).then(() => {
                                window.location.reload("<?= base_url('subindikator') ?>");
                            });
                        } else {
                            Swal.fire({
                                title: "Gagal!",
                                icon: "error",
                                text: data.pesan,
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
        });
    }

    // fungsi jquery edit data sub indikator
    function editDataSub(idSubKategori) {
        $.ajax({
            type: 'POST',
            url: '/subindikator/getdatasubindikator',
            data: {
                idSubKategori: idSubKategori
            },
            dataType: 'JSON',
            success: function(data) {
                if (data.status === '1') {
                    // let data = data.data;
                    $('#form-tampil-data-SubIndikator').hide();
                    $('#form-tambah-data-SubIndikator').hide();
                    $('#form-update-data-SubIndikator').show();

                    $('#idSubKategori2').val(data.data.idSubKategori);
                    loadKategori('#indikator2', data.data.idKategori);
                    $('#kodeSubIndikator2').val(data.data.kode);
                    $('#namaSubIndikator2').val(data.data.namaSubKategori);
                    $('#status2').val(data.data.status);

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

    // jquery fungsi update data sub indikator
    $(document).ready(function() {
        $('#UpdateDataSubIndikator').submit(function(e) {

            e.preventDefault();
            var formData = new FormData(this);

            $.ajax({
                type: 'POST',
                url: "/subindikator/updatedatasubindikator",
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
                            window.location.reload("<?= base_url('subindikator') ?>");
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
<?= $this->endSection() ?>