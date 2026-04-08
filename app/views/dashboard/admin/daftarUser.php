<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Parkify - Daftar User</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="<?= BASE_URL ?>assets/vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">

</head>

<body class="bg-gray-100">
    <div class="flex h-screen">

        <!-- Sidebar -->
        <div class="w-64 bg-slate-900 text-white flex flex-col">
            <div class="p-4 border-b border-slate-700">
                <div class="flex items-center">
                    <i class="bi bi-car-front text-2xl mr-2"></i>
                    <span class="text-xl font-bold">Parkify</span>
                </div>
            </div>
            <nav class="flex-1 p-4">
                <ul class="space-y-2">
                    <li><a href="?url=dashboard/index" class="block py-2 px-4 rounded hover:bg-slate-700"><i class="fas fa-tachometer-alt mr-2"></i>Dashboard</a></li>
                    <li><a href="?url=admin/daftarUser" class="block py-2 px-4 rounded hover:bg-slate-700"><i class="fas fa-users mr-2"></i>Daftar User</a></li>
                    <li><a href="?url=admin/tambahUser" class="block py-2 px-4 rounded hover:bg-slate-700"><i class="bi bi-person-add mr-2"></i>Tambah User</a></li>
                    <li><a href="?url=parkir/area" class="block py-2 px-4 rounded hover:bg-slate-700"><i class="bi bi-cone-striped mr-2"></i>Area</a></li>
                    <li><a href="?url=parkir/tarif" class="block py-2 px-4 rounded hover:bg-slate-700"><i class="fas fa-wrench mr-2"></i>Tarif</a></li>
                    <li><a href="?url=parkir/masuk" class="block py-2 px-4 rounded hover:bg-slate-700"><i class="fas fa-car mr-2"></i>Parkir Masuk</a></li>
                    <li><a href="?url=parkir/riwayat" class="block py-2 px-4 rounded hover:bg-slate-700"><i class="fas fa-history mr-2"></i>Riwayat</a></li>
                    <li><a href="?url=log/index" class="block py-2 px-4 rounded hover:bg-slate-700"><i class="fas fa-list mr-2"></i>Log</a></li>
                </ul>
            </nav>
        </div>
        <!-- End of Sidebar -->

        <div class="flex-1 flex flex-col">

            <!-- Header -->
            <header class="bg-white shadow p-4 flex justify-between items-center">
                <h1 class="text-2xl font-bold">Dashboard Admin</h1>
                <div class="flex items-center space-x-4">
                    <span>Admin</span>
                    <img src="<?= BASE_URL ?>assets/img/undraw_profile.svg" class="w-8 h-8 rounded-full">
                </div>
            </header>
            <!-- End of Header -->

            <main class="p-6 space-y-6">
                <!-- Cards -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                    <div class="bg-white p-6 rounded-lg shadow">
                        <div class="flex items-center">
                            <div class="p-3 bg-green-500 rounded-full">
                                <i class="fas fa-id-card text-white text-2xl"></i>
                            </div>
                            <div class="ml-4">
                                <p class="text-gray-600">
                                    Total User
                                </p>
                                <p class="text-2xl font-bold">
                                    <?= $totalUser ?>
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white p-6 rounded-lg shadow">
                        <div class="flex items-center">
                            <div class="p-3 bg-indigo-500 rounded-full">
                                <i class="fas fa-parking text-white text-2xl"></i>
                            </div>
                            <div class="ml-4">
                                <p class="text-gray-600">
                                    Jumlah Area Parkir
                                </p>
                                <p class="text-2xl font-bold">
                                    <?= $totalArea ?> Area
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white p-6 rounded-lg shadow col-span-1 md:col-span-2">
                        <h3 class="text-lg font-bold mb-4">Grafik Parkir</h3>
                        <canvas id="myChart"></canvas>
                    </div>
                </div>
                <!-- Status Area -->
                <div class="bg-white p-6 rounded-lg shadow">
                    <h2 class="text-xl font-bold mb-4">Status Area Parkir</h2>
                    <?php foreach ($persentase as $area): ?>
                    <div class="mb-4">
                        <div class="flex justify-between">
                            <span class="font-bold"><?= htmlspecialchars($area['nama_area']) ?></span>
                            <span><?= $area['persentase'] ?>%</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2.5">
                            <div class="bg-blue-600 h-2.5 rounded-full" style="width: <?= $area['persentase'] ?>%"></div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <!-- Slot Grid -->
                <div class="bg-white p-6 rounded-lg shadow">
                    <h2 class="text-xl font-bold mb-4">Status Slot Parkir</h2>
                    <div class="grid grid-cols-10 gap-4">
                        <?php
                        // Hardcode slot status for demo
                        $slots = [];
                        for ($i = 1; $i <= 20; $i++) {
                            $slots[$i] = rand(0, 1) ? 'occupied' : 'empty';
                        }
                        foreach ($slots as $slot => $status) {
                            $color = $status == 'occupied' ? 'bg-red-500' : 'bg-emerald-500';
                            $icon = $status == 'occupied' ? 'fas fa-car' : 'fas fa-parking';
                            $label = $slot <= 10 ? 'A' . $slot : 'B' . ($slot - 10);
                            echo "<div class='{$color} text-white p-4 rounded-lg flex flex-col items-center justify-center cursor-pointer hover:opacity-80'>";
                            echo "<i class='{$icon} text-2xl mb-2'></i>";
                            echo "<span class='font-bold'>{$label}</span>";
                            echo "</div>";
                        }
                        ?>
                    </div>
                </div>
            </main>


            <!-- Page Heading -->
            <h1 class="h3 mb-2 text-gray-800">Daftar User</h1>
            <div class="mb-4">
                <?php if (!empty($success)): ?>
                <p style="color:#22bb33">
                    <?= $success ?>
                </p>
                <?php endif; ?>
            </div>
            <!-- End of Page Heading -->

            <!-- DataTales Example -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Tabel Daftar User</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Lengkap</th>
                                    <th>Username</th>
                                    <th>Status Aktif</th>
                                    <th>Role</th>
                                    <th>Created At</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tfoot>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Lengkap</th>
                                    <th>Username</th>
                                    <th>Status Aktif</th>
                                    <th>Role</th>
                                    <th>Created At</th>
                                    <th>Action</th>
                                </tr>
                            </tfoot>

                            <tbody>
                                <?php $no = 1; foreach ($data as $row): ?>
                                <?php $stateAktif = $row['status_aktif'];
                                $realState = ($stateAktif == 1) ? 'aktif' : 'tidak Aktif' ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= $row['nama_lengkap'] ?></td>
                                    <td><?= $row['username'] ?></td>
                                    <td><?= $realState ?></td>
                                    <td><?= $row['role'] ?></td>
                                    <td><?= $row['created_at'] ?></td>
                                    <td></td>
                                </tr>
                                <?php endforeach ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <!-- End of DataTables -->



            <!-- Main Content -->


        </div>
        <!-- End of Main Content -->

        <!-- Logout Modal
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
        </div>-->
    </div>

    <!-- Bootstrap core JavaScript-->
    <!-- Page level plugins -->
    <script src="<?= BASE_URL ?>assets/vendor/datatables/jquery.dataTables.min.js"></script>
    <script src="<?= BASE_URL ?>assets/vendor/datatables/dataTables.bootstrap4.min.js"></script>

    <!-- Page level custom scripts -->
    <script src="<?= BASE_URL ?>assets/js/demo/datatables-demo.js"></script>

</body>

</html>