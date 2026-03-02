<!DOCTYPE html>
<html lang="en">
<!-- [Head] start -->

<head>
  <!-- <script>
    window.onerror = function(msg, url, line, col, error) {
      alert(
        "JS ERROR:\n" +
        msg + "\n" +
        "Line: " + line + "\n" +
        "File: " + url
      );
      return false;
    }; -->
  </script>
  <title>Sapa Pegawai</title>
  <!-- [Meta] -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="description" content="Mantis is made using Bootstrap 5 design framework. Download the free admin template & use it for your project.">
  <meta name="keywords" content="Mantis, Dashboard UI Kit, Bootstrap 5, Admin Template, Admin Dashboard, CRM, CMS, Bootstrap Admin Template">
  <meta name="author" content="CodedThemes">

  <!-- [Favicon] icon -->
  <link rel="icon" href="../assets/images/logobps.png" type="image/x-icon"> <!-- [Google Font] Family -->
  <!-- data tables css -->
  <link rel="stylesheet" href="../assets/css/plugins/dataTables.bootstrap5.min.css">
  <link rel="stylesheet" href="../assets/css/plugins/responsive.bootstrap5.min.css">
  <link rel="stylesheet" href="../assets/css/plugins/fixedColumns.bootstrap5.min.css">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600;700&display=swap" id="main-font-link">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
  <!-- [Tabler Icons] https://tablericons.com -->
  <link rel="stylesheet" href="../assets/fonts/tabler-icons.min.css">
  <!-- [Feather Icons] https://feathericons.com -->
  <link rel="stylesheet" href="../assets/fonts/feather.css">
  <!-- [Font Awesome Icons] https://fontawesome.com/icons -->
  <link rel="stylesheet" href="../assets/fonts/fontawesome.css">
  <!-- [Material Icons] https://fonts.google.com/icons -->
  <link rel="stylesheet" href="../assets/fonts/material.css">
  <!-- [Template CSS Files] -->
  <link rel="stylesheet" href="../assets/css/style.css" id="main-style-link">
  <link rel="stylesheet" href="../assets/css/style-preset.css">

</head>
<!-- [Head] end -->
<!-- [Body] Start -->

