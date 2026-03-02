<!DOCTYPE html>
<html lang="id">
<!-- [Head] start -->

<head>
    <title>Login | BPS KOLAKA TIMUR</title>
    <!-- [Meta] -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="description" content="Mantis is made using Bootstrap 5 design framework. Download the free admin template & use it for your project.">
    <meta name="keywords" content="Mantis, Dashboard UI Kit, Bootstrap 5, Admin Template, Admin Dashboard, CRM, CMS, Bootstrap Admin Template">
    <meta name="author" content="CodedThemes">

    <!-- [Favicon] icon -->
    <link rel="icon" href="../assets/images/logobps.png" type="image/x-icon"><!-- [Google Font] Family -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600;700&display=swap" id="main-font-link">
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

<body>
    <!-- [ Pre-loader ] start -->
    <div class="loader-bg">
        <div class="loader-track">
            <div class="loader-fill"></div>
        </div>
    </div>
    <!-- [ Pre-loader ] End -->
    <div class="auth-main">
        <div class="auth-wrapper v3">
            <div class="auth-form">
                <div class="auth-header">
                    <a href="dashboard" class="b-brand text-primary">
                        <img src="../assets/images/logobps.png" style="width: 50px; height:50px" alt="logo">
                        <span style="font-family: 'Montserrat', sans-serif; font-size: 20px; font-weight: 1000; letter-spacing: 1px;  color: #000000ff;">BPS KABUPATEN KOLAKA TIMUR</span>
                    </a>
                    <!-- <a href="#"><img src="../assets/images/logo-dark.svg" alt="img"></a> -->
                </div>
                <div class="card my-5">
                    <div class="card-body">
                        <div class="d-flex justify-content-center align-items-end mb-4">
                            <h2 class="mb-0" style="font-family:'Montserrat', sans-serif; font-weight: 600;"><b>Login</b></h2>
                        </div>
                        <form action="">
                            <div class="form-group mb-3">
                                <label class="form-label">Username</label>
                                <input type="text" id="username" name="username" class="form-control" placeholder="Username" autocomplete="username">
                            </div>
                            <div class="form-group mb-3">
                                <label class="form-label">Password</label>
                                <div class="input-group">
                                    <input type="password" id="password" name="password" class="form-control" placeholder="Password" autocomplete="new-password">
                                    <span class="input-group-text toggle-password" data-target="#password" style="cursor:pointer;" title="Lihat Password"> <i class="ti ti-eye"></i>
                                    </span>
                                </div>
                            </div>
                            <div class="d-grid mt-4">
                                <button type="button" class="btn btn-primary" onclick="login()">Login</button>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="auth-footer row">
                    <!-- <div class=""> -->
                    <div class="col my-1">
                        <p class="m-0" style="text-align: center;">Dibuat oleh <strong>Asisten Pranata Komputer</strong> – Program
                            <strong>MagangHub Batch III Kementerian Ketenagakerjaan RI</strong><br>
                            © 2025 <strong>BPS Kabupaten Kolaka Timur</strong>. Seluruh Hak Cipta Dilindungi.
                        </p>
                    </div>
                    <!-- </div> -->
                </div>
            </div>
        </div>
    </div>
    <!-- [ Main Content ] end -->
    <!-- Required Js -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="../assets/js/plugins/popper.min.js"></script>
    <script src="../assets/js/plugins/simplebar.min.js"></script>
    <script src="../assets/js/plugins/bootstrap.min.js"></script>
    <script src="../assets/js/fonts/custom-font.js"></script>
    <script src="../assets/js/pcoded.js"></script>
    <script src="../assets/js/plugins/feather.min.js"></script>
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

        function login(){
            let username = $('#username').val();
            let password = $('#password').val();

            if(username == ''){
                Swal.fire({
                    title:"Warning",
                    text: "Silahkan masukan username anda!!",
                    icon: "warning"
                });
                return false;
            }
            if(password == ''){
                Swal.fire({
                    title:"Warning",
                    text: "Silahkan masukan password anda!!",
                    icon: "warning"
                });
                return false;
            }

            $.ajax({
                url:'<?= base_url('Login/login') ?>',
                type:'POST',
                dataType:'JSON',
                data:{
                    username : username,
                    password : password
                },
                success:function(data){
                    if (data.status === '1') {
                        Swal.fire({
                            title: "Success",
                            text: data.pesan,
                            icon: "success",
                        }).then(() => {
                            window.location.href = data.redirect;
                        });     
                    }else{
                        Swal.fire({
                            title: "Opsss",
                            text: data.pesan,
                            icon: "error",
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
            
        }

    </script>
</body>
<!-- [Body] end -->

</html>