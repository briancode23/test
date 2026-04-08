<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Parkify - Riwayat Parkir</title>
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
            <nav class="flex-1 p-4 overflow-y-auto">
                <ul class="space-y-2">
                    <li><a href="?url=dashboard/index" class="block py-2 px-4 rounded hover:bg-slate-700"><i class="fas fa-tachometer-alt mr-2"></i>Dashboard</a></li>
                    <li><a href="?url=parkir/index" class="block py-2 px-4 rounded hover:bg-slate-700"><i class="fas fa-list mr-2"></i>Daftar Parkir Aktif</a></li>
                    <li><a href="?url=parkir/masuk" class="block py-2 px-4 rounded hover:bg-slate-700"><i class="fas fa-car mr-2"></i>Parkir Masuk</a></li>
                    <li><a href="?url=parkir/riwayat" class="block py-2 px-4 rounded hover:bg-slate-700 bg-slate-700"><i class="fas fa-history mr-2"></i>Riwayat Parkir</a></li>
                </ul>
            </nav>
        </div>
        <!-- End of Sidebar -->

        <!-- Main Content -->
        <div class="flex-1 flex flex-col">
            <!-- Header -->
            <header class="bg-white shadow p-4 flex justify-between items-center">
                <h1 class="text-2xl font-bold">Riwayat Parkir</h1>
                <div class="flex items-center space-x-4 relative group">
                    <button class="flex items-center space-x-2 hover:text-blue-500 transition">
                        <span class="text-sm font-semibold">Petugas</span>
                        <img src="<?= BASE_URL ?>assets/img/undraw_profile.svg" class="w-8 h-8 rounded-full">
                    </button>
                    <div class="hidden group-hover:block absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-xl z-50">
                        <a href="?url=profile/index" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 rounded-t-lg">
                            <i class="fas fa-user mr-2"></i> Profile
                        </a>
                        <button onclick="openLogoutModal()" class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 border-t">
                            <i class="fas fa-sign-out-alt mr-2"></i> Logout
                        </button>
                    </div>
                </div>
            </header>
            <!-- End of Header -->

            <!-- Content -->
            <main class="p-6 space-y-6 flex-1 overflow-y-auto">
                <!-- History Table -->
                <div class="bg-white p-6 rounded-lg shadow">
                    <h2 class="text-xl font-bold mb-6">Daftar Riwayat Parkir</h2>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead class="border-b-2 border-gray-300">
                                <tr>
                                    <th class="pb-3 font-semibold text-gray-700">No</th>
                                    <th class="pb-3 font-semibold text-gray-700">Plat Nomor</th>
                                    <th class="pb-3 font-semibold text-gray-700">Waktu Masuk</th>
                                    <th class="pb-3 font-semibold text-gray-700">Waktu Keluar</th>
                                    <th class="pb-3 font-semibold text-gray-700">Durasi</th>
                                    <th class="pb-3 font-semibold text-gray-700">Total Biaya</th>
                                    <th class="pb-3 font-semibold text-gray-700">Area</th>
                                    <th class="pb-3 font-semibold text-gray-700">Petugas</th>
                                    <th class="pb-3 font-semibold text-gray-700">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (isset($parkir) && !empty($parkir)): ?>
                                    <?php $no = 1; foreach ($parkir as $row): ?>
                                        <tr class="border-b border-gray-200 hover:bg-gray-50">
                                            <td class="py-3"><?= $no++ ?></td>
                                            <td class="py-3 font-semibold"><?= htmlspecialchars($row['plat_nomor']) ?></td>
                                            <td class="py-3 text-sm"><?= htmlspecialchars($row['waktu_masuk']) ?></td>
                                            <td class="py-3 text-sm"><?= htmlspecialchars($row['waktu_keluar']) ?></td>
                                            <td class="py-3"><?= $row['durasi_jam'] ?> jam</td>
                                            <td class="py-3 font-semibold">Rp <?= number_format($row['biaya_total'], 0, ',', '.') ?></td>
                                            <td class="py-3"><?= htmlspecialchars($row['nama_area']) ?></td>
                                            <td class="py-3"><?= htmlspecialchars($row['nama_lengkap']) ?></td>
                                            <td class="py-3">
                                                <a href="?url=parkir/struk/<?= $row['id_parkir'] ?>" class="inline-block bg-emerald-500 hover:bg-emerald-600 text-white px-3 py-1 rounded-lg text-sm font-semibold transition">
                                                    <i class="fas fa-receipt mr-1"></i>Struk
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="9" class="py-8 text-center text-gray-500">
                                            <i class="fas fa-inbox text-4xl mb-4 block text-gray-300"></i>
                                            Tidak ada data riwayat parkir
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </main>
            <!-- End of Content -->
        </div>
    </div>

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

    <script>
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

                    <!-- ================= TABEL PARKIR AKTIF ================= -->
                    <div class="card shadow mb-4">

                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold">
                                Riwayat Parkir Kendaraan
                            </h6>
                        </div>

                        <div class="card-body">

                            <div class="table-responsive">

                                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">

                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Plat</th>
                                            <th>Masuk</th>
                                            <th>Keluar</th>
                                            <th>Durasi</th>
                                            <th>Total</th>
                                            <th>Area</th>
                                            <th>Petugas</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tfoot>
                                        <tr>
                                            <th>No</th>
                                            <th>Plat</th>
                                            <th>Masuk</th>
                                            <th>Keluar</th>
                                            <th>Durasi</th>
                                            <th>Total</th>
                                            <th>Area</th>
                                            <th>Petugas</th>
                                            <th>Aksi</th>
                                        </tr>

                                    </tfoot>

                                    <tbody>
                                        <?php $no = 1; foreach ($parkir as $row): ?>
                                        <tr>
                                            <td><?= $no++ ?></td>
                                            <td><?= $row['plat_nomor'] ?></td>
                                            <td><?= $row['waktu_masuk'] ?></td>
                                            <td><?= $row['waktu_keluar'] ?></td>
                                            <td><?= $row['durasi_jam'] ?> jam</td>
                                            <td>Rp <?= number_format($row['biaya_total']) ?></td>
                                            <td><?= $row['nama_area'] ?></td>
                                            <td><?= $row['nama_lengkap'] ?></td>
                                            <td>
                                                <a href="?url=parkir/struk/<?= $row['id_parkir'] ?>"
                                                    class="btn btn-sm btn-success">
                                                    Struk
                                                </a>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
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
    </script>

</body>
</html>