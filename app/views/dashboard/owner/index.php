<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Parkify - Owner Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <div class="flex h-screen">
        <!-- Sidebar -->
        <div class="w-64 bg-slate-900 text-white flex flex-col">
            <div class="p-4 border-b border-slate-700">
                <div class="flex items-center">
                    <i class="fas fa-car-side text-2xl mr-2"></i>
                    <span class="text-xl font-bold">Parkify</span>
                </div>
            </div>
            <nav class="flex-1 p-4">
                <ul class="space-y-2">
                    <li><a href="?url=dashboard/index" class="block py-2 px-4 rounded bg-slate-700 font-semibold"><i class="fas fa-tachometer-alt mr-2"></i>Dashboard</a></li>
                    <li><a href="#" class="block py-2 px-4 rounded hover:bg-slate-700 transition"><i class="fas fa-chart-line mr-2"></i>Laporan Parkir</a></li>
                </ul>
            </nav>
            <div class="p-4 border-t border-slate-700">
                <a href="?url=auth/logout" class="block py-2 px-4 rounded hover:bg-red-600 transition text-center font-semibold">
                    <i class="fas fa-sign-out-alt mr-2"></i>Logout
                </a>
            </div>
        </div>
        <!-- End of Sidebar -->

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Header -->
            <header class="bg-white shadow p-4 flex justify-between items-center">
                <h1 class="text-2xl font-bold text-slate-900">Dashboard Owner</h1>
                <div class="flex items-center space-x-4">
                    <span class="text-gray-600">Owner</span>
                    <img src="<?= BASE_URL ?>assets/img/undraw_profile.svg" class="w-10 h-10 rounded-full bg-gray-300">
                </div>
            </header>
            <!-- End of Header -->

            <!-- Content -->
            <main class="flex-1 overflow-y-auto p-6 space-y-6">
                <!-- Status Cards: 2 kolom grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Card 1: Pendapatan (Bulanan) -->
                    <div class="bg-white p-8 rounded-lg shadow hover:shadow-lg transition">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-600 text-sm font-semibold mb-2">Pendapatan (Bulanan)</p>
                                <p class="text-4xl font-bold text-slate-900">Rp <?= isset($pendapatanBulanan) ? number_format($pendapatanBulanan, 0, ',', '.') : '0' ?></p>
                            </div>
                            <div class="p-5 bg-blue-500 rounded-full">
                                <i class="fas fa-dollar-sign text-white text-3xl"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Card 2: Pendapatan (Tahunan) -->
                    <div class="bg-white p-8 rounded-lg shadow hover:shadow-lg transition">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-600 text-sm font-semibold mb-2">Pendapatan (Tahunan)</p>
                                <p class="text-4xl font-bold text-slate-900">Rp <?= isset($pendapatanTahunan) ? number_format($pendapatanTahunan, 0, ',', '.') : '0' ?></p>
                            </div>
                            <div class="p-5 bg-emerald-500 rounded-full">
                                <i class="fas fa-chart-line text-white text-3xl"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Laporan Bulanan -->
                <div class="bg-white p-6 rounded-lg shadow">
                    <h2 class="text-xl font-bold text-slate-900 mb-6 flex items-center">
                        <i class="fas fa-calendar-alt text-blue-500 mr-3"></i>Laporan Pendapatan Bulanan
                    </h2>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead class="border-b-2 border-gray-300">
                                <tr>
                                    <th class="pb-3 font-semibold text-gray-700">Bulan</th>
                                    <th class="pb-3 font-semibold text-gray-700">Kendaraan Masuk</th>
                                    <th class="pb-3 font-semibold text-gray-700">Pendapatan</th>
                                    <th class="pb-3 font-semibold text-gray-700">Pertumbuhan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (isset($laporanBulanan) && !empty($laporanBulanan)): ?>
                                    <?php foreach ($laporanBulanan as $bulan): ?>
                                        <tr class="border-b border-gray-200 hover:bg-gray-50">
                                            <td class="py-3"><?= htmlspecialchars($bulan['bulan']) ?></td>
                                            <td class="py-3"><?= $bulan['total_masuk'] ?></td>
                                            <td class="py-3 font-semibold text-slate-900">Rp <?= number_format($bulan['pendapatan'], 0, ',', '.') ?></td>
                                            <td class="py-3">
                                                <?php if (isset($bulan['pertumbuhan'])): ?>
                                                    <span class="<?= $bulan['pertumbuhan'] >= 0 ? 'text-emerald-600' : 'text-red-600' ?> font-semibold">
                                                        <?= $bulan['pertumbuhan'] >= 0 ? '+' : '' ?><?= $bulan['pertumbuhan'] ?>%
                                                    </span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="4" class="py-8 text-center text-gray-500">Tidak ada data laporan</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Download Laporan -->
                <div class="bg-gradient-to-r from-blue-500 to-indigo-600 p-8 rounded-lg shadow text-white">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-2xl font-bold mb-2">Unduh Laporan Lengkap</h3>
                            <p class="text-blue-100">Dapatkan laporan detail parkir dalam format PDF atau Excel</p>
                        </div>
                        <div class="space-x-3 flex">
                            <button class="bg-white text-blue-600 hover:bg-gray-100 transition px-6 py-3 rounded-lg font-semibold flex items-center">
                                <i class="fas fa-file-pdf mr-2"></i>PDF
                            </button>
                            <button class="bg-white text-blue-600 hover:bg-gray-100 transition px-6 py-3 rounded-lg font-semibold flex items-center">
                                <i class="fas fa-file-excel mr-2"></i>Excel
                            </button>
                        </div>
                    </div>
                </div>
            </main>
            <!-- End of Content -->

            <!-- Footer -->
            <footer class="bg-white border-t border-gray-200 p-4 text-center text-gray-600 text-sm">
                <p>© 2026 Parkify. All rights reserved.</p>
            </footer>
        </div>
    </div>
