<?php include '../app/Views/template/header_ortu.php'; ?>
<?php include '../app/Views/template/sidebar_ortu.php'; ?>

<div class="min-h-screen bg-gradient-to-br from-blue-50 via-indigo-50 to-purple-50">
    <!-- Header Section -->
    <div class="bg-white shadow-sm border-b border-gray-200">
        <div class="p-6">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Dashboard Orang Tua</h1>
                    <p class="text-gray-600 mt-1">Pantau perkembangan anak Anda dengan mudah</p>
                </div>
                <div class="text-right">
                    <p class="text-sm text-gray-500">Terakhir diperbarui</p>
                    <p class="text-sm font-medium text-gray-900"><?php echo date('d M Y, H:i'); ?></p>
                </div>
            </div>
        </div>
    </div>

    <div class="p-6">
        <!-- Quick Stats Overview -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <div class="flex items-center">
                    <div class="p-3 bg-blue-100 rounded-lg">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Total Anak</p>
                        <p class="text-2xl font-bold text-gray-900"><?php echo count($siswaList ?? []); ?></p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <div class="flex items-center">
                    <div class="p-3 bg-green-100 rounded-lg">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Kehadiran Aktif</p>
                        <p class="text-2xl font-bold text-gray-900"><?php echo count(array_filter($siswaList ?? [], function($s) { return ($s['rekap_absensi']['hadir'] ?? 0) > 0; })); ?></p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <div class="flex items-center">
                    <div class="p-3 bg-yellow-100 rounded-lg">
                        <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Tabungan Aktif</p>
                        <p class="text-2xl font-bold text-gray-900"><?php echo count(array_filter($siswaList ?? [], function($s) { return ($s['rekap_tabungan']['setor'] ?? 0) > 0; })); ?></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Children Cards Section -->
        <div class="mb-6">
            <h2 class="text-2xl font-bold text-gray-900 mb-2 flex items-center">
                <span class="mr-3">👧👦</span>
                Data Anak Anda
            </h2>
            <p class="text-gray-600 mb-6">Informasi lengkap tentang aktivitas dan perkembangan anak</p>
        </div>

        <div class="space-y-8">
            <?php if (!empty($siswaList)) : ?>
                <?php foreach ($siswaList as $index => $siswa) : ?>
                    <div class="bg-white rounded-2xl shadow-lg border border-gray-200 overflow-hidden hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
                        
                        <!-- Header Card with Gradient -->
                        <div class="bg-gradient-to-r from-blue-600 to-purple-600 p-6 text-white">
                            <div class="flex items-start justify-between">
                                <div class="flex items-center space-x-4">
                                    <div class="w-16 h-16 bg-white/20 rounded-full flex items-center justify-center backdrop-blur-sm">
                                        <span class="text-2xl font-bold"><?php echo strtoupper(substr($siswa['nama_siswa'], 0, 1)); ?></span>
                                    </div>
                                    <div>
                                        <h3 class="text-2xl font-bold mb-1"><?php echo $siswa['nama_siswa']; ?></h3>
                                        <div class="flex items-center space-x-4 text-blue-100 text-sm">
                                            <span>NISN: <?php echo $siswa['nisn']; ?></span>
                                            <span>|</span>
                                            <span><?php echo $siswa['kelompok']; ?></span>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="text-right">
                                    <div class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-white/20 backdrop-blur-sm">
                                        <?php echo $siswa['jenis_kelamin'] == 'L' ? '👦 Laki-laki' : '👧 Perempuan'; ?>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="p-6">
                            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                                
                                <!-- Student Photo & Info -->
                                <div class="lg:col-span-1">
                                    <div class="text-center mb-6">
                                        <?php if (!empty($siswa['foto']) && file_exists("../public/uploads/" . $siswa['foto'])) : ?>
                                            <div class="relative inline-block">
                                                <img src="/project_tk/public/uploads/<?php echo $siswa['foto']; ?>" 
                                                     alt="Foto <?php echo $siswa['nama_siswa']; ?>" 
                                                     class="w-40 h-40 object-cover rounded-full mx-auto border-4 border-white shadow-lg">
                                                <div class="absolute bottom-2 right-2 w-6 h-6 bg-green-500 rounded-full border-2 border-white"></div>
                                            </div>
                                        <?php else : ?>
                                            <div class="w-40 h-40 mx-auto flex items-center justify-center bg-gradient-to-br from-blue-400 to-purple-500 text-white text-6xl font-bold rounded-full shadow-lg">
                                                <?php echo strtoupper(substr($siswa['nama_siswa'], 0, 1)); ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>

                                    <!-- Student Details -->
                                    <div class="space-y-3 text-sm">
                                        <div class="flex items-start space-x-3 p-3 bg-gray-50 rounded-lg">
                                            <svg class="w-4 h-4 text-gray-500 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"></path>
                                            </svg>
                                            <div>
                                                <p class="font-medium text-gray-900">Tanggal Lahir</p>
                                                <p class="text-gray-600"><?php echo $siswa['tempat_lahir'] . ', ' . date('d M Y', strtotime($siswa['tgl_lahir'])); ?></p>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Action Button -->
                                    <div class="mt-6">
                                        <a href="index.php?url=orangtua/detail-anak&id=<?php echo $siswa['id_siswa']; ?>" 
                                           class="w-full inline-flex items-center justify-center px-6 py-3 bg-gradient-to-r from-green-500 to-green-600 text-white font-medium rounded-xl hover:from-green-600 hover:to-green-700 transition-all duration-200 shadow-md hover:shadow-lg">
                                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                            </svg>
                                            Lihat Detail Lengkap
                                        </a>
                                    </div>
                                </div>

                                <!-- Charts Section -->
                                <div class="lg:col-span-2">
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                        
                                        <!-- Attendance Chart -->
                                        <div class="bg-gradient-to-br from-blue-50 to-indigo-50 rounded-xl p-6 border border-blue-100">
                                            <div class="text-center mb-4">
                                                <h4 class="text-lg font-bold text-gray-800 mb-2 flex items-center justify-center">
                                                    <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                                    </svg>
                                                    Rekap Kehadiran
                                                </h4>
                                                <div class="w-36 h-36 mx-auto relative">
                                                    <canvas id="chartAbsensi_<?php echo $siswa['id_siswa']; ?>"></canvas>
                                                </div>
                                            </div>
                                            
                                            <!-- Attendance Summary -->
                                            <div class="grid grid-cols-4 gap-3 mt-4">
                                                <div class="text-center p-2 bg-white rounded-lg shadow-sm">
                                                    <p class="text-xs text-gray-600">Hadir</p>
                                                    <p class="font-bold text-green-600"><?= $siswa['rekap_absensi']['hadir'] ?? 0 ?></p>
                                                </div>
                                                <div class="text-center p-2 bg-white rounded-lg shadow-sm">
                                                    <p class="text-xs text-yellow-600">Sakit</p>
                                                    <p class="font-bold text-yellow-600"><?= $siswa['rekap_absensi']['sakit'] ?? 0 ?></p>
                                                </div>
                                                <div class="text-center p-2 bg-white rounded-lg shadow-sm">
                                                    <p class="text-xs text-blue-600">Izin</p>
                                                    <p class="font-bold text-blue-600"><?= $siswa['rekap_absensi']['izin'] ?? 0 ?></p>
                                                </div>
                                                <div class="text-center p-2 bg-white rounded-lg shadow-sm">
                                                    <p class="text-xs text-red-600">Tidak Hadir</p>
                                                    <p class="font-bold text-red-600"><?= $siswa['rekap_absensi']['alpa'] ?? 0 ?></p>
                                                </div>
                                                <div class="text-center p-2 bg-white rounded-lg shadow-sm">
                                                    <p class="text-xs text-gray-600">Total</p>
                                                    <p class="font-bold text-gray-800"><?= ($siswa['rekap_absensi']['hadir'] ?? 0) + ($siswa['rekap_absensi']['sakit'] ?? 0) + ($siswa['rekap_absensi']['izin'] ?? 0) + ($siswa['rekap_absensi']['alpa'] ?? 0) ?></p>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Savings Chart -->
                                        <div class="bg-gradient-to-br from-orange-50 to-yellow-50 rounded-xl p-6 border border-orange-100">
                                            <div class="text-center mb-4">
                                                <h4 class="text-lg font-bold text-gray-800 mb-2 flex items-center justify-center">
                                                    <svg class="w-5 h-5 mr-2 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                                                    </svg>
                                                    Rekap Tabungan
                                                </h4>
                                                <div class="w-36 h-36 mx-auto relative">
                                                    <canvas id="chartTabungan_<?php echo $siswa['id_siswa']; ?>"></canvas>
                                                </div>
                                            </div>
                                            
                                            <!-- Savings Summary -->
                                            <div class="grid grid-cols-3 gap-3 mt-4">
                                                <div class="text-center p-2 bg-white rounded-lg shadow-sm">
                                                    <p class="text-xs text-gray-600">Setoran</p>
                                                    <p class="font-bold text-blue-600">Rp <?= number_format($siswa['rekap_tabungan']['setor'] ?? 0, 0, ',', '.') ?></p>
                                                </div>
                                                <div class="text-center p-2 bg-white rounded-lg shadow-sm">
                                                    <p class="text-xs text-gray-600">Penarikan</p>
                                                    <p class="font-bold text-red-600">Rp <?= number_format($siswa['rekap_tabungan']['tarik'] ?? 0, 0, ',', '.') ?></p>
                                                </div>
                                                <div class="text-center p-2 bg-white rounded-lg shadow-sm">
                                                    <p class="text-xs text-gray-600">Saldo</p>
                                                    <p class="font-bold text-green-600">Rp <?= number_format(($siswa['rekap_tabungan']['setor'] ?? 0) - ($siswa['rekap_tabungan']['tarik'] ?? 0), 0, ',', '.') ?></p>
                                                </div>
                                            </div>
                                        </div>
                                        
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else : ?>
                <!-- Empty State -->
                <div class="text-center py-16">
                    <div class="w-64 h-64 mx-auto mb-8 bg-gray-100 rounded-full flex items-center justify-center">
                        <svg class="w-32 h-32 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-2">Belum Ada Data Anak</h3>
                    <p class="text-gray-600 max-w-md mx-auto">Saat ini belum ada data anak yang terdaftar. Silakan hubungi pihak sekolah untuk informasi lebih lanjut.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Enhanced Chart Configuration -->
