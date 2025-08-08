<?php include '../app/Views/template/header_guru.php'; ?>
<?php include '../app/Views/template/sidebar_guru.php'; ?>

<div class="min-h-screen pt-12 ml-64 p-6">
    <h2 class="text-3xl font-bold mb-6">Dashboard Guru</h2>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="flex items-center bg-blue-600 text-white p-5 rounded-xl shadow-lg">
            <div class="text-4xl mr-4">
                📚
            </div>
            <div>
                <h3 class="text-lg">Siswa Kelompok <?= $_SESSION['kelompok'] ?></h3>
                <p class="text-3xl font-bold"><?= $jumlah_siswa ?></p>
            </div>
        </div>
        <div class="flex items-center bg-green-500 text-white p-5 rounded-xl shadow-lg">
            <div class="text-4xl mr-4">✅</div>
            <div>
                <h3 class="text-lg">Total Hadir</h3>
                <p class="text-3xl font-bold"><?= $rekapStatus['Hadir'] ?></p>
            </div>
        </div>
        <div class="flex items-center bg-yellow-500 text-white p-5 rounded-xl shadow-lg">
            <div class="text-4xl mr-4">📊</div>
            <div>
                <h3 class="text-lg">Total Absensi</h3>
                <p class="text-3xl font-bold">
                    <?= array_sum($rekapStatus) ?>
                </p>
            </div>
        </div>
        
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white p-6 rounded-xl shadow-lg">
            <h3 class="text-xl font-bold mb-4">Grafik Kehadiran</h3>
            <canvas id="chartAbsensiGuru"></canvas>
        </div>
        <div class="bg-white p-6 rounded-xl shadow-lg">
            <h3 class="text-xl font-bold mb-4">Persentase Kehadiran</h3>
            <canvas id="chartDonutAbsensiGuru"></canvas>
        </div>
    </div>
</div>
    </div>


<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctxBar = document.getElementById('chartAbsensiGuru').getContext('2d');
    const chartBar = new Chart(ctxBar, {
        type: 'bar',
        data: {
            labels: ['Hadir', 'Sakit', 'Izin', 'Alpa'],
            datasets: [{
                label: 'Jumlah',
                data: [
                    <?= $rekapStatus['Hadir'] ?>,
                    <?= $rekapStatus['Sakit'] ?>,
                    <?= $rekapStatus['Izin'] ?>,
                    <?= $rekapStatus['Alpa'] ?>
                ],
                backgroundColor: [
                    '#3B82F6', '#EAB308', '#22C55E', '#EF4444'
                ],
                borderWidth: 1,
                borderRadius: 6
            }]
        },
        options: {
            responsive: true,
            animation: { duration: 1000 },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            },
            plugins: {
                legend: { display: false }
            }
        }
    });

    const ctxDonut = document.getElementById('chartDonutAbsensiGuru').getContext('2d');
    const chartDonut = new Chart(ctxDonut, {
        type: 'doughnut',
        data: {
            labels: ['Hadir', 'Sakit', 'Izin', 'Alpa'],
            datasets: [{
                data: [
                    <?= $rekapStatus['Hadir'] ?>,
                    <?= $rekapStatus['Sakit'] ?>,
                    <?= $rekapStatus['Izin'] ?>,
                    <?= $rekapStatus['Alpa'] ?>
                ],
                backgroundColor: [
                    '#3B82F6', '#EAB308', '#22C55E', '#EF4444'
                ],
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            animation: { duration: 1200 },
            plugins: {
                legend: { position: 'bottom' }
            }
        }
    });
</script>

<?php include '../app/Views/template/footer_guru.php'; ?>