</body>
</html>
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                Pendapatan (Bulanan)</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $data['pendapatanBulanan']; ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-calendar fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Earnings (Monthly) Card Example -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-success shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                                Pendapatan (Tahunan)</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">Rp215,000</div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-dollar-sign fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Content Row -->

                    <div class="row">

                        <!-- Area Chart -->
                        <div class="col-xl-8 col-lg-7">
                            <div class="card shadow mb-4">
                                <!-- Card Header - Dropdown -->
                                <div
                                    class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                                    <h6 class="m-0 font-weight-bold text-primary">Grafik Parkir</h6>
                                </div>
                                <!-- Card Body -->
                                <div class="card-body">
                                    <div class="chart-area">
                                        <canvas id="myAreaChart"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Pie Chart -->
                        <div class="col-xl-4 col-lg-5">
                            <div class="card shadow mb-4">
                                <!-- Card Header - Dropdown -->
                                <div
                                    class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                                    <h6 class="m-0 font-weight-bold text-primary">Sumber Pendapatan</h6>
                                </div>
                                <!-- Card Body -->
                                <div class="card-body">
                                    <div class="chart-pie pt-4 pb-2">
                                        <canvas id="myPieChart"></canvas>
                                    </div>
                                    <div class="mt-4 text-center small">
                                        <span class="mr-2">
                                            <i class="fas fa-circle text-primary"></i> Direct
                                        </span>
                                        <span class="mr-2">
                                            <i class="fas fa-circle text-success"></i> Social
                                        </span>
                                        <span class="mr-2">
                                            <i class="fas fa-circle text-info"></i> Referral
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Content Row -->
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
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

            <!-- Footer -->
            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>Copyright &copy; Parkify 2026</span>
                    </div>
                </div>
            </footer>
            <!-- End of Footer -->

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <!-- Logout Modal-->
    <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Yakin untuk logout?</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">Click "Logout" dibawah ini jika kamu yakin untuk mengakhiri sesi.</div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Batal</button>
                    <a class="btn btn-primary" href="?url=auth/logout">Logout</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap core JavaScript-->
    <script src="<?= BASE_URL ?>assets/vendor/jquery/jquery.min.js"></script>
    <script src="<?= BASE_URL ?>assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="<?= BASE_URL ?>assets/vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="<?= BASE_URL ?>assets/js/sb-admin-2.min.js"></script>

    <!-- Page level plugins -->
    <script src="<?= BASE_URL ?>assets/vendor/chart.js/Chart.min.js"></script>

    <!-- Page level custom scripts -->
    <script src="<?= BASE_URL ?>assets/js/demo/chart-area-demo.js"></script>
    <script src="<?= BASE_URL ?>assets/js/demo/chart-pie-demo.js"></script>

</body>
