<?php include '../app/Views/template/header_ortu.php'; ?>
<?php include '../app/Views/template/sidebar_ortu.php'; ?>

<?php
require_once '../config/database.php';

$db = new Database();
$conn = $db->getConnection();

$username = $_SESSION['username'];

$stmt = $conn->prepare("SELECT * FROM orangtua WHERE username = ?");
$stmt->execute([$username]);
$ortu = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<div class="ml-64 p-6">
    <h1 class="text-3xl font-bold mb-6">Edit Profile Orang Tua</h1>

    <form action="index.php?url=ortu/update-profile" method="POST" enctype="multipart/form-data" class="space-y-4">

        <input type="hidden" name="id_ortu" value="<?php echo $ortu['id_ortu']; ?>">

        <div>
            <label class="block font-semibold">Nama:</label>
            <input type="text" name="nama_ortu" value="<?php echo $ortu['nama_ortu']; ?>" class="border p-2 w-full">
        </div>

        <div>
            <label class="block font-semibold">Tahun Lahir:</label>
            <input type="number" name="tahun_lahir" value="<?php echo $ortu['tahun_lahir']; ?>" class="border p-2 w-full">
        </div>

        <div>
            <label class="block font-semibold">Jenjang Pendidikan:</label>
            <input type="text" name="jenjang_pendidikan" value="<?php echo $ortu['jenjang_pendidikan']; ?>" class="border p-2 w-full">
        </div>

        <div>
            <label class="block font-semibold">Pekerjaan:</label>
            <input type="text" name="pekerjaan" value="<?php echo $ortu['pekerjaan']; ?>" class="border p-2 w-full">
        </div>

        <div>
            <label class="block font-semibold">Penghasilan:</label>
            <input type="text" name="penghasilan" value="<?php echo $ortu['penghasilan']; ?>" class="border p-2 w-full">
        </div>

        <div>
            <label class="block font-semibold">No KK:</label>
            <input type="text" name="no_kk" value="<?php echo $ortu['no_kk']; ?>" class="border p-2 w-full">
        </div>

        <div>
            <label class="block font-semibold">NIK:</label>
            <input type="text" name="nik" value="<?php echo $ortu['nik']; ?>" class="border p-2 w-full">
        </div>

        <div>
            <label class="block font-semibold">Username:</label>
            <input type="text" name="username" value="<?php echo $ortu['username']; ?>" class="border p-2 w-full">
        </div>

        <div>
            <label class="block font-semibold">Email:</label>
            <input type="email" name="email" value="<?php echo $ortu['email']; ?>" class="border p-2 w-full">
        </div>

        <div>
            <label class="block font-semibold">Avatar:</label><br>
            <img src="../public/uploads/<?php echo $ortu['avatar'] ?? 'default.png'; ?>" class="w-24 h-24 rounded-full object-cover mb-2">
            <input type="file" name="avatar" class="border p-2 w-full">
        </div>

        <div>
            <label class="block font-semibold">Password Baru (kosongkan jika tidak ingin ganti):</label>
            <input type="password" name="password" class="border p-2 w-full">
        </div>

        <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">Simpan Perubahan</button>
    </form>
</div>

<?php include '../app/Views/template/footer.php'; ?>
