<?php include '../app/Views/template/header.php'; ?>
<?php include '../app/Views/template/sidebar_admin.php'; ?>
<?php require_once '../config/database.php'; 

$db = new Database();
$conn = $db->getConnection();

$username = isset($_SESSION['username']) ? $_SESSION['username'] : '';

$stmt = $conn->prepare("SELECT * FROM admin WHERE username = ?");
$stmt->execute([$username]);
$admin = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<div class="min-h-screen ml-64 p-6">
    <h1 class="text-3xl font-bold mb-6">Profile Admin</h1>

    <form action="index.php?url=admin/update-profile" method="POST" enctype="multipart/form-data" class="space-y-4">

        <div>
            <label class="block font-semibold">Avatar Saat Ini:</label>
            <img src="../public/uploads/<?php echo $admin['avatar'] ?? 'default.png'; ?>" alt="Avatar" class="w-24 h-24 rounded-full">
        </div>

        <div>
            <label class="block font-semibold">Upload Avatar Baru:</label>
            <input type="file" name="avatar" class="border p-2 w-full">
        </div>

        <div>
            <label class="block font-semibold">Nama:</label>
            <input type="text" name="nama" value="<?php echo $admin['nama']; ?>" class="border p-2 w-full">
        </div>

        <div>
            <label class="block font-semibold">Username:</label>
            <input type="text" name="username" value="<?php echo $admin['username']; ?>" class="border p-2 w-full">
        </div>

        <div>
            <label class="block font-semibold">Email:</label>
            <input type="email" name="email" value="<?php echo $admin['email']; ?>" class="border p-2 w-full">
        </div>

        <div>
            <label class="block font-semibold">Golongan:</label>
            <input type="text" name="golongan" value="<?php echo $admin['golongan'] ?? ''; ?>" class="border p-2 w-full">
        </div>

        <div>
            <label class="block font-semibold">NIP:</label>
            <input type="text" name="nip" value="<?php echo $admin['nip'] ?? ''; ?>" class="border p-2 w-full">
        </div>

        <div>
            <label class="block font-semibold">Password:</label>
            <input type="text" name="password" value="" placeholder="Isi jika ingin mengganti" class="border p-2 w-full">
        </div>

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Simpan Perubahan</button>
    </form>
</div>

<?php include '../app/Views/template/footer.php'; ?>
