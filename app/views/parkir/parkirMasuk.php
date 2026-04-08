<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Parkify - Parkir Masuk</title>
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
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="?url=home/index">
                <div class="sidebar-brand-icon">
                    <i class="bi bi-car-front"></i>
                </div>
                <div class="sidebar-brand-text mx-3">
                    Parkify
                </div>
            </a>

            <hr class="sidebar-divider my-0">

            <!-- Dashboard -->
            <li class="nav-item">
                <a class="nav-link" href="?url=dashboard/index">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Dashboard <?= htmlspecialchars($roleText); ?></span>
                </a>
            </li>
            <?php if ($_SESSION['user']['role'] == 'petugas'): ?>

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

            <li class="nav-item active">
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

            <?php elseif ($_SESSION['user']['role'] == 'admin'): ?>
            <!-- Divider -->
            <hr class="sidebar-divider my-0">

            <!-- Divider -->
            <hr class="sidebar-divider">

            <!-- Heading -->
            <div class="sidebar-heading">
                Operasional Admin
            </div>

            <li class="nav-item">
                <a class="nav-link" href="?url=admin/daftarUser">
                    <i class="fas fa-users"></i>
                    <span>Daftar User</span></a>
            </li>

            <!-- Nav Item - Pages Collapse Menu -->
            <li class="nav-item">
                <a class="nav-link" href="?url=admin/tambahUser">
                    <i class="bi bi-person-add"></i>
                    <span>Tambah User</span>
                </a>
            </li>

            <!-- Nav Item - Utilities Collapse Menu -->
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseUtilities"
                    aria-expanded="true" aria-controls="collapseUtilities">
                    <i class="bi bi-cone-striped"></i>
                    <span>Area</span>
                </a>
                <div id="collapseUtilities" class="collapse" aria-labelledby="headingUtilities"
                    data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">Utilitas Area:</h6>
                        <a class="collapse-item" href="?url=admin/daftarArea">Daftar Area</a>
                        <a class="collapse-item" href="?url=admin/tambahArea">Tambah Area</a>
                        <a class="collapse-item" href="?url=admin/editArea">Edit Area</a>
                    </div>
                </div>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider">

            <!-- Heading -->
            <div class="sidebar-heading">
                Menu Parkir
            </div>

            <!-- Nav Item - Pages Collapse Menu -->
            <li class="nav-item active">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsePages"
                    aria-expanded="true" aria-controls="collapsePages">
                    <i class="fas fa-fw fa-wrench"></i>
                    <span>Parkir Action</span>
                </a>
                <div id="collapsePages" class="collapse show" aria-labelledby="headingPages" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">Utilitas Parkir:</h6>
                        <a class="collapse-item" href="?url=parkir/tarif">Manajemen Tarif</a>
                        <a class="collapse-item active" href="?url=parkir/masuk">Parkir Masuk</a>
                        <a class="collapse-item" href="?url=parkir/riwayat">Riwayat Parkir</a>
                        <a class="collapse-item" href="?url=parkir/index">Daftar Parkir</a>
                    </div>
                </div>
            </li>

            <!-- Nav Item - Tables -->
            <li class="nav-item">
                <a class="nav-link" href="?url=log/index">
                    <i class="fas fa-list"></i>
                    <span>Log Aktivitas</span></a>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider d-none d-md-block">

            <!-- Sidebar Toggler (Sidebar) -->
            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>
            <?php endif; ?>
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
                                    <i class="fas fa-user mr-2"></i> Profile
                                </a>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="#" data-toggle="modal" data-target="#logoutModal">
                                    <i class="fas fa-sign-out-alt mr-2"></i> Logout
                                </a>
                            </div>
                        </li>
                    </ul>
                </nav>
                <!-- ===== END TOPBAR ===== -->

                <!-- ===== PAGE CONTENT ===== -->
                <div class="container-fluid">

                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h5 class="m-0 font-weight-bold text-primary">
                                Parkir Masuk
                            </h5>
                        </div>

                        <div class="card-body">

                            <?php if (!empty($error)): ?>
                            <div class="alert alert-danger">
                                <?= $error ?>
                            </div>
                            <?php endif; ?>

                            <form method="POST" action="?url=parkir/masuk">

                                <!-- Kendaraan -->
                                <div class="form-group">
                                    <label>Plat Nomor</label>
                                    <input type="text" name="plat_nomor" class="form-control" required>
                                </div>

                                <div class="form-group">
                                    <label>Jenis Kendaraan</label>
                                    <select name="jenis_kendaraan" class="form-control" required>
                                        <option value="">-- Pilih Jenis --</option>
                                        <option value="Motor">Motor</option>
                                        <option value="Mobil">Mobil</option>
                                    </select>
                                    <small id="infoTarif" class="form-text text-muted"></small>
                                </div>

                                <div class="form-group">
                                    <label>Warna</label>
                                    <input type="text" name="warna" class="form-control" required>
                                </div>

                                <div class="form-group">
                                    <label>Nama Pemilik</label>
                                    <input type="text" name="pemilik" class="form-control" required>
                                </div>

                                <!-- Area -->
                                <div class="form-group">
                                    <label>Area Parkir</label>
                                    <select name="id_area" class="form-control" required>
                                        <option value="">-- Pilih Area --</option>
                                        <?php foreach ($area as $field): ?>
                                        <option value="<?= $field['id_area'] ?>" <?= ($field['terisi'] >= $field['kapasitas']) ? 'disabled' : '' ?>>
                                            <?= $field['nama_area'] ?>
                                            (<?= $field['terisi'] ?>/<?= $field['kapasitas'] ?>)
                                        </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <button type="submit" class="btn btn-success">
                                    Catat Kendaraan Masuk
                                </button>

                                <a href="?url=parkir/index" class="btn btn-secondary">
                                    Batal
                                </a>

                            </form>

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

    <!-- Logout Modal-->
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

        <script>
            document.querySelector('[name="jenis_kendaraan"]').addEventListener('change', function() {
                let tarifText = '';

                if (this.value === 'Motor') {
                    tarifText = 'Tarif: Rp 2.000 / jam';
                } else if (this.value === 'Mobil') {
                    tarifText = 'Tarif: Rp 5.000 / jam';
                }

                document.getElementById('infoTarif').innerText = tarifText;
            });
        </script>

        <!-- JS -->
        <script src="<?= BASE_URL ?>assets/vendor/jquery/jquery.min.js"></script>
        <script src="<?= BASE_URL ?>assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
        <script src="<?= BASE_URL ?>assets/vendor/jquery-easing/jquery.easing.min.js"></script>
        <script src="<?= BASE_URL ?>assets/js/sb-admin-2.min.js"></script>

    </body>
</html>