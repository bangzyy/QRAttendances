<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once '../config/database.php';

$db = new Database();
$conn = $db->getConnection();

$nama = 'Kepala Sekolah';
$avatar = null;
$username = isset($_SESSION['username']) ? $_SESSION['username'] : 'Username';

if (isset($_SESSION['username'])) {
    $stmt = $conn->prepare("SELECT nama, avatar FROM kepala_sekolah WHERE username = ?");
    $stmt->execute([$_SESSION['username']]);
    $kepala = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($kepala) {
        $nama = $kepala['nama'];
        $avatar = $kepala['avatar'];
    }
}
?>

<div class="w-64 h-screen bg-blue-800 text-white fixed">
    <!-- Profile -->
    <div class="p-4 flex items-center space-x-3 border-b border-blue-700">
        <a href="index.php?url=kepala/profile" class="block">
        <?php if ($avatar && file_exists("../public/uploads/" . $avatar)) : ?>
            <img src="/project_tk/public/uploads/<?php echo $avatar; ?>" class="w-12 h-12 rounded-full object-cover">
        <?php else : ?>
            <div class="w-12 h-12 flex items-center justify-center bg-blue-600 rounded-full text-white font-bold text-lg">
                <?php echo strtoupper(substr($nama, 0, 1)); ?>
            </div>
        <?php endif; ?>
        </a>
        <div>
            <div class="font-semibold text-lg"><?php echo $nama; ?></div>
            <div class="text-sm"><?php echo $username; ?></div>
        </div>
    </div>

    <!-- Menu -->
    <ul class="mt-6 space-y-2">
        <li><a href="index.php?url=kepala/dashboard" class="block p-3 hover:bg-blue-700">Dashboard</a></li>
        <li><a href="index.php?url=kepala/dataGuru" class="block p-3 hover:bg-blue-700">Data Guru</a></li>
        <li><a href="index.php?url=kepala/dataSiswa" class="block p-3 hover:bg-blue-700">Data Siswa</a></li>
        <li><a href="index.php?url=kepala/dataOrangTua" class="block p-3 hover:bg-blue-700">Data Orang Tua</a></li>
        <li><a href="index.php?url=kepala/dataBendahara" class="block p-3 hover:bg-blue-700">Data Bendahara</a></li>
        <li><a href="index.php?url=kepala/dataAdmin" class="block p-3 hover:bg-blue-700">Data Admin</a></li>
        <li><a href="index.php?url=kepala/rekapPemasukan" class="block p-3 hover:bg-blue-700">Rekap Pemasukkan</a></li>
        <li><a href="index.php?url=kepala/verifikasiPengeluaran" class="block p-3 hover:bg-blue-700">Verifikasi Pengeluaran</a></li>
        <li><a href="/project_tk/public/logout.php" class="block p-3 hover:bg-blue-700">Logout</a></li>
    </ul>
</div>
