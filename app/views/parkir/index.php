<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Parkify - Daftar Parkir Aktif</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Fonts & Icons -->
    <link href="<?= BASE_URL ?>assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
    <link href="<?= BASE_URL ?>assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,300,400,600,700,800,900" rel="stylesheet">

    <!-- SB Admin 2 (TETAP) -->
    <link href="<?= BASE_URL ?>assets/css/sb-admin-2.min.css" rel="stylesheet">

    <link href="<?= BASE_URL ?>assets/vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">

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

                <li class="nav-item active">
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
                            <a class="collapse-item" href="?url=parkir/area">Daftar Area</a>
                            <a class="collapse-item" href="?url=admin/tambahArea">Tambah Area</a>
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
                            <a class="collapse-item" href="?url=parkir/masuk">Parkir Masuk</a>
                            <a class="collapse-item" href="?url=parkir/riwayat">Riwayat Parkir</a>
                            <a class="collapse-item active" href="?url=parkir/index">Daftar Parkir</a>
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
                                <a class="dropdown-item" href="#" onclick="openLogoutModal(); return false;">
                                    <i class="fas fa-sign-out-alt mr-2"></i> Logout
                                </a>
                            </div>
                        </li>
                    </ul>
                </nav>
                <!-- ===== END TOPBAR ===== -->

                <!-- ===== PAGE CONTENT ===== -->
                <!-- ================= FORM PARKIR MASUK ================= -->
                <div class="container-fluid">

                    <h1 class="h3 mb-4 text-gray-800">Manajemen Parkir</h1>

                    <!-- Tombol Parkir Masuk -->
                    <a href="?url=parkir/masuk" class="btn btn-primary mb-3">
                        + Parkir Masuk
                    </a>






                    <!-- ================= TABEL PARKIR AKTIF ================= -->
                    <div class="card shadow mb-4">

                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold">
                                Kendaraan Sedang Parkir
                            </h6>
                        </div>

                        <div class="card-body">

                            <div class="table-responsive">

                                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">

                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>No Polisi</th>
                                            <th>Jenis</th>
                                            <th>Nama Area</th>
                                            <th>Waktu Masuk</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tfoot>
                                        <tr>
                                            <th>No</th>
                                            <th>No Polisi</th>
                                            <th>Jenis</th>
                                            <th>Nama Area</th>
                                            <th>Waktu Masuk</th>
                                            <th>Aksi</th>
                                        </tr>

                                    </tfoot>

                                    <tbody>

                                        <?php if (!empty($parkir)): ?>
                                            <?php $no = 1;
                                            foreach ($parkir as $p): ?>

                                                <tr>
                                                    <td><?= $no++ ?></td>

                                                    <td><?= htmlspecialchars($p['plat_nomor']) ?></td>

                                                    <td>
                                                        <?php if ($p['jenis_kendaraan'] == 'Motor'): ?>
                                                            <span class="badge badge-info">Motor</span>
                                                        <?php else : ?>
                                                            <span class="badge badge-primary">Mobil</span>
                                                        <?php endif; ?>
                                                    </td>


                                                    <td><?= htmlspecialchars($p['nama_area']) ?></td>

                                                    <td><?= $p['waktu_masuk'] ?></td>

                                                    <td>
                                                        <a href="?url=parkir/keluar/<?= $p['id_parkir'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Proses kendaraan keluar?')">Keluar</a>
                                                        <a href="?url=parkir/previewMasuk/<?= $row['id_parkir'] ?>"
                                                            class="btn btn-sm btn-secondary">
                                                            Struk
                                                        </a>
                                                    </td>
                                                </tr>

                                            <?php endforeach; ?>
                                        <?php else : ?>

                                            <tr>
                                                <td colspan="6" class="text-center">
                                                    Tidak ada kendaraan parkir
                                                </td>
                                            </tr>

                                        <?php endif; ?>

                                    </tbody>

                                </table>

                            </div>

                        </div>
                    </div>

                </div>
            </div>

            <!-- END container-fluid -->

            <!-- End of Main Content -->

            <!-- Footer -->
            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="text-center my-auto">
                        <span>© Parkify 2026</span>
                    </div>
                </div>
            </footer>
            <!-- End of Footer -->

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <!-- Logout Modal -->
    <div id="logoutModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-lg shadow-2xl max-w-md w-full mx-4">
            <div class="p-6 border-b border-gray-200">
                <h3 class="text-lg font-bold text-gray-900">Yakin untuk keluar?</h3>
            </div>
            <div class="p-6">
                <p class="text-gray-600">Klik "Logout" dibawah jika anda yakin mengakhiri sesi.</p>
            </div>
            <div class="p-6 border-t border-gray-200 flex space-x-3 justify-end">
                <button onclick="closeLogoutModal()" class="px-4 py-2 text-gray-700 border border-gray-300 rounded-lg hover:bg-gray-50 font-semibold">
                    Batal
                </button>
                <a href="?url=auth/logout" class="px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 font-semibold">
                    Logout
                </a>
            </div>
        </div>
    </div>

    <!-- JS -->
    <script src="<?= BASE_URL ?>assets/vendor/jquery/jquery.min.js"></script>
    <script src="<?= BASE_URL ?>assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="<?= BASE_URL ?>assets/vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="<?= BASE_URL ?>assets/js/sb-admin-2.min.js"></script>

    <!-- Page level plugins -->
    <script src="<?= BASE_URL ?>assets/vendor/datatables/jquery.dataTables.min.js"></script>
    <script src="<?= BASE_URL ?>assets/vendor/datatables/dataTables.bootstrap4.min.js"></script>

    <!-- Page level custom scripts -->
    <script src="<?= BASE_URL ?>assets/js/demo/datatables-demo.js"></script>

    <script>
        $(document).ready(function() {
            $('#dataTable').DataTable();
        });

        // Logout Modal Functions
        function openLogoutModal() {
            document.getElementById('logoutModal').classList.remove('hidden');
        }

        function closeLogoutModal() {
            document.getElementById('logoutModal').classList.add('hidden');
        }

        // Close modal when clicking outside
        document.getElementById('logoutModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeLogoutModal();
            }
        });

        // Close modal on Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeLogoutModal();
            }
        });
    </script>

</body>

</html>