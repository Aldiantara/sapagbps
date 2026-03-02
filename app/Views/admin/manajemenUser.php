<?= $this->extend('admin/tamplate'); ?>
<?= $this->section('content'); ?>
<div class="row">
    <!-- Config table start -->
    <div class="col-sm-12" id="form-tampil-data-user">
        <div class="card">
            <div class="card-header">
                <button type="button" class="btn btn-primary d-inline-flex" onclick="tambahUserBaru()"><i class="fas fa-user-plus"> Niew User</i></button>
                <!-- <button type="button" class="btn btn-secondary d-inline-flex-end" onclick="cetakDataSubIndikator()"><i class="ti ti-arrow-left"></i>Cetak</button>
                <button type="button" class="btn btn-secondary d-inline-flex" onclick="cetakDataSubIndikator()"><i class="ti ti-arrow-left"></i>fite</button> -->
            </div>

            <div class="card-body">
                <table id="res-config" class="display table table-striped table-hover dt-responsive nowrap" style="width: 100%">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th style="text-align: center;">Nip Pegawai</th>
                            <th>Nama Pegawai</th>
                            <th>Jabatan</th>
                            <th>Username</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th style="text-align: center;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1;
                        foreach ($user as $u) : ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td style="text-align: center;"><?= $u['nip']; ?></td>
                                <td><?= $u['namaPegawai']; ?></td>
                                <td><?= $u['namaJabatan']; ?></td>
                                <td><?= $u['username']; ?></td>
                                <td><?= $u['role']; ?></td>
                                <td>
                                    <span
                                        class="badge status-toggle <?= ($u['status'] == 1) ? 'bg-success' : 'bg-danger'; ?>"
                                        data-id="<?= $u['idUser']; ?>"
                                        data-status="<?= $u['status']; ?>"
                                        title="<?= ($u['status'] == 1) ? 'Klik Untuk Menonaktifkan' : 'Klik Untuk Mengaktifkan'; ?>"
                                        style="cursor:pointer;">
                                        <?= ($u['status'] == 1) ? 'Aktif' : 'Non Aktif'; ?>
                                    </span>
                                </td>
                                <td style="text-align: center;">
                                    <button type="button" class="btn btn-warning d-inline-flex" onclick="editDataSub(<?= $u['idUser']; ?>)" title="Edit"><i class="ti ti-edit"></i></button>
                                    <button type="button" class="btn btn-danger d-inline-flex" onclick="hapusDataUser(<?= $u['idUser']; ?>)" title="Hapus"><i class="ti ti-archive"></i></button>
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
    <div class="col-md-12" id="form-tambah-data-user" style="display: none;">
        <div class="card">
            <div class="card-header">
                <h3 class="fas fa-user-plus"> Niew Add User</h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <form method="POST" id="TambahDataUser" enctype="multipart/form-data">
                        <input type="hidden" name="idUser" id="idUser">
                        <div class="form-group">
                            <label for="#" class="form-label">Nip Pegawai</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-id-badge"></i></span>
                                <select class="form-control" name="nipPegawai" id="nipPegawai" style="background-color:#fff; color:#000; font-weight:600; opacity:1;">
                                    <option value="">--Pilih Nip Pegawai--</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="#" class="form-label">Nama Pegawai</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-user-friends"></i></span>
                                <!-- <select name="namaPegawai" id="namaPegawai" class="form-control"></select> -->
                                <input type="text" class="form-control" name="namaPegawai" id="namaPegawai" placeholder="Nama Pegawai" readonly style="background-color:#fff; color:#000; font-weight:600; opacity:1;">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="#" class="form-label">Jabatan</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-briefcase"></i></span>
                                <input class="form-control" name="jabatan" id="jabatan" placeholder="Jabatan" readonly style="background-color:#fff; color:#000; font-weight:600; opacity:1;">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="#" class="form-label">Username</label>
                            <div class="input-group">
                                <span class="input-group-text">@</span>
                                <input type="text" class="form-control" name="username" id="username" placeholder="Username" autocomplete="username">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Password</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="ti ti-lock"></i></span>
                                <input type="password" class="form-control" name="password" id="password" placeholder="Password" autocomplete="new-password">
                                <span class="input-group-text toggle-password" data-target="#password" style="cursor:pointer;" title="Lihat Password"> <i class="ti ti-eye"></i>
                                </span>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Confirmasi Password</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="ti ti-lock-access"></i></span>
                                <input type="password" class="form-control" name="confirmPassword" id="confirmPassword" placeholder="Confirmasi Password" autocomplete="new-password">
                                <span class="input-group-text toggle-password" data-target="#confirmPassword" style="cursor:pointer;" title="Lihat Password"> <i class="ti ti-eye"></i>
                                </span>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="#" class="form-label">Role</label>
                            <div class="input-group">
                                <div class="input-group-text">
                                    <i class="fas fa-user-shield"></i>
                                </div>
                                <select name="role" id="role" class="form-control">
                                    <option value="" selected disabled>--Pilih Role--</option>
                                    <option value="admin">Admin</option>
                                    <option value="pimpinan">Pimpinan</option>
                                    <option value="pegawai">Pegawai</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="#" class="form-label">Status</label>
                            <div class="input-group">
                                <div class="input-group-text">
                                    <i class="fas fa-toggle-on"></i>
                                </div>
                                <select name="status" id="status" class="form-control">
                                    <option value="" selected disabled>--Pilih Status--</option>
                                    <option value="1">Aktif</option>
                                    <option value="0">Non Aktif</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <button type="submit" id="simpan" class="btn btn-primary mb-4"><i class="fas fa-file-upload"> Submit</i></button>
                            <button type="reset" class="btn btn-danger mb-4" onclick="batalTambahUser()"><i class="fas fa-calendar-times"> Cencel</i></button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-12" id="form-update-data-user" style="display: none;">
        <div class="card">
            <div class="card-header">
                <h3 class="fas fa-user-plus"> Update Data User</h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <form method="POST" id="UpdateDataUser" enctype="multipart/form-data">
                        <input type="hidden" name="idUser2" id="idUser2">
                        <div class="form-group">
                            <label for="#" class="form-label">Nip Pegawai</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-id-badge"></i></span>
                                <input type="text" class="form-control" name="nipPegawai2" id="nipPegawai2" style="background-color:#fff; color:#000; font-weight:600; opacity:1;" disabled>
                                </input>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="#" class="form-label">Nama Pegawai</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-user-friends"></i></span>
                                <!-- <select name="namaPegawai" id="namaPegawai" class="form-control"></select> -->
                                <input type="text" class="form-control" name="namaPegawai2" id="namaPegawai2" placeholder="Nama Pegawai" readonly style="background-color:#fff; color:#000; font-weight:600; opacity:1;" disabled>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="#" class="form-label">Jabatan</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-briefcase"></i></span>
                                <input class="form-control" name="jabatan2" id="jabatan2" placeholder="Jabatan" readonly style="background-color:#fff; color:#000; font-weight:600; opacity:1;" disabled>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="#" class="form-label">Username</label>
                            <div class="input-group">
                                <span class="input-group-text">@</span>
                                <input type="text" class="form-control" name="username2" id="username2" placeholder="Username" autocomplete="username">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Password</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="ti ti-lock"></i></span>
                                <input type="password" class="form-control" name="password2" id="password2" placeholder="Kosongkan jika tidak ingin mengubah password" autocomplete="new-password">
                                <span class="input-group-text toggle-password" data-target="#password2" style="cursor:pointer;" title="Lihat Password"> <i class="ti ti-eye"></i>
                                </span>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Confirmasi Password</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="ti ti-lock-access"></i></span>
                                <input type="password" class="form-control" name="confirmPassword2" id="confirmPassword2" placeholder="Kosongkan jika tidak ingin mengubah password" autocomplete="new-password">
                                <span class="input-group-text toggle-password" data-target="#confirmPassword2" style="cursor:pointer;" title="Lihat Password"> <i class="ti ti-eye"></i>
                                </span>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="#" class="form-label">Role</label>
                            <div class="input-group">
                                <div class="input-group-text">
                                    <i class="fas fa-user-shield"></i>
                                </div>
                                <select name="role2" id="role2" class="form-control">
                                    <option value="" selected disabled>--Pilih Role--</option>
                                    <option value="admin">Admin</option>
                                    <option value="pimpinan">Pimpinan</option>
                                    <option value="pegawai">Pegawai</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="#" class="form-label">Status</label>
                            <div class="input-group">
                                <div class="input-group-text">
                                    <i class="fas fa-toggle-on"></i>
                                </div>
                                <select name="status2" id="status2" class="form-control">
                                    <option value="" selected disabled>--Pilih Status--</option>
                                    <option value="1">Aktif</option>
                                    <option value="0">Non Aktif</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <button type="submit" id="update" class="btn btn-primary mb-4"><i class="fas fa-file-upload"> Update</i></button>
                            <button type="reset" class="btn btn-danger mb-4" onclick="batalTambahUser()"><i class="fas fa-calendar-times"> Cencel</i></button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- [ form-input data ] end -->

