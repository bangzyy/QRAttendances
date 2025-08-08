<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once '../config/database.php';

$db = new Database();
$conn = $db->getConnection();

$nama = 'Orang Tua';
$avatar = null;
$username = $_SESSION['username'] ?? 'Username';

if (isset($_SESSION['username'])) {
    $stmt = $conn->prepare("SELECT nama_ortu, avatar FROM orangtua WHERE username = ?");
    $stmt->execute([$_SESSION['username']]);
    $ortu = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($ortu) {
        $nama = $ortu['nama_ortu'];
        $avatar = $ortu['avatar'];
    }
}
?>

<!-- Navbar -->
<nav class="bg-primary text-white flex items-center justify-between px-6 py-3 shadow-md sticky top-0 z-50">
    <div class="flex items-center space-x-6">
        <div class="text-xl font-bold">👨‍👩‍👧 Orang Tua</div>
        <a href="index.php?url=orangtua/dashboard" class="hover:bg-secondary px-3 py-2 rounded transition">📊 Dashboard</a>
        <a href="index.php?url=orangtua/absensi" class="hover:bg-secondary px-3 py-2 rounded transition">📅 Absensi Anak</a>
        <a href="index.php?url=orangtua/tabungan" class="hover:bg-secondary px-3 py-2 rounded transition">💰 Tabungan Anak</a>
        <a href="index.php?url=orangtua/kontak_guru" class="hover:bg-secondary px-3 py-2 rounded transition">📧 Kontak Wali Kelompok</a>
    </div>

    <!-- Profile Info -->
    <div class="flex items-center space-x-4">
        <span class="text-sm font-medium"><?php echo $username; ?></span>
        <a href="index.php?url=ortu/profile">
            <?php if ($avatar && file_exists("../public/uploads/" . $avatar)) : ?>
                <img src="/project_tk/public/uploads/<?php echo $avatar; ?>" class="w-10 h-10 rounded-full object-cover border-2 border-white shadow">
            <?php else : ?>
                <div class="w-10 h-10 flex items-center justify-center bg-secondary rounded-full text-white font-bold text-lg">
                    <?php echo strtoupper(substr($nama, 0, 1)); ?>
                </div>
            <?php endif; ?>
        </a>
        <a href="/project_tk/public/logout.php" class="bg-danger hover:bg-red-700 text-white px-3 py-2 rounded transition">Logout</a>
    </div>
</nav>