<body data-pc-preset="preset-1" data-pc-direction="ltr" data-pc-theme="light">
  <!-- [ Pre-loader ] start -->
  <div class="loader-bg">
    <div class="loader-track">
      <div class="loader-fill"></div>
    </div>
  </div>
  <!-- [ Pre-loader ] End -->
  <!-- [ Sidebar Menu ] start -->
  <nav class="pc-sidebar">
    <div class="navbar-wrapper">
      <!-- <div class="navbar-wrapper" style="background-color: blue;"> -->
      <div class="m-header">
        <a href="dashboard" class="b-brand text-primary" style="margin-top:30px">
          <!-- ========   Change your logo from here   ============ -->
          <!-- <img src="../assets/images/logoSAPA.jpg" class="img-fluid logo-lg" alt="logo" style="margin-bottom: 19px; display: flex; justify-content: space-between; align-items: center;"> -->
          <img src="../assets/images/logobps.png" style="width: 40px; height:40px" alt="logo">
          <span style="font-family: 'Montserrat', sans-serif; font-size: 20px; font-weight: 700; letter-spacing: 1px; color: #f3f4f5ff;">SAPA PEGAWAI</span>
          <p style="color: #f3f4f5ff; margin-top:-10px; margin-left:45px">BPS Kolaka Timur</p>
        </a>
      </div>
      <br>
      <div class="navbar-content">
        <ul class="pc-navbar">
          <?php if (session()->get('isLoggedIn')): ?>
            <li class="pc-item">
              <a href="dashboard" class="pc-link">
                <span class="pc-micon"><i class="ti ti-dashboard"></i></span>
                <span class="pc-mtext">DASHBOARD</span>
              </a>
            </li>
          <?php endif; ?>
          <?php if (session('role') === 'pegawai'): ?>
            <li class="pc-item">
              <a href="hasilPenilaian" class="pc-link">
                <span class="pc-micon"><i class="fas fa-window-restore"></i></span>
                <span class="pc-mtext">HASIL PENILAIAN</span>
              </a>
            </li>
          <?php endif; ?>
          <!-- <br> -->
          <?php if (session('role') === 'admin'): ?>
            <li class="pc-item pc-hasmenu">
              <label class="pc-link">
                <span class="pc-micon">
                  <i class="ti ti-folder"></i>
                </span>
                <span class="pc-mtext">DATA MASTER</span>
                <span class="pc-arrow">
                  <i data-feather="chevron-right"></i>
                </span>
              </label>
              <ul class="pc-submenu">
                <li class="pc-item pc-hasmenu">
                  <a href="<?= base_url('datapegawai') ?>" class="pc-link">
                    <span class="pc-micon"><i class="ti ti-users"></i></span>
                    <span class="pc-item">Data Pegawai</span>
                  </a>
                </li>
                <li class="pc-item pc-hasmenu">
                  <a href="<?= base_url('jabatan') ?>" class="pc-link">
                    <span class="pc-micon"><i class="ti ti-color-swatch"></i></span>
                    <span class="pc-item">Jabatan</span>
                  </a>
                </li>
                <li class="pc-item pc-hasmenu">
                  <a href="<?= base_url('indikatorpenilaian') ?>" class="pc-link">
                    <span class="pc-micon"><i class="ti ti-stack"></i></span>
                    <span class="pc-item">Indikator Penilaian</span>
                  </a>
                </li>
                <li class="pc-item pc-hasmenu">
                  <a href="<?= base_url('subindikator') ?>" class="pc-link">
                    <span class="pc-micon"><i class="ti ti-stack-2"></i></span>
                    <span class="pc-mtext">Sub Indikator</span>
                  </a>
                </li>
                <li class="pc-item pc-hasmenu">
                  <a href="<?= base_url('aturansubindikator') ?>" class="pc-link">
                    <span class="pc-micon"><i class="fas fa-cogs"></i></span>
                    <span class="pc-mtext">Aturan Indikator</span>
                  </a>
                </li>
                <li class="pc-item pc-hasmenu">
                  <a href="<?= base_url('manajemenuser') ?>" class="pc-link">
                    <span class="pc-micon"><i class="ti ti-user-plus"></i></span>
                    <span class="pc-mtext">Manajemen User</span>
                  </a>
                </li>
              </ul>
            </li>
          <?php endif; ?>
          <!-- <br> -->
          <?php if (in_array(session()->get('role'), ['admin', 'pimpinan'])): ?>
            <li class="pc-item pc-hasmenu">
              <label class="pc-link">
                <span class="pc-micon">
                  <i class="ti ti-pencil"></i>
                </span>
                <span class="pc-mtext">PENILAIAN CKP</span>
                <span class="pc-arrow">
                  <i data-feather="chevron-right"></i>
                </span>
              </label>
              <ul class="pc-submenu">
                <?php if (in_array(session()->get('role'), ['admin', 'pimpinan'])): ?>
                  <li class="pc-item pc-hasmenu">
                    <a href="<?= base_url('kedisiplinannilai') ?>" class="pc-link">
                      <span class="pc-micon"><i class="ti ti-clock"></i></span>
                      <span class="pc-item">Kedisiplinan</span>
                    </a>
                  </li>
                <?php endif; ?>
                <?php if (in_array(session()->get('role'), ['admin', 'pimpinan'])): ?>
                  <li class="pc-item pc-hasmenu">
                    <a href="<?= base_url('outputkegiatan') ?>" class="pc-link">
                      <span class="pc-micon"><i class="ti ti-arrows-maximize"></i></span>
                      <span class="pc-item">Output Kegiatan</span>
                    </a>
                  </li>
                <?php endif; ?>
                <?php if (in_array(session()->get('role'), ['admin', 'pimpinan'])): ?>
                  <li class="pc-item pc-hasmenu">
                    <a href="<?= base_url('berakhlak') ?>" class="pc-link">
                      <span class="pc-micon"><i class="ti ti-urgent"></i></span>
                      <span class="pc-mtext">BerAkhlak</span>
                    </a>
                  </li>
                <?php endif; ?>
              </ul>
            </li>
          <?php endif; ?>
          <!-- <br> -->
          <?php if (session('role') === 'pimpinan'): ?>
            <li class="pc-item pc-hasmenu">
              <label class="pc-link">
                <span class="pc-micon">
                  <i class="ti ti-template"></i>
                </span>
                <span class="pc-mtext">REKAP NILAI</span>
                <span class="pc-arrow">
                  <i data-feather="chevron-right"></i>
                </span>
              </label>
              <ul class="pc-submenu">
                <li class="pc-item pc-hasmenu">
                  <a href="<?= base_url('rekapbulanan') ?>" class="pc-link">
                    <span class="pc-micon"><i class="fas fa-cloud-moon"></i></span>
                    <span class="pc-item">Bulanan</span>
                  </a>
                </li>
                <li class="pc-item pc-hasmenu">
                  <a href="<?= base_url('rekaptriwulan') ?>" class="pc-link">
                    <span class="pc-micon"><i class="ti ti-notebook"></i></span>
                    <span class="pc-item">Triwulan</span>
                  </a>
                </li>
                <li class="pc-item pc-hasmenu">
                  <a href="<?= base_url('rekaptahunan') ?>" class="pc-link">
                    <span class="pc-micon"><i class="ti ti-plant-2"></i></span>
                    <span class="pc-mtext">Tahunan</span>
                  </a>
                </li>
              </ul>
            </li>
          <?php endif; ?>
          <!-- <br> -->
          <?php if (session()->get('isLoggedIn')): ?>
            <li class="pc-item pc-hasmenu">
              <label class="pc-link">
                <span class="pc-micon">
                  <i class="ti ti-edit"></i>
                </span>
                <span class="pc-mtext">REWARD</span>
                <span class="pc-arrow">
                  <i data-feather="chevron-right"></i>
                </span>
              </label>
              <ul class="pc-submenu">
                <li class="pc-item pc-hasmenu">
                  <a href="employeeOfTheQuarter" class="pc-link">
                    <span class="pc-micon"><i class="ti ti-file-invoice"></i></span>
                    <span class="pc-item">Employee of the Quarter</span>
                  </a>
                </li>
                <li class="pc-item pc-hasmenu">
                  <a href="EmployeeOfTheYear" class="pc-link">
                    <span class="pc-micon"><i class="ti ti-file-text"></i></span>
                    <span class="pc-item">Employee of the Year</span>
                  </a>
                </li>
              </ul>
            </li>
          <?php endif; ?>
          <?php if (in_array(session()->get('role'), ['admin', 'pimpinan'])): ?>
            <li class="pc-item">
              <a href="laporan" class="pc-link">
                <span class="pc-micon"><i class="ti ti-printer"></i></span>
                <span class="pc-mtext">LAPORAN</span>
              </a>
            </li>
          <?php endif; ?>
        </ul>
      </div>
    </div>
  </nav>
  <!-- [ Sidebar Menu ] end --> <!-- [ Header Topbar ] start -->
  <header class="pc-header">
    <div class="header-wrapper"> <!-- [Mobile Media Block] start -->
      <div class="me-auto pc-mob-drp">
        <ul class="list-unstyled">
          <!-- ======= Menu collapse Icon ===== -->
          <li class="pc-h-item pc-sidebar-collapse">
            <a href="#" class="pc-head-link ms-0" id="sidebar-hide">
              <i class="ti ti-menu-2"></i>
            </a>
          </li>
          <li class="pc-h-item pc-sidebar-popup">
            <a href="#" class="pc-head-link ms-0" id="mobile-collapse">
              <i class="ti ti-menu-2"></i>
            </a>
          </li>
          <p style="font-family: 'Montserrat', sans-serif; font-size: 18px; font-weight: 700; letter-spacing: 1px; color: #f3f4f5ff; margin-top:18px; margin-left:10px;">
            <marquee>Sistem Akuntabilitas Penilaian Kinerja Pegawai BPS Kabupaten Kolaka Timur</marquee>
          </p>
        </ul>
      </div>
      <!-- [Mobile Media Block end] -->
      <div class="ms-auto">
        <ul class="list-unstyled">
          <li class="dropdown pc-h-item header-user-profile">
            <a
              class="pc-head-link dropdown-toggle arrow-none me-0"
              data-bs-toggle="dropdown"
              href="#"
              role="button"
              aria-haspopup="false"
              data-bs-auto-close="outside"
              aria-expanded="false">
              <?php if (session('isLoggedIn')): ?>
                <img
                  src="<?= base_url('gambar/' . (session('sampul'))) ?>"
                  alt="user-image" class="user-avtar">
                <span><?= esc(session('namaPegawai')) ?></span>
              <?php endif; ?>
            </a>
            <div class="dropdown-menu dropdown-user-profile dropdown-menu-end pc-h-dropdown">
              <div class="dropdown-header">
                <div class="d-flex mb-1">
                  <div class="flex-shrink-0">
                    <img src="<?= base_url('gambar/' . (session('sampul'))) ?>" alt="user-image" class="user-avtar wid-35">
                  </div>
                  <div class="flex-grow-1 ms-3">
                    <h6 class="mb-1"><?= esc(session('namaPegawai')) ?></h6>
                    <span><?= esc(session('role')) ?></span>
                  </div>
                  <a onclick="logout()" class="pc-head-link bg-transparent"><i class="ti ti-power text-danger"></i></a>
                </div>
              </div>
              <ul class="nav drp-tabs nav-fill nav-tabs" id="mydrpTab" role="tablist">
                <li class="nav-item" role="presentation">
                  <button
                    class="nav-link active"
                    id="drp-t1"
                    data-bs-toggle="tab"
                    data-bs-target="#drp-tab-1"
                    type="button"
                    role="tab"
                    aria-controls="drp-tab-1"
                    aria-selected="true"><i class="ti ti-user"></i> Profile</button>
                </li>
              </ul>
              <div class="tab-content" id="mysrpTabContent">
                <div class="tab-pane fade show active" id="drp-tab-1" role="tabpanel" aria-labelledby="drp-t1" tabindex="0">
                  <a class="dropdown-item">
                    <i class="ti ti-user"></i>
                    <span>View Profile</span>
                  </a>
                  <a class="dropdown-item" data-bs-toggle="modal" data-bs-target="#modalPassword">
                    <i class="ti ti-edit-circle"></i>
                    <span>Ubah Password</span>
                  </a>
                  <a onclick="logout()" class="dropdown-item">
                    <i class="ti ti-power"></i>
                    <span>Logout</span>
                  </a>
                </div>
              </div>
            </div>
          </li>
        </ul>
      </div>
    </div>
  </header>
  <!-- [ Header ] end -->


  <!-- [ Main Content ] start -->
  <div class="pc-container">
    <div class="pc-content">
      <!-- [ sample-page ] start -->
      <?= $this->renderSection('content') ?>
    </div>
  </div>
  <!-- [ Main Content ] end -->

  <!-- ubah passwor -->
  <div class="modal fade" id="modalPassword" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-sm">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Ubah Password</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <form id="formPassword">
            <input type="text" name="username" value="<?= session('username') ?>" autocomplete="username" style="display:none;">
            <div class="mb-3">
              <label>Password Baru</label>
              <div class="input-group">
                <input type="password" class="form-control" id="new_password" name="new_password" placeholder="Masukkan password baru" required autocomplete="new-password">
                <span class="input-group-text toggle-password" data-target="#new_password" style="cursor:pointer;" title="Lihat Password"> <i class="ti ti-eye"></i></span>
              </div>
            </div>
            <div class="mb-3">
              <label>Konfirmasi Password</label>
              <div class="input-group">
                <input type="password" class="form-control" id="confirm_password" name="confirm_password" placeholder="Konfirmasi password baru" required autocomplete="new-password">
                <span class="input-group-text toggle-password" data-target="#confirm_password" style="cursor:pointer;" title="Lihat Password"> <i class="ti ti-eye"></i></span>
              </div>
            </div>
            <button type="submit" class="btn btn-primary w-100">
              Simpan
            </button>
          </form>
        </div>
      </div>
    </div>
  </div>
  <!-- ubah passwor -->

  <footer class="pc-footer">
    <div class="footer-wrapper container-fluid">
      <div class="row">
        <div class="col-sm my-1">
          <!-- <p class="m-0">BPS KOLAKA TIMUR &#9829; crafted by Team MagangHub: Asisten Pranata Komputer </p> -->
          <p class="m-0" style="text-align: center;">Dibuat oleh <strong>Asisten Pranata Komputer</strong> – Program
            <strong>MagangHub Batch III Kementerian Ketenagakerjaan RI</strong><br>
            © 2025 <strong>BPS Kabupaten Kolaka Timur</strong>. Seluruh Hak Cipta Dilindungi.
          </p>
        </div>
      </div>
    </div>
    </div>
  </footer>

  <!-- [Page Specific JS] start -->
  <!-- <script src="../assets/js/plugins/apexcharts.min.js"></script>
  <script src="../assets/js/pages/dashboard-default.js"></script> -->
  <!-- [Page Specific JS] end -->
  <!-- Required Js -->

  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

  <!-- BARU PLUGIN -->
  <script src="../assets/js/plugins/popper.min.js"></script>
  <script src="../assets/js/plugins/simplebar.min.js"></script>
  <script src="../assets/js/plugins/bootstrap.min.js"></script>
  <script src="../assets/js/fonts/custom-font.js"></script>
  <script src="../assets/js/pcoded.js"></script>
  <script src="../assets/js/plugins/feather.min.js"></script>

  <!-- DATATABLE -->
  <script src="../assets/js/plugins/jquery.dataTables.min.js"></script>
  <script src="../assets/js/plugins/dataTables.bootstrap5.min.js"></script>
  <script src="../assets/js/plugins/dataTables.responsive.min.js"></script>
  <script src="../assets/js/plugins/dataTables.fixedColumns.min.js"></script>
  <script src="../assets/js/plugins/responsive.bootstrap5.min.js"></script>
  <script src="../assets/js/plugins/apexcharts.min.js"></script>
  <!-- <script src="../assets/js/pages/chart-apex.js"></script> -->

  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script>
    $(document).ready(function() {
      if ($('#res-config').length) {
        $('#res-config').DataTable({
          responsive: true
        });
      }

      if ($('#new-cons').length) {
        $('#new-cons').DataTable({
          responsive: true
        });
      }

      if ($('#show-hide-res').length) {
        $('#show-hide-res').DataTable({
          responsive: {
            details: {
              display: $.fn.dataTable.Responsive.display.childRowImmediate,
              type: ''
            }
          }
        });
      }
    });
  </script>


  <script>
    layout_change('light');
  </script>




  <script>
    change_box_container('false');
  </script>



  <script>
    layout_rtl_change('false');
  </script>


  <script>
    preset_change("preset-1");
  </script>


  <script>
    font_change("Public-Sans");
  </script>

  <script type="text/javaScript">
    function logout() {
        Swal.fire({
            title: 'Logout?',
            text: 'Anda akan keluar dari sistem',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, Logout'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = '<?= base_url('/logout') ?>';
            }
        });
    }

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

    $('#formPassword').submit(function(e) {
        e.preventDefault();

        const newPassword = $('#new_password').val();
        const confirmPassword = $('#confirm_password').val();

        if (newPassword !== confirmPassword) {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Konfirmasi password tidak cocok!'
            });
            return;
        }

        $.ajax({
            url: '<?= base_url('ubahPassword/update') ?>',
            type: 'POST',
            data: $(this).serialize(),
            success: function(response) {
              console.log(response);

              if (response.status === '1') {
                 // Tutup modal dulu
                const modal = bootstrap.Modal.getInstance(document.getElementById('modalPassword'));
                modal.hide();
                Swal.fire({
                    icon: 'success',
                    title: 'Sukses',
                    text: response.message || 'Password berhasil diubah!'
                }).then(() => {
                    $('#modalPassword').modal('hide');
                    $('#formPassword')[0].reset();
                });
              } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: response.message || 'Terjadi kesalahan saat mengubah password.'
                });
              }
            },
            error: function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Terjadi kesalahan saat mengubah password.'
                });
            }
        });
    });
  </script>



</body>
<!-- [Body] end -->

</html>