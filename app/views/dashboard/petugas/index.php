<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Parkify - Dashboard Petugas</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Fonts & Icons -->
    <link href="<?= BASE_URL ?>assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
    <link href="<?= BASE_URL ?>assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,300,400,600,700,800,900" rel="stylesheet">

    <!-- SB Admin 2 (TETAP) -->
    <link href="<?= BASE_URL ?>assets/css/sb-admin-2.min.css" rel="stylesheet">
</head>

<body id="page-top">

    <div id="wrapper">

        <!-- ===== SIDEBAR ===== -->
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

            <!-- Brand -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="?url=petugas/index">
                <div class="sidebar-brand-icon">
                    <i class="bi bi-car-front"></i>
                </div>
                <div class="sidebar-brand-text mx-3">
                    Parkify
                </div>
            </a>

            <hr class="sidebar-divider my-0">

            <!-- Dashboard -->
            <li class="nav-item active">
                <a class="nav-link" href="?url=petugas/index">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Dashboard Petugas</span>
                </a>
            </li>

            <hr class="sidebar-divider">

            <div class="sidebar-heading">
                Operasional Parkir
            </div>

            <li class="nav-item">
                <a class="nav-link" href="?url=parkir/index">
                    <i class="bi bi-cone-striped"></i>
                    <span>Daftar Parkir Aktif</span>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="?url=parkir/masuk">
                    <i class="bi bi-box-arrow-in-right"></i>
                    <span>Parkir Masuk</span>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="?url=parkir/riwayat">
                    <i class="bi bi-clock-history"></i>
                    <span>Riwayat Parkir</span>
                </a>
            </li>

            <hr class="sidebar-divider d-none d-md-block">

            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>

        </ul>
        <!-- ===== END SIDEBAR ===== -->

        <!-- ===== CONTENT WRAPPER ===== -->
        <div id="content-wrapper" class="d-flex flex-column">

            <div id="content">

                <!-- ===== TOPBAR ===== -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 shadow">

                    <button id="sidebarToggleTop" class="btn btn-link d-md-none">
                        <i class="fa fa-bars"></i>
                    </button>

                    <ul class="navbar-nav ml-auto">
                        <div class="topbar-divider d-none d-sm-block"></div>

                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown">
                                <span class="mr-2 d-none d-lg-inline text-gray-600 small">Petugas</span>
                                <img class="img-profile rounded-circle"
                                src="<?= BASE_URL ?>assets/img/undraw_profile.svg">
                            </a>
                            <div class="dropdown-menu dropdown-menu-right shadow">
                                <a class="dropdown-item" href="?url=profile/index">
                                    <i class="fas fa-user mr-2"></i>
                                    Profile
                                </a>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="#" data-toggle="modal" data-target="#logoutModal">
                                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Logout
                                </a>
                            </div>
                        </li>
                    </ul>
                </nav>
                <!-- ===== END TOPBAR ===== -->

                <!-- ===== PAGE CONTENT ===== -->
                <div class="container-fluid">

                    <h1 class="h3 mb-4 text-gray-800">Dashboard Petugas</h1>

                    <div class="row">

                        <div class="col-md-4 mb-4">
                            <div class="card border-left-primary shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                        Kendaraan Masuk Hari Ini
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                                        <?= $hariIni ?>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4 mb-4">
                            <div class="card border-left-success shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                        Kendaraan Keluar Hari Ini
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                                        <?= $hariIniOut ?>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="row">

                        <!-- Content Column -->
                        <div class="col-lg-6 mb-4">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">
                                        Status Area Parkir
                                    </h6>
                                </div>

                                <div class="card-body">

                                    <?php foreach ($persentase as $area):
                                    $percent = $area['persentase'];

                                    if ($percent < 50)
                                        $color = 'bg-success';
                                    elseif ($percent < 80)
                                        $color = 'bg-warning';
                                    else
                                        $color = 'bg-danger';
                                    ?>

                                    <h4 class="small font-weight-bold">
                                        <?= htmlspecialchars($area['nama_area']) ?>
                                        <span class="float-right"><?= $percent ?>%</span>
                                    </h4>

                                    <div class="progress mb-4">
                                        <div class="progress-bar <?= $color ?>"
                                            role="progressbar"
                                            style="width: <?= $percent ?>%"
                                            aria-valuenow="<?= $percent ?>"
                                            aria-valuemin="0"
                                            aria-valuemax="100">
                                        </div>
                                    </div>

                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
                <!-- ===== END PAGE CONTENT ===== -->

            </div>

            <!-- Footer -->
            <footer class="sticky-footer bg-white">
                <div class="container my-auto text-center">
                    <span>© Parkify 2026</span>
                </div>
            </footer>

        </div>
    </div>

    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Yakin untuk keluar?</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    Click "Logout" dibawah jika anda yakin mengakhiri sesi.
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Batal</button>
                    <a class="btn btn-primary" href="?url=auth/logout">Logout</a>
                </div>
            </div>
        </div>
    </div>

    <!-- JS -->
    <script src="<?= BASE_URL ?>assets/vendor/jquery/jquery.min.js"></script>
    <script src="<?= BASE_URL ?>assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="<?= BASE_URL ?>assets/vendor/jquery-easing/jquery.easing.min.js"></script>
    <script src="<?= BASE_URL ?>assets/js/sb-admin-2.min.js"></script>

</body>
</html>