<?php include '../app/Views/template/header_bendahara.php'; ?>
<?php include '../app/Views/template/sidebar_bendahara.php'; ?>
<?php require_once '../config/database.php'; 

$db = new Database();
$conn = $db->getConnection();

$username = isset($_SESSION['username']) ? $_SESSION['username'] : '';

$stmt = $conn->prepare("SELECT * FROM bendahara WHERE username = ?");
$stmt->execute([$username]);
$bendahara = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<div class="min-h-screen ml-64 p-4">


    <h1 class="text-2xl font-bold mb-6 text-blue-800">👤 Edit Profil Bendahara</h1>

    <form action="index.php?url=bendahara/updateProfile" method="POST" enctype="multipart/form-data" class="space-y-4">
        <!-- Nama -->
        <div>
            <label for="nama_bendahara" class="block font-semibold mb-1">Nama Lengkap</label>
            <input type="text" id="nama_bendahara" name="nama_bendahara" class="w-full px-4 py-2 border rounded" required
                value="<?= htmlspecialchars($bendahara['nama_bendahara']); ?>">
        </div>

        <!-- Username -->
        <div>
            <label for="username" class="block font-semibold mb-1">Username</label>
            <input type="text" id="username" name="username" class="w-full px-4 py-2 border rounded" required
                value="<?= htmlspecialchars($bendahara['username']); ?>">
        </div>

        <!-- Email -->
        <div>
            <label for="email" class="block font-semibold mb-1">Email</label>
            <input type="email" id="email" name="email" class="w-full px-4 py-2 border rounded" required
                value="<?= htmlspecialchars($bendahara['email']); ?>">
        </div>

       <!-- Password -->
<div>
    <label for="password" class="block font-semibold mb-1">Password Baru (Kosongkan jika tidak ingin ganti)</label>
    <input type="password" id="password" name="password" class="w-full px-4 py-2 border rounded">
</div>


        <!-- Avatar -->
        <div>
            <label class="block font-semibold mb-1">Foto Profil</label>
            <?php if ($bendahara['avatar'] && file_exists("../public/uploads/" . $bendahara['avatar'])): ?>
                <img src="/project_tk/public/uploads/<?= $bendahara['avatar']; ?>" class="w-24 h-24 rounded-full object-cover mb-2">
            <?php endif; ?>
            <input type="file" name="avatar" accept="image/*" class="w-full">
        </div>

        <!-- Submit -->
        <div>
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">
                💾 Simpan Perubahan
            </button>
        </div>
    </form>
</div>

