<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once '../config/database.php';

$db = new Database();
$conn = $db->getConnection();

$nama = 'Bendahara';
$avatar = null;
$username = isset($_SESSION['username']) ? $_SESSION['username'] : 'Username';

if (isset($_SESSION['username'])) {
    $stmt = $conn->prepare("SELECT nama_bendahara, avatar FROM bendahara WHERE username = ?");
    $stmt->execute([$_SESSION['username']]);
    $bendahara = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($bendahara) {
        $nama = $bendahara['nama_bendahara'];
        $avatar = $bendahara['avatar'];
    }
}
?>

<div class="w-64 h-screen bg-blue-900 text-white fixed flex flex-col shadow-lg">
    <!-- Profile Section -->
    <div class="p-5 flex items-center space-x-4 border-b border-blue-700">
        <a href="index.php?url=bendahara/profile" class="block">
            <?php if ($avatar && file_exists("../public/uploads/" . $avatar)) : ?>
                <img src="/project_tk/public/uploads/<?php echo htmlspecialchars($avatar); ?>" alt="Avatar" class="w-12 h-12 rounded-full object-cover shadow">
            <?php else : ?>
                <div class="w-12 h-12 flex items-center justify-center bg-blue-600 rounded-full text-white font-bold text-lg shadow">
                    <?= strtoupper(substr($nama, 0, 1)); ?>
                </div>
            <?php endif; ?>
        </a>
        <div>
            <div class="font-semibold text-lg"><?= htmlspecialchars($nama); ?></div>
            <div class="text-sm text-gray-300"><?= htmlspecialchars($username); ?></div>
        </div>
    </div>

    <!-- Navigation Links -->
    <nav class="flex-1 p-4 space-y-2">
        <a href="index.php?url=bendahara/dashboard" class="block px-4 py-2 rounded hover:bg-blue-700 transition">📊 Dashboard</a>
        <a href="index.php?url=bendahara/kelola_tabungan" class="block px-4 py-2 rounded hover:bg-blue-700 transition">💰 Kelola Tabungan</a>
        <a href="index.php?url=bendahara/laporan_tabungan" class="block px-4 py-2 rounded hover:bg-blue-700 transition">📑 Laporan Tabungan</a>
        <a href="index.php?url=bendahara/rekap_pemasukan" class="block px-4 py-2 rounded hover:bg-blue-700 transition">📥 Rekap Pemasukan</a>
        <a href="index.php?url=bendahara/rekap_pengeluaran" class="block px-4 py-2 rounded hover:bg-blue-700 transition">📤 Rekap Pengeluaran</a>
        <a href="logout.php" class="block px-4 py-2 mt-4 rounded text-red-500 hover:bg-red-100 hover:text-red-700 transition">&laquo; Logout</a>
    </nav>
</div>
