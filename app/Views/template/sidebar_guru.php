<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once '../config/database.php';

$db = new Database();
$conn = $db->getConnection();

$nama = 'Guru';
$avatar = null;
$username = isset($_SESSION['username']) ? $_SESSION['username'] : 'Username';

if (isset($_SESSION['username'])) {
    $stmt = $conn->prepare("SELECT nama_guru, avatar FROM guru WHERE username = ?");
    $stmt->execute([$_SESSION['username']]);
    $guru = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($guru) {
        $nama = $guru['nama_guru'];
        $avatar = $guru['avatar'];
    }
}
?>

<div class="w-64 h-screen bg-blue-800 text-white fixed">
    <!-- Profile -->
    <div class="p-4 flex items-center space-x-3 border-b border-blue-700">
        <a href="index.php?url=guru/profile" class="block">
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
        <li><a href="index.php?url=guru/dashboard" class="block p-3 hover:bg-blue-700">🏠 Dashboard</a></li>
        <li><a href="index.php?url=guru/absensi/absensi_manual" class="block p-3 hover:bg-blue-700">📝 Absensi Manual</a></li>
        <li><a href="index.php?url=guru/absensi/scan-qr" class="block p-3 hover:bg-blue-700">📷 Scan Absensi QR</a></li>
        <li><a href="index.php?url=guru/laporan/absensi" class="block p-3 hover:bg-blue-700">📑 Laporan Absensi</a></li>
        <li><a href="index.php?url=guru/rekap-absensi" class="block p-3 hover:bg-blue-700">📊 Rekap Absensi</a></li>
        <li><a href="index.php?url=guru/data-siswa" class="block p-3 hover:bg-blue-700">👩‍🎓 Data Siswa</a></li>
        <li><a href="/project_tk/public/logout.php" class="block p-3 hover:bg-blue-700">🚪 Logout</a></li>
    </ul>
</div>
