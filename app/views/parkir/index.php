<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Parkify - Daftar Parkir Aktif</title>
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
                    <?php if ($_SESSION['user']['role'] == 'petugas'): ?>
                    <li><a href="?url=parkir/index" class="block py-2 px-4 rounded bg-slate-700"><i class="fas fa-parking mr-2"></i>Daftar Parkir</a></li>
                    <li><a href="?url=parkir/masuk" class="block py-2 px-4 rounded hover:bg-slate-700"><i class="fas fa-car mr-2"></i>Parkir Masuk</a></li>
                    <li><a href="?url=parkir/riwayat" class="block py-2 px-4 rounded hover:bg-slate-700"><i class="fas fa-history mr-2"></i>Riwayat</a></li>
                    <?php elseif ($_SESSION['user']['role'] == 'admin'): ?>
                    <li><a href="?url=admin/daftarUser" class="block py-2 px-4 rounded hover:bg-slate-700"><i class="fas fa-users mr-2"></i>Daftar User</a></li>
                    <li><a href="?url=admin/tambahUser" class="block py-2 px-4 rounded hover:bg-slate-700"><i class="fas fa-user-plus mr-2"></i>Tambah User</a></li>
                    <li><a href="?url=parkir/area" class="block py-2 px-4 rounded hover:bg-slate-700"><i class="fas fa-parking mr-2"></i>Area</a></li>
                    <li><a href="?url=parkir/tarif" class="block py-2 px-4 rounded hover:bg-slate-700"><i class="fas fa-wrench mr-2"></i>Tarif</a></li>
                    <li><a href="?url=parkir/masuk" class="block py-2 px-4 rounded hover:bg-slate-700"><i class="fas fa-car mr-2"></i>Parkir Masuk</a></li>
                    <li><a href="?url=parkir/riwayat" class="block py-2 px-4 rounded hover:bg-slate-700"><i class="fas fa-history mr-2"></i>Riwayat</a></li>
                    <li><a href="?url=log/index" class="block py-2 px-4 rounded hover:bg-slate-700"><i class="fas fa-list mr-2"></i>Log</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
        <!-- End of Sidebar -->

        <!-- Main Content -->
        <div class="flex-1 flex flex-col">
            <!-- Header -->
            <header class="bg-white shadow p-4 flex justify-between items-center">
                <h1 class="text-2xl font-bold">Manajemen Parkir</h1>
                <div class="relative">
                    <button id="userMenuBtn" type="button" onclick="toggleUserMenu()" class="flex items-center space-x-2 hover:text-blue-500 transition">
                        <span class="text-sm font-semibold"><?= htmlspecialchars($roleText) ?></span>
                        <img src="<?= BASE_URL ?>assets/img/undraw_profile.svg" class="w-8 h-8 rounded-full">
                    </button>
                    <div id="userMenu" class="hidden absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-xl z-50">
                        <a href="?url=profile/index" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 rounded-t-lg">
                            <i class="fas fa-user mr-2"></i>Profile
                        </a>
                        <button onclick="openLogoutModal()" type="button" class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 border-t">
                            <i class="fas fa-sign-out-alt mr-2"></i>Logout
                        </button>
                    </div>
                </div>
            </header>
            <!-- End of Header -->

            <!-- Content -->
            <main class="p-6 space-y-6 flex-1 overflow-y-auto">
                <div class="flex items-center space-x-2">
                    <a href="?url=parkir/masuk" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg flex items-center space-x-2">
                        <i class="fas fa-plus"></i><span>Parkir Masuk</span>
                    </a>
                </div>

                <div class="bg-white p-6 rounded-lg shadow">
                    <h2 class="text-xl font-bold mb-4">Kendaraan Sedang Parkir</h2>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead class="border-b-2 border-gray-300">
                                <tr>
                                    <th class="pb-3 font-semibold text-gray-700">No</th>
                                    <th class="pb-3 font-semibold text-gray-700">No Polisi</th>
                                    <th class="pb-3 font-semibold text-gray-700">Jenis</th>
                                    <th class="pb-3 font-semibold text-gray-700">Nama Area</th>
                                    <th class="pb-3 font-semibold text-gray-700">Waktu Masuk</th>
                                    <th class="pb-3 font-semibold text-gray-700">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($parkir)): ?>
                                    <?php $no = 1; foreach ($parkir as $row): ?>
                                    <tr class="border-b border-gray-200 hover:bg-gray-50">
                                        <td class="py-3"><?= $no++ ?></td>
                                        <td class="py-3 font-semibold"><?= htmlspecialchars($row['plat_nomor']) ?></td>
                                        <td class="py-3"><?= htmlspecialchars($row['jenis_kendaraan']) ?></td>
                                        <td class="py-3"><?= htmlspecialchars($row['nama_area']) ?></td>
                                        <td class="py-3"><?= date('d/m/Y H:i', strtotime($row['waktu_masuk'])) ?></td>
                                        <td class="py-3">
                                            <a href="?url=parkir/keluar/<?= $row['id_parkir'] ?>" class="bg-emerald-500 hover:bg-emerald-600 text-white px-3 py-1 rounded text-sm inline-flex items-center space-x-1">
                                                <i class="fas fa-arrow-right"></i><span>Keluar</span>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr class="border-b border-gray-200">
                                        <td colspan="6" class="py-8 text-center text-gray-500">
                                            <p><i class="fas fa-inbox text-3xl mb-2"></i></p>
                                            <p>Tidak ada kendaraan yang sedang parkir</p>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- Logout Modal-->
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
        // Logout Modal Functions
        function toggleUserMenu() {
            var userMenu = document.getElementById('userMenu');
            if (userMenu) userMenu.classList.toggle('hidden');
        }

        function openLogoutModal() {
            document.getElementById('logoutModal').classList.remove('hidden');
        }

        function closeLogoutModal() {
            document.getElementById('logoutModal').classList.add('hidden');
        }

        document.addEventListener('click', function(e) {
            var userMenuBtn = document.getElementById('userMenuBtn');
            var userMenu = document.getElementById('userMenu');
            if (userMenu && userMenuBtn && !userMenu.contains(e.target) && !userMenuBtn.contains(e.target)) {
                userMenu.classList.add('hidden');
            }
        });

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
