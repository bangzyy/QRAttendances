<?php include '../app/Views/template/header_guru.php'; ?>
<?php include '../app/Views/template/sidebar_guru.php'; ?>
<?php require_once '../config/database.php'; 
// session_start();

$db = new Database();
$conn = $db->getConnection();

$username = isset($_SESSION['username']) ? $_SESSION['username'] : '';

$stmt = $conn->prepare("SELECT * FROM guru WHERE username = ?");
$stmt->execute([$username]);
$guru = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<div class="min-h-screen ml-64 p-6">
    <h1 class="text-3xl font-bold mb-6">Profile Guru</h1>

    <form action="index.php?url=guru/profile/update" method="POST" enctype="multipart/form-data" class="space-y-4">

        <div>
            <label class="block font-semibold">Avatar Saat Ini:</label>
            <img src="../public/uploads/<?php echo $guru['avatar'] ?? 'default.png'; ?>" alt="Avatar" class="w-24 h-24 rounded-full">
        </div>

        <div>
            <label class="block font-semibold">Upload Avatar Baru:</label>
            <input type="file" name="avatar" class="border p-2 w-full">
        </div>

        <div>
            <label class="block font-semibold">Nama:</label>
            <input type="text" name="nama" value="<?php echo $guru['nama_guru']; ?>" class="border p-2 w-full">
        </div>

        <div>
            <label class="block font-semibold">Username:</label>
            <input type="text" name="username" value="<?php echo $guru['username']; ?>" class="border p-2 w-full">
        </div>

        <div>
            <label class="block font-semibold">Email:</label>
            <input type="email" name="email" value="<?php echo $guru['email']; ?>" class="border p-2 w-full">
        </div>

        <div>
            <label class="block font-semibold">Password:</label>
            <input type="text" name="password" value="<?php echo $guru['password']; ?>" class="border p-2 w-full">
        </div>

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Simpan Perubahan</button>
    </form>
</div>

<?php include '../app/Views/template/footer_guru.php'; ?>