</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script type="text/javascript">
    // fungsi jquery untuk lihat password dan confirm password
    $(document).on('click', '.toggle-password', function() {
        const input = $($(this).data('target'));
        const icon = $(this).find('i');

        if (input.attr('type') === 'password') {
            input.attr('type', 'text');
            icon.removeClass('ti-eye').addClass('ti-eye-off');
        } else {
            input.attr('type', 'password');
            icon.removeClass('ti-eye-off').addClass('ti-eye');
        }
    });

    // fungsi jquery ubah status
    $(document).on('click', '.status-toggle', function() {
        let badge = $(this);
        let id = badge.data('id');
        let status = badge.data('status');
        let newStatus = (status == 1) ? 0 : 1;

        $.ajax({
            url: "<?= base_url('/manajemenuser/ubahstatus'); ?>",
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

    // fungsi jquery cari data pegawai by nip
    function tambahUserBaru() {
        $('#form-tampil-data-user').hide();
        $('#form-tambah-data-user').show();
        $('#form-update-data-user').hide();
        $.ajax({
            url: "<?= base_url('manajemenuser/getpegawai'); ?>",
            type: "POST",
            dataType: "JSON",
            success: function(data) {
                console.log(data);
                let option = '<option value="">-- Pilih NIP Pegawai --</option>';

                $.each(data, function(i, row) {
                    option += `
                        <option 
                            value="${row.idPegawai}"
                            data-nama="${row.namaPegawai}"
                            data-jabatan="${row.namaJabatan}">
                            ${row.nip} - ${row.namaPegawai}
                        </option>
                    `;
                });

                $('#nipPegawai').html(option);
            },
            error: function() {
                alert('Gagal memuat data pegawai');
            }
        });

        // Saat NIP dipilih → isi Nama & Jabatan
        $('#nipPegawai').on('change', function() {
            let selected = $(this).find(':selected');

            $('#namaPegawai').val(selected.data('nama') || '');
            $('#jabatan').val(selected.data('jabatan') || '');
        });
    }

    function batalTambahUser() {
        $('#form-tambah-data-user').hide();
        $('#form-tampil-data-user').show();
        $('#form-update-data-user').hide();
    }

    // fungsi jquery tambah data user submit
    $(document).ready(function() {
        $('#TambahDataUser').submit(function(e) {
            let nipPegawai = $('#nipPegawai').val();
            let username = $('#username').val();
            let password = $('#password').val();
            let confirmPassword = $('#confirmPassword').val();
            let role = $('#role').val();
            let status = $('#status').val();
            if (nipPegawai == '') {
                Swal.fire({
                    title: "Warning",
                    text: "Field Nip Pegawai tidak boleh kosong",
                    icon: "warning",
                    confirmButtonText: "Ok"
                });
                return false;
            };
            if (username == '') {
                Swal.fire({
                    title: "Warning",
                    text: "Field username tidak boleh kosong",
                    icon: "warning",
                    confirmButtonText: "Ok"
                });
                return false;
            };
            if (password == '') {
                Swal.fire({
                    title: "Warning",
                    text: "Field password tidak boleh kosong",
                    icon: "warning",
                    confirmButtonText: "Ok"
                });
                return false;
            };
            if (confirmPassword == '') {
                Swal.fire({
                    title: "Warning",
                    text: "Field confirmPassword tidak boleh kosong",
                    icon: "warning",
                    confirmButtonText: "Ok"
                });
                return false;
            };
            if (confirmPassword != password) {
                Swal.fire({
                    title: "Warning",
                    text: "Password dan Confirmasi Password tidak sesuai",
                    icon: "warning",
                    confirmButtonText: "Ok"
                });
            }
            if (role == '') {
                Swal.fire({
                    title: "Warning",
                    text: "Field role tidak boleh kosong",
                    icon: "warning",
                    confirmButtonText: "Ok"
                });
                return false;
            };
            if (status == '') {
                Swal.fire({
                    title: "Warning",
                    text: "Field status tidak boleh kosong",
                    icon: "warning",
                    confirmButtonText: "Ok"
                });
                return false;
            };

            e.preventDefault();
            var formData = new FormData(this);

            $.ajax({
                type: "POST",
                url: "<?= base_url('manajemenuser/tambahuser'); ?>",
                data: formData,
                processData: false,
                contentType: false,
                success: function(data) {
                    if (data.status === '1') {
                        Swal.fire({
                            title: "Success",
                            text: data.pesan,
                            icon: "success",
                            confirmButtonText: "Ok"
                        }).then(() => {
                            window.location.href = "<?= base_url('manajemenuser') ?>";
                        });
                    } else {
                        Swal.fire({
                            title: "Error",
                            text: data.pesan,
                            icon: "error",
                            confirmButtonText: "Ok"
                        });
                    }
                },
                error: function() {
                    Swal.fire({
                        title: "Error",
                        text: "Terjadi kesalahan pada server",
                        icon: "error",
                        confirmButtonText: "Ok"
                    });
                }
            });
        });
    });

    //fungsi jquery hapus data users
    function hapusDataUser(idUser) {
        // console.log(idUser);
        Swal.fire({
            title: 'Konfirmasi',
            text: "Apakah Anda yakin ingin menghapus data user ini?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "<?= base_url('manajemenuser/hapusdatauser'); ?>",
                    type: "POST",
                    data: {
                        idUser: idUser
                    },
                    success: function(data) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil',
                            text: data.pesan
                        }).then(() => {
                            window.location.href = "<?= base_url('manajemenuser') ?>";
                        });
                    },
                    error: function() {
                        Swal.fire({
                            title: 'Error!',
                            text: 'Terjadi kesalahan pada server.',
                            icon: 'error'
                        });
                    }
                });
            }
        });
    }

    function editDataSub(idUser) {
        // $('#form-tampil-data-user').hide();
        // $('#form-tambah-data-user').hide();
        // $('#form-update-data-user').show();
        $.ajax({
            type: 'POST',
            url: '<?= base_url('manajemenuser/editdataUser') ?>',
            dataType: 'JSON',
            data: {
                idUser: idUser
            },
            success: function(data) {
                // console.log(data);
                if (data.status == '1') {
                    $('#form-tampil-data-user').hide();
                    $('#form-tambah-data-user').hide();
                    $('#form-update-data-user').show();

                    // tampilkan data User di form update data pegawai
                    $('#idUser2').val(data.data.idUser);
                    $('#nipPegawai2').val(data.data.nip);
                    $('#namaPegawai2').val(data.data.namaPegawai);
                    $('#jabatan2').val(data.data.namaJabatan);
                    $('#username2').val(data.data.username);
                    $('#role2').val(data.data.role);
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

    $(document).ready(function() {
        $('#UpdateDataUser').submit(function(e) {
            e.preventDefault();
            let idUser2 = $('#idUser2').val();
            let username2 = $('#username2').val();
            let password2 = $('#password2').val();
            let confirmPassword2 = $('#confirmPassword2').val();
            let role2 = $('#role2').val();
            let status2 = $('#status2').val();

            if (password2 !== '') {
                if (password2.length < 6) {
                    Swal.fire('Oops', 'Password minimal 6 karakter!', 'warning');
                    return;
                }
                if (password2 !== confirmPassword2) {
                    Swal.fire('Oops', 'Password dan Konfirmasi password tidak sama!', 'warning');
                    return;
                }
            }

            var formData = new FormData(this);
            $.ajax({
                type: 'POST',
                url: '<?= base_url('manajemenuser/updateuserdata') ?>',
                dataType: 'JSON',
                data: formData,
                processData: false,
                contentType: false,
                success: function(data) {
                    // console.log(data);

                    if (data.status == '1') {
                        Swal.fire({
                            icon: "success",
                            title: "Berhasil",
                            text: data.pesan
                        }).then(() => {
                            window.location.href = "<?= base_url('manajemenuser') ?>";
                        });
                    } else {
                        Swal.fire({
                            icon: "error",
                            title: "Gagal",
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
        });
    });
</script>
<?= $this->endSection(); ?>