<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Parkify - Dashboard Petugas</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
                    <li><a href="?url=parkir/index" class="block py-2 px-4 rounded hover:bg-slate-700 transition"><i class="fas fa-parking mr-2"></i>Daftar Parkir Aktif</a></li>
                    <li><a href="?url=parkir/masuk" class="block py-2 px-4 rounded hover:bg-slate-700 transition"><i class="fas fa-arrow-right mr-2"></i>Parkir Masuk</a></li>
                    <li><a href="?url=parkir/riwayat" class="block py-2 px-4 rounded hover:bg-slate-700 transition"><i class="fas fa-history mr-2"></i>Riwayat Parkir</a></li>
                </ul>
            </nav>
            <div class="p-4 border-t border-slate-700">
                <button type="button" onclick="openLogoutModal()" class="w-full py-2 px-4 rounded hover:bg-red-600 transition font-semibold text-white">
                    <i class="fas fa-sign-out-alt mr-2"></i>Logout
                </button>
            </div>
        </div>
        <!-- End of Sidebar -->

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Header -->
            <header class="bg-white shadow p-4 flex justify-between items-center">
                <h1 class="text-2xl font-bold text-slate-900">Dashboard Petugas</h1>
                <div class="flex items-center space-x-4">
                    <span class="text-gray-600">Petugas</span>
                    <img src="<?= BASE_URL ?>assets/img/undraw_profile.svg" class="w-10 h-10 rounded-full bg-gray-300">
                </div>
            </header>
            <!-- End of Header -->

            <!-- Content -->
            <main class="flex-1 overflow-y-auto p-6 space-y-6">
                <!-- Status Cards: 3 kolom grid -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <!-- Card 1: Kendaraan Masuk Hari Ini -->
                    <div class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition">
                        <div class="flex items-center">
                            <div class="p-4 bg-blue-500 rounded-full">
                                <i class="fas fa-arrow-right text-white text-2xl"></i>
                            </div>
                            <div class="ml-4">
                                <p class="text-gray-600 text-sm font-semibold">Kendaraan Masuk Hari Ini</p>
                                <p class="text-3xl font-bold text-slate-900"><?= isset($hariIni) ? $hariIni : 0 ?></p>
                            </div>
                        </div>
                    </div>

                    <!-- Card 2: Total Kendaraan Keluar Hari Ini -->
                    <div class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition">
                        <div class="flex items-center">
                            <div class="p-4 bg-emerald-500 rounded-full">
                                <i class="fas fa-arrow-left text-white text-2xl"></i>
                            </div>
                            <div class="ml-4">
                                <p class="text-gray-600 text-sm font-semibold">Kendaraan Keluar Hari Ini</p>
                                <p class="text-3xl font-bold text-slate-900"><?= isset($hariIniOut) ? $hariIniOut : 0 ?></p>
                            </div>
                        </div>
                    </div>

                    <!-- Card 3: Status Area Parkir (akan ditampilkan chart) -->
                    <div class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition">
                        <div class="flex items-center">
                            <div class="p-4 bg-orange-500 rounded-full">
                                <i class="fas fa-chart-bar text-white text-2xl"></i>
                            </div>
                            <div class="ml-4">
                                <p class="text-gray-600 text-sm font-semibold">Area Parkir</p>
                                <p class="text-3xl font-bold text-slate-900"><?= isset($totalArea) ? $totalArea : 0 ?></p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Status Area Parkir - Horizontal Progress Bars -->
                <div class="bg-white p-6 rounded-lg shadow">
                    <h2 class="text-xl font-bold text-slate-900 mb-6 flex items-center">
                        <i class="fas fa-parking text-blue-500 mr-3"></i>Status Area Parkir
                    </h2>
                    
                    <?php if (isset($persentase) && !empty($persentase)): ?>
                        <div class="space-y-6">
                            <?php foreach ($persentase as $area): 
                                $percent = isset($area['persentase']) ? $area['persentase'] : 0;
                                
                                // Determine color based on percentage
                                if ($percent < 50):
                                    $bgColor = 'bg-emerald-500';
                                    $statusText = 'Tersedia';
                                elseif ($percent < 80):
                                    $bgColor = 'bg-yellow-500';
                                    $statusText = 'Hampir Penuh';
                                else:
                                    $bgColor = 'bg-red-500';
                                    $statusText = 'Penuh';
                                endif;
                            ?>
                                <div>
                                    <div class="flex justify-between items-center mb-2">
                                        <h4 class="font-bold text-slate-900"><?= htmlspecialchars($area['nama_area']) ?></h4>
                                        <span class="text-sm font-semibold text-gray-600"><?= $percent ?>% - <?= $statusText ?></span>
                                    </div>
                                    <div class="w-full bg-gray-200 rounded-full h-3">
                                        <div class="<?= $bgColor ?> h-3 rounded-full transition-all duration-300" style="width: <?= $percent ?>%"></div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <p class="text-gray-500 text-center py-4">Tidak ada data area parkir</p>
                    <?php endif; ?>
                </div>

                <!-- Slot Grid: Visualisasi 20 kotak (A1-A10, B1-B10) -->
                <div class="bg-white p-6 rounded-lg shadow">
                    <h2 class="text-xl font-bold text-slate-900 mb-6 flex items-center">
                        <i class="fas fa-th text-blue-500 mr-3"></i>Status Slot Parkir
                    </h2>
                    <div class="grid grid-cols-5 md:grid-cols-10 gap-3">
                        <?php
                        // Generate 20 slots: A1-A10, B1-B10
                        $slots = [];
                        for ($i = 1; $i <= 20; $i++) {
                            $label = $i <= 10 ? 'A' . $i : 'B' . ($i - 10);
                            // Random status for demo - should come from database
                            $status = rand(0, 1) ? 'occupied' : 'empty';
                            $slots[$label] = $status;
                        }
                        
                        foreach ($slots as $label => $status):
                            $bgColor = $status == 'occupied' ? 'bg-red-500' : 'bg-emerald-500';
                            $icon = $status == 'occupied' ? 'fas fa-car' : 'fas fa-check';
                            $hoverClass = $status == 'occupied' ? 'hover:bg-red-600' : 'hover:bg-emerald-600';
                        ?>
                            <div class="<?= $bgColor ?> <?= $hoverClass ?> text-white p-3 rounded-lg flex flex-col items-center justify-center cursor-pointer transition duration-200 shadow hover:shadow-md">
                                <i class="<?= $icon ?> text-lg mb-1"></i>
                                <span class="text-xs font-bold"><?= $label ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="mt-6 flex gap-6 text-sm">
                        <div class="flex items-center">
                            <div class="w-4 h-4 bg-emerald-500 rounded mr-2"></div>
                            <span class="text-gray-600">Tersedia</span>
                        </div>
                        <div class="flex items-center">
                            <div class="w-4 h-4 bg-red-500 rounded mr-2"></div>
                            <span class="text-gray-600">Terisi</span>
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
        function openLogoutModal() {
            document.getElementById('logoutModal').classList.remove('hidden');
        }

        function closeLogoutModal() {
            document.getElementById('logoutModal').classList.add('hidden');
        }

        document.getElementById('logoutModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeLogoutModal();
            }
        });

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeLogoutModal();
            }
        });
    </script>
</body>
</html>