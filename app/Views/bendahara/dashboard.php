<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once '../config/database.php';

$db = new Database();
$conn = $db->getConnection();
?>
   <?php include '../app/Views/template/header_bendahara.php'; ?>
<?php include '../app/Views/template/sidebar_bendahara.php'; ?>

<div class="min-h-screen ml-64 p-6">
    <h2 class="text-3xl font-bold mb-6">Dashboard Bendahara</h2>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="flex items-center bg-blue-600 text-white p-5 rounded-xl shadow-lg">
            <div class="text-4xl mr-4">👩‍🎓</div>
            <div>
                <h3 class="text-lg">Jumlah Siswa</h3>
                <p class="text-3xl font-bold"><?= $jumlah_siswa ?></p>
            </div>
        </div>
        <div class="flex items-center bg-green-500 text-white p-5 rounded-xl shadow-lg">
            <div class="text-4xl mr-4">💰</div>
            <div>
                <h3 class="text-lg">Total Tabungan</h3>
                <p class="text-3xl font-bold">Rp <?= number_format($total_tabungan, 0, ',', '.') ?></p>
            </div>
        </div>
        <div class="flex items-center bg-yellow-500 text-white p-5 rounded-xl shadow-lg">
            <div class="text-4xl mr-4">📤</div>
            <div>
                <h3 class="text-lg">Total Pengeluaran</h3>
                <p class="text-3xl font-bold">Rp <?= number_format($total_pengeluaran, 0, ',', '.') ?></p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="flex items-center bg-indigo-500 text-white p-5 rounded-xl shadow-lg">
            <div class="text-4xl mr-4">📥</div>
            <div>
                <h3 class="text-lg">Total Pemasukan</h3>
                <p class="text-3xl font-bold">Rp <?= number_format($total_pemasukan, 0, ',', '.') ?></p>
            </div>
        </div>
        <div class="flex items-center bg-pink-500 text-white p-5 rounded-xl shadow-lg">
            <div class="text-4xl mr-4">📑</div>
            <div>
                <h3 class="text-lg">Total Transaksi</h3>
                <p class="text-3xl font-bold"><?= $total_transaksi ?></p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white p-6 rounded-xl shadow-lg">
            <h3 class="text-xl font-bold mb-4">Grafik Pengeluaran vs Pemasukan</h3>
            <canvas id="chartKeuangan" style="max-height: 300px;"></canvas>
        </div>
        <div class="bg-white p-6 rounded-xl shadow-lg">
            <h3 class="text-xl font-bold mb-4">Persentase Tabungan & Transaksi</h3>
            <div class="flex justify-center">
                <canvas id="chartDonutKeuangan" style="max-width: 280px; max-height: 280px;"></canvas>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctxBar = document.getElementById('chartKeuangan').getContext('2d');
const chartBar = new Chart(ctxBar, {
    type: 'bar',
    data: {
        labels: ['Pemasukan', 'Pengeluaran'],
        datasets: [{
            label: 'Jumlah (Rp)',
            data: [<?= $total_pemasukan ?>, <?= $total_pengeluaran ?>],
            backgroundColor: ['#22C55E', '#EF4444'],
            borderWidth: 1,
            borderRadius: 6
        }]
    },
    options: {
        responsive: true,
        scales: {
            y: { beginAtZero: true }
        },
        plugins: { legend: { display: false } }
    }
});

const ctxDonut = document.getElementById('chartDonutKeuangan').getContext('2d');
const chartDonut = new Chart(ctxDonut, {
    type: 'doughnut',
    data: {
        labels: ['Setor', 'Tarik'],
        datasets: [{
            data: [<?= $total_setor ?>, <?= $total_tarik ?>],
            backgroundColor: ['#3B82F6', '#EAB308'],
            borderWidth: 2
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { position: 'bottom' }
        }
    }
});

</script>

<?php include '../app/Views/template/footer.php'; ?>