<script>
// Set Chart.js global defaults
Chart.defaults.font.family = '"Inter", "system-ui", "sans-serif"';
Chart.defaults.font.size = 12;

<?php foreach ($siswaList as $siswa) : ?>
// Attendance Chart with enhanced styling
new Chart(document.getElementById('chartAbsensi_<?php echo $siswa['id_siswa']; ?>').getContext('2d'), {
    type: 'doughnut',
    data: {
        labels: ['Hadir', 'Sakit', 'Izin', 'Alpa'],
        datasets: [{
            data: [
                <?= $siswa['rekap_absensi']['hadir'] ?? 0 ?>,
                <?= $siswa['rekap_absensi']['sakit'] ?? 0 ?>,
                <?= $siswa['rekap_absensi']['izin'] ?? 0 ?>,
                <?= $siswa['rekap_absensi']['alpa'] ?? 0 ?>
            ],
            backgroundColor: [
                '#10B981', // Green for present
                '#F59E0B', // Yellow for sick  
                '#3B82F6', // Blue for permission
                '#EF4444'  // Red for absent
            ],
            borderColor: '#FFFFFF',
            borderWidth: 3,
            hoverBorderWidth: 4,
            hoverOffset: 8
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        plugins: {
            legend: {
                position: 'bottom',
                labels: {
                    padding: 15,
                    usePointStyle: true,
                    pointStyle: 'circle',
                    font: {
                        size: 11,
                        weight: '500'
                    }
                }
            },
            tooltip: {
                backgroundColor: 'rgba(0, 0, 0, 0.8)',
                titleColor: '#FFFFFF',
                bodyColor: '#FFFFFF',
                borderColor: 'rgba(255, 255, 255, 0.1)',
                borderWidth: 1,
                cornerRadius: 8,
                displayColors: false,
                callbacks: {
                    label: function(context) {
                        const total = context.dataset.data.reduce((a, b) => a + b, 0);
                        const percentage = ((context.parsed * 100) / total).toFixed(1);
                        return `${context.label}: ${context.parsed} (${percentage}%)`;
                    }
                }
            }
        },
        cutout: '70%',
        elements: {
            arc: {
                borderRadius: 4
            }
        }
    }
});

// Savings Chart with enhanced styling  
new Chart(document.getElementById('chartTabungan_<?php echo $siswa['id_siswa']; ?>').getContext('2d'), {
    type: 'doughnut',
    data: {
        labels: ['Setoran', 'Penarikan'],
        datasets: [{
            data: [
                <?= $siswa['rekap_tabungan']['setor'] ?? 0 ?>,
                <?= $siswa['rekap_tabungan']['tarik'] ?? 0 ?>
            ],
            backgroundColor: [
                '#3B82F6', // Blue for deposits
                '#F97316'  // Orange for withdrawals
            ],
            borderColor: '#FFFFFF',
            borderWidth: 3,
            hoverBorderWidth: 4,
            hoverOffset: 8
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        plugins: {
            legend: {
                position: 'bottom',
                labels: {
                    padding: 15,
                    usePointStyle: true,
                    pointStyle: 'circle',
                    font: {
                        size: 11,
                        weight: '500'
                    }
                }
            },
            tooltip: {
                backgroundColor: 'rgba(0, 0, 0, 0.8)',
                titleColor: '#FFFFFF',
                bodyColor: '#FFFFFF',
                borderColor: 'rgba(255, 255, 255, 0.1)',
                borderWidth: 1,
                cornerRadius: 8,
                displayColors: false,
                callbacks: {
                    label: function(context) {
                        return `${context.label}: Rp ${new Intl.NumberFormat('id-ID').format(context.parsed)}`;
                    }
                }
            }
        },
        cutout: '70%',
        elements: {
            arc: {
                borderRadius: 4
            }
        }
    }
});
<?php endforeach; ?>
</script>

<?php include '../app/Views/template/footer.php'; ?>