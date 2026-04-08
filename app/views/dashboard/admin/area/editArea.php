<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Parkify - Edit Area Parkir</title>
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
                    <li><a href="?url=admin/daftarUser" class="block py-2 px-4 rounded hover:bg-slate-700"><i class="fas fa-users mr-2"></i>Daftar User</a></li>
                    <li><a href="?url=admin/tambahUser" class="block py-2 px-4 rounded hover:bg-slate-700"><i class="fas fa-user-plus mr-2"></i>Tambah User</a></li>
                    <li><a href="?url=parkir/area" class="block py-2 px-4 rounded hover:bg-slate-700"><i class="fas fa-parking mr-2"></i>Area</a></li>
                    <li><a href="?url=parkir/tarif" class="block py-2 px-4 rounded hover:bg-slate-700"><i class="fas fa-wrench mr-2"></i>Tarif</a></li>
                    <li><a href="?url=parkir/masuk" class="block py-2 px-4 rounded hover:bg-slate-700"><i class="fas fa-car mr-2"></i>Parkir Masuk</a></li>
                    <li><a href="?url=parkir/riwayat" class="block py-2 px-4 rounded hover:bg-slate-700"><i class="fas fa-history mr-2"></i>Riwayat</a></li>
                    <li><a href="?url=log/index" class="block py-2 px-4 rounded hover:bg-slate-700"><i class="fas fa-list mr-2"></i>Log</a></li>
                </ul>
            </nav>
        </div>
        <!-- End of Sidebar -->

        <!-- Main Content -->
        <div class="flex-1 flex flex-col">
            <!-- Header -->
            <header class="bg-white shadow p-4 flex justify-between items-center">
                <h1 class="text-2xl font-bold">Edit Area Parkir</h1>
                <div class="relative">
                    <button id="userMenuBtn" type="button" onclick="toggleUserMenu()" class="flex items-center space-x-2 hover:text-blue-500 transition">
                        <span class="text-sm font-semibold">Admin</span>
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
                <div class="bg-white p-6 rounded-lg shadow max-w-2xl">
                    <h2 class="text-xl font-bold mb-4">Edit Area Parkir</h2>
                    
                    <?php if (!empty($error)): ?>
                    <div class="mb-4 p-4 bg-red-50 border-l-4 border-red-500 text-red-700">
                        <?= $error ?>
                    </div>
                    <?php endif; ?>

                    <form method="POST" class="space-y-4">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Area</label>
                            <input type="text" name="nama_area" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" value="<?= htmlspecialchars($data['nama_area']) ?>" required>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Kapasitas</label>
                            <input type="number" name="kapasitas" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" value="<?= $data['kapasitas'] ?>" required>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Terisi</label>
                            <input type="number" name="terisi" class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-100" value="<?= $data['terisi'] ?>" readonly>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Keterangan</label>
                            <textarea name="keterangan" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" rows="3" required><?= htmlspecialchars($data['keterangan']) ?></textarea>
                        </div>

                        <div class="flex space-x-3 pt-4">
                            <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-2 rounded-lg flex items-center space-x-2">
                                <i class="fas fa-save"></i><span>Simpan</span>
                            </button>
                            <a href="?url=parkir/area" class="bg-gray-400 hover:bg-gray-500 text-white px-6 py-2 rounded-lg flex items-center space-x-2">
                                <i class="fas fa-times"></i><span>Kembali</span>
                            </a>
                        </div>
                    </form>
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
