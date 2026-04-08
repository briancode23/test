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
            <?php $role = strtolower($_SESSION['user']['role'] ?? 'petugas'); ?>
            <nav class="flex-1 p-4 overflow-y-auto">
                <ul class="space-y-2">
                    <li><a href="?url=dashboard/index" class="block py-2 px-4 rounded hover:bg-slate-700"><i class="fas fa-tachometer-alt mr-2"></i>Dashboard</a></li>
                    <?php if ($role === 'admin'): ?>
                        <li><a href="?url=admin/daftarUser" class="block py-2 px-4 rounded hover:bg-slate-700"><i class="fas fa-users mr-2"></i>Daftar User</a></li>
                        <li><a href="?url=admin/tambahUser" class="block py-2 px-4 rounded hover:bg-slate-700"><i class="fas fa-user-plus mr-2"></i>Tambah User</a></li>
                        <li><a href="?url=parkir/area" class="block py-2 px-4 rounded hover:bg-slate-700"><i class="fas fa-parking mr-2"></i>Area</a></li>
                        <li><a href="?url=parkir/tarif" class="block py-2 px-4 rounded hover:bg-slate-700"><i class="fas fa-wrench mr-2"></i>Tarif</a></li>
                        <li><a href="?url=parkir/masuk" class="block py-2 px-4 rounded hover:bg-slate-700"><i class="fas fa-car mr-2"></i>Parkir Masuk</a></li>
                        <li><a href="?url=parkir/riwayat" class="block py-2 px-4 rounded bg-slate-700"><i class="fas fa-history mr-2"></i>Riwayat Parkir</a></li>
                        <li><a href="?url=log/index" class="block py-2 px-4 rounded hover:bg-slate-700"><i class="fas fa-list mr-2"></i>Log Aktivitas</a></li>
                    <?php else: ?>
                        <li><a href="?url=parkir/index" class="block py-2 px-4 rounded hover:bg-slate-700"><i class="fas fa-list mr-2"></i>Daftar Parkir Aktif</a></li>
                        <li><a href="?url=parkir/masuk" class="block py-2 px-4 rounded hover:bg-slate-700"><i class="fas fa-car mr-2"></i>Parkir Masuk</a></li>
                        <li><a href="?url=parkir/riwayat" class="block py-2 px-4 rounded bg-slate-700"><i class="fas fa-history mr-2"></i>Riwayat Parkir</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
        <!-- End of Sidebar -->

        <!-- Main Content -->
        <div class="flex-1 flex flex-col">
            <!-- Header -->
            <header class="bg-white shadow p-4 flex justify-between items-center">
                <h1 class="text-2xl font-bold">Riwayat Parkir</h1>
                <div class="flex items-center space-x-4 relative">
                    <button id="userMenuButton" onclick="toggleUserMenu()" class="flex items-center space-x-2 hover:text-blue-500 transition focus:outline-none" type="button">
                        <span class="text-sm font-semibold"><?= htmlspecialchars(ucfirst($role)) ?></span>
                        <img src="<?= BASE_URL ?>assets/img/undraw_profile.svg" class="w-8 h-8 rounded-full">
                    </button>
                    <div id="userMenuDropdown" class="hidden absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-xl z-50">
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
    <div id="logoutModal" class="hidden fixed top-0 left-0 w-full h-full bg-black bg-opacity-50 z-50">
        <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 bg-white rounded-lg shadow-2xl max-w-md w-full mx-4">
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
        function toggleUserMenu() {
            document.getElementById('userMenuDropdown').classList.toggle('hidden');
        }

        function openLogoutModal() {
            document.getElementById('logoutModal').classList.remove('hidden');
        }

        function closeLogoutModal() {
            document.getElementById('logoutModal').classList.add('hidden');
        }

        document.addEventListener('click', function(e) {
            var button = document.getElementById('userMenuButton');
            var menu = document.getElementById('userMenuDropdown');
            if (button && menu && !button.contains(e.target) && !menu.contains(e.target)) {
                menu.classList.add('hidden');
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